<?php

namespace App\Services;

use OpenAI;
use OpenAI\Client;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected Client $client;

    public function __construct()
    {
        $apiKey = env('OPENROUTER_API_KEY');
        if (!$apiKey) {
            throw new \Exception('OpenRouter API key is not configured in .env');
        }

        $this->client = OpenAI::factory()
            ->withBaseUri('https://openrouter.ai/api/v1')
            ->withHttpHeader('HTTP-Referer', config('app.url'))
            ->withHttpHeader('X-Title', config('app.name'))
            ->withApiKey($apiKey)
            ->make();
    }

    /**
     * Generate a response using the OpenRouter API.
     *
     * @param string $input The input text to send to the model.
     * @param string $model The model name (e.g., 'meta-llama/llama-3.1-70b-instruct:free').
     * @return string The generated response.
     * @throws \Exception If the API call fails.
     */
        public function generateResponse(string $input, string $model = 'meta-llama/llama-3.3-70b-instruct:free'): string
    {
        try {
            $response = $this->client->chat()->create([
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an educational tutor. Respond concisely and accurately.'],
                    ['role' => 'user', 'content' => $input],
                ],
            ]);

            return trim($response->choices[0]->message->content);
        } catch (\Exception $e) {
            Log::error('Error in AIService::generateResponse', [
                'error' => $e->getMessage(),
                'input' => $input,
            ]);
            throw $e;
        }
    }
}