<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        try {
            $userMessage = $request->message;
            
            // Direct key check (agar .env se nahi utha raha toh yahan pata chal jayega)
            $apiKey = env('GEMINI_API_KEY');

            // 1. URL ko dhyan se dekhein (v1 use karein beta ke bajaye)
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . env('GEMINI_API_KEY');
            $response = Http::withoutVerifying()->withHeaders([
                'Content-Type' => 'application/json',
            ])->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $userMessage]
                        ]
                    ]
                ]
            ]);

            // 2. Agar abhi bhi error hai, toh humein body dekhni hogi
            if ($response->failed()) {
                return response()->json([
                    'reply' => "⚠️ Error Details: " . $response->body()
                ], 500);
            }

            $data = $response->json();
            $aiReply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'AI response empty.';

            return response()->json(['reply' => $aiReply]);

        } catch (\Exception $e) {
            return response()->json(['reply' => "System Error: " . $e->getMessage()], 500);
        }
    }
}