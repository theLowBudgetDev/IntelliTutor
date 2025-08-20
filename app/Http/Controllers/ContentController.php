<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\StudentProgress;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Log;

class ContentController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isTeacher()) {
                abort(403, 'Only teachers can perform this action.');
            }
            return $next($request);
        })->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        $contents = Content::with('creator')->get();
        return view('content.index', compact('contents'));
    }

    public function create()
    {
        return view('content.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'files.*' => 'file|max:20480', // 20MB max per file
            'quiz_data' => 'nullable|json',
        ]);

        $content = new Content($request->only(['title', 'description', 'quiz_data']));
        $content->created_by = auth()->id();

        $paths = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('content', 'public');
                $paths[] = $path;
            }
        }
        $content->file_paths = json_encode($paths); // Always save as JSON array, even if empty

        $content->save();

        return redirect()->route('content.index')->with('success', 'Content uploaded successfully!');
    }

    public function show($id)
    {
        $content = Content::with('creator')->findOrFail($id);
        $userProgress = auth()->user()->studentProgress()->where('content_id', $id)->first();
        $quizData = $content->quiz_data ? json_decode($content->quiz_data, true) : null;

        return view('content.show', compact('content', 'userProgress', 'quizData'));
    }

    public function edit($id)
    {
        $content = Content::findOrFail($id);
        if (auth()->user()->isTeacher() && $content->created_by === auth()->id()) {
            return view('content.edit', compact('content'));
        }
        abort(403, 'Unauthorized action.');
    }

    public function update(Request $request, $id)
    {
        $content = Content::findOrFail($id);
        if (auth()->user()->isTeacher() && $content->created_by === auth()->id()) {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'files.*' => 'file|max:10240',
                'quiz_data' => 'nullable|json',
            ]);

            $content->update($request->only(['title', 'description', 'quiz_data']));

            $paths = json_decode($content->file_paths, true) ?: [];
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store('content', 'public');
                    $paths[] = $path;
                }
            }
            $content->file_paths = json_encode($paths); // Always save as JSON array
            $content->save();

            return redirect()->route('content.index')->with('success', 'Content updated successfully!');
        }
        abort(403, 'Unauthorized action.');
    }

    public function destroy($id)
    {
        $content = Content::findOrFail($id);
        if (auth()->user()->isTeacher() && $content->created_by === auth()->id()) {
            $content->delete();
            return redirect()->route('content.index')->with('success', 'Content deleted successfully!');
        }
        abort(403, 'Unauthorized action.');
    }

    public function submitQuiz(Request $request, $id)
    {
        $content = Content::findOrFail($id);
        $quizData = $content->quiz_data ? json_decode($content->quiz_data, true) : null;
        if (!$quizData) {
            return redirect()->back()->with('error', 'No quiz available for this content.');
        }

        \Log::info('Raw request data: ' . json_encode($request->all()));
        $answers = $request->input('answers', []);
        \Log::info('Submitted answers: ' . json_encode($answers));

        $totalQuestions = count($quizData);
        $correctAnswers = 0;
        $explanations = [];

        foreach ($quizData as $index => $question) {
            $correctAnswer = $question['correct_answer'] ?? null;
            $userAnswer = isset($answers[$index]) ? trim((string) $answers[$index]) : '';
            \Log::info("Question $index: User answer = '$userAnswer', Correct answer = '$correctAnswer'");
            if ($correctAnswer !== null && $userAnswer == $correctAnswer) {
                $correctAnswers++;
                \Log::info("Question $index: Correct! Total correct: $correctAnswers");
            } elseif ($userAnswer !== '') {
                $explanation = app(TutorController::class)->getExplanation(
                    $question['question'],
                    $question['options'],
                    $correctAnswer,
                    $userAnswer
                );
                $explanations["Question " . ($index + 1)] = $explanation;
                \Log::info("Question $index: Incorrect, explanation added.");
            } else {
                \Log::info("Question $index: No answer provided.");
            }
        }

        $score = $totalQuestions > 0 ? round(($correctAnswers / $totalQuestions) * 100, 2) : 0;
        \Log::info("Final Score: $score% ($correctAnswers/$totalQuestions correct)");

        $progress = auth()->user()->studentProgress()->updateOrCreate(
            ['content_id' => $id],
            ['quiz_score' => $score, 'completed_at' => now()]
        );

        app(TutorController::class)->suggestLearningPath(auth()->user()->id);

        return redirect()->back()->with([
            'success' => 'Progress recorded! Your score: ' . $score . '%',
            'explanations' => $explanations
        ]);
    }
}