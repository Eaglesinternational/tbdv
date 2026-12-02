<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiAssistantController extends Controller
{
    public function index(Request $request)
    {
        $history = session('ai_history', []);
        $reply   = null;
        $prompt  = $request->input('prompt', '');

        if ($request->isMethod('post')) {
            if ($request->input('clear')) {
                session()->forget('ai_history');
                return redirect()->route('ai.index');
            }

            if ($prompt) {
                if (!config('services.groq.key')) {
                    $reply = 'Groq API key is missing in .env.';
                    return view('ai.index', compact('reply', 'prompt', 'history'));
                }

                $messages = [[
                    'role'    => 'system',
                    'content' => 'You are a helpful school assistant for parents, teachers, and admins at Tonybede Destiny Builders Venture. Answer in clean markdown with a short definition, 2–4 bullet points or a small table when helpful, and a simple example. Keep the tone friendly, educational, and concise.',
                ]];

                foreach (array_slice($history, -10) as $turn) {
                    $messages[] = ['role' => 'user',      'content' => $turn['prompt']];
                    $messages[] = ['role' => 'assistant', 'content' => $turn['reply']];
                }
                $messages[] = ['role' => 'user', 'content' => $prompt];

                $response = Http::baseUrl(config('services.groq.base_url'))
                    ->withToken(config('services.groq.key'))
                    ->post('/chat/completions', [
                        'model'       => config('services.groq.model', 'llama-3.3-70b-versatile'),
                        'messages'    => $messages,
                        'temperature' => 0.3,
                    ]);

                if ($response->successful()) {
                    $reply = data_get($response->json(), 'choices.0.message.content') ?: 'No response returned.';
                } else {
                    $reply = 'AI request failed: ' . $response->body();
                }

                if ($reply && !str_starts_with($reply, 'AI request failed')) {
                    $history[] = ['prompt' => $prompt, 'reply' => $reply];
                    session(['ai_history' => $history]);
                }
            }
        }

        return view('ai.index', compact('reply', 'prompt', 'history'));
    }
}
