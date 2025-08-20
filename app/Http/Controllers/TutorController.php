<?php

// app/Http/Controllers/TutorController.php
namespace App\Http\Controllers;

use App\Models\Recommendation;
use App\Models\StudentProgress;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Http;

class TutorController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('tutor.chatbot');
    }

    public function getExplanation($question, $options, $correctAnswer, $userAnswer)
    {
        $optionsStr = implode(', ', array_map(fn($k, $v) => "$k) $v", array_keys($options), $options));
        $prompt = "For the question '$question' with options $optionsStr, the correct answer is $correctAnswer, and the student chose $userAnswer. Provide a clear and direct explanation of why $correctAnswer is correct and why $userAnswer is wrong, without showing reasoning steps.";
        return $this->callOpenRouterAI($prompt, 500);
    }

    public function suggestLearningPath($studentId)
    {
        $progress = StudentProgress::where('student_id', $studentId)->with('content')->get();
        $weakTopics = $progress->where('quiz_score', '<', 70)->pluck('content.title')->unique()->values();
        $strongTopics = $progress->where('quiz_score', '>=', 80)->pluck('content.title')->unique()->values();
        $completedCourses = $progress->whereNotNull('completed_at')->pluck('content.title')->unique()->values();

        $prompt = "Based on quiz performance (weak topics: " . json_encode($weakTopics) . ", strong topics: " . json_encode($strongTopics) . ", completed courses: " . json_encode($completedCourses) . "), suggest a new learning path to improve weaknesses and build on strengths. Provide a list of 3 recommended topics or courses with a brief description for each, without numbering.";
        $learningPath = $this->callOpenRouterAI($prompt, 300);

        $recommendations = $this->parseRecommendations($learningPath);
        Recommendation::updateOrCreate(
            ['user_id' => $studentId],
            ['recommendations' => $recommendations]
        );

        return $learningPath;
    }

    protected function callOpenRouterAI($prompt, $maxTokens)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'meta-llama/llama-4-maverick:free',
            'messages' => [['role' => 'user', 'content' => $prompt]],
            'max_tokens' => $maxTokens,
            'temperature' => 0.7,
            'top_p' => 0.9,
        ]);

        return $response->json()['choices'][0]['message']['content'] ?? 'Error fetching response';
    }

    public function recommendations()
    {
        $recommendation = Recommendation::where('user_id', auth()->user()->id)->first();
        $recommendations = $recommendation ? $recommendation->recommendations : [];
        if (empty($recommendations)) {
            $this->suggestLearningPath(auth()->user()->id);
            $recommendation = Recommendation::where('user_id', auth()->user()->id)->first();
            $recommendations = $recommendation ? $recommendation->recommendations : [];
        }
        return view('recommendations', compact('recommendations'));
    }

    protected function parseRecommendations($response)
    {
        $recommendations = [];
        $lines = explode("\n", $response);
        foreach ($lines as $line) {
            if (preg_match('/^-?\s*(.+?):\s*(.+)$/', $line, $matches)) {
                $recommendations[] = [
                    'title' => trim($matches[1]),
                    'description' => trim($matches[2]),
                    'file_path' => null
                ];
            }
        }
        return $recommendations;
    }

    public function ask(Request $request)
    {
        $request->validate(['question' => 'required|string|max:1000']);
        $response = $this->callOpenRouterAI($request->input('question'), 1000);
        return response()->json(['answer' => $response]);
    }
}