<?php

namespace App\\Http\\Controllers;

use App\\Models\\AiUsageLog;
use App\\Models\\ChatMessage;
use App\\Models\\Conversation;
use App\\Services\\AiGateway;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\View\\View;
use Throwable;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $conversations = $request->user()->conversations()->latest('updated_at')->limit(30)->get();
        $conversation = $request->user()->conversations()->with('messages')->latest('updated_at')->first();

        return view('app.chat', compact('conversations', 'conversation'));
    }

    public function create(Request $request): RedirectResponse
    {
        $conversation = $request->user()->conversations()->create([
            'title' => 'New conversation',
            'country_code' => $request->user()->country_code ?: 'SA',
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Request $request, int $conversation): View
    {
        $active = $request->user()->conversations()->with('messages')->findOrFail($conversation);
        $conversations = $request->user()->conversations()->latest('updated_at')->limit(30)->get();

        return view('app.chat', ['conversation' => $active, 'conversations' => $conversations]);
    }

    public function send(Request $request, int $conversation, AiGateway $gateway): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:8000'],
            'country_code' => ['required', 'in:SA,AE,QA,KW,BH,OM'],
        ]);

        $active = $request->user()->conversations()->findOrFail($conversation);
        $active->update(['country_code' => $data['country_code']]);

        $userMessage = trim($data['message']);
        $active->messages()->create(['role' => 'user', 'content' => $userMessage]);
        if ($active->title === 'New conversation') {
            $active->update(['title' => mb_substr($userMessage, 0, 60)]);
        }

        $history = $active->messages()->latest()->limit(20)->get()->reverse()
            ->map(fn (ChatMessage $message) => ['role' => $message->role, 'content' => $message->content])
            ->values()->all();

        try {
            $result = $gateway->reply($history, $data['country_code']);
            DB::transaction(function () use ($active, $request, $result): void {
                $active->messages()->create([
                    'role' => 'assistant',
                    'content' => $result['answer'],
                    'provider_key' => $result['provider']->provider_key,
                    'model_key' => $result['model']->model_key,
                    'prompt_tokens' => $result['prompt_tokens'],
                    'completion_tokens' => $result['completion_tokens'],
                ]);
                AiUsageLog::create([
                    'user_id' => $request->user()->id,
                    'ai_provider_id' => $result['provider']->id,
                    'ai_model_id' => $result['model']->id,
                    'conversation_id' => $active->id,
                    'prompt_tokens' => $result['prompt_tokens'],
                    'completion_tokens' => $result['completion_tokens'],
                    'http_status' => $result['http_status'],
                    'latency_ms' => $result['latency_ms'],
                    'status' => 'success',
                ]);
            });
            $active->touch();
        } catch (Throwable $exception) {
            report($exception);
            AiUsageLog::create([
                'user_id' => $request->user()->id,
                'conversation_id' => $active->id,
                'status' => 'failed',
            ]);

            return back()->withInput()->with('chat_error', 'HABIBI could not reach an active AI model. Please check the provider configuration or try again.');
        }

        return redirect()->route('chat.show', $active);
    }
}