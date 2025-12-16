<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QuoteController extends Controller
{
    public function index()
    {
        // Load the view (with background)
        return view('quotes.index');
    }

    public function getQuotes()
    {
        $apiKey = env('OPENROUTER_API_KEY'); // store your key in .env
        $endpoint = 'https://openrouter.ai/api/v1/chat/completions';

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$apiKey}",
            'Content-Type' => 'application/json'
        ])->post($endpoint, [
            'model' => 'gpt-4', // or another model OpenRouter supports
            'messages' => [
                [
                    'role' => 'user',
                    'content' => 'Give me 5 short motivational quotes in JSON format like [{"text":"...","author":"..."}]'
                ]
            ],
            'max_tokens' => 500
        ]);

        // Return response as JSON
        if ($response->successful()) {
            return $response->json();
        } else {
            return response()->json(['error' => 'Failed to fetch quotes'], 500);
        }
    }
}
