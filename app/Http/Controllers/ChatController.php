<?php

namespace App\Http\Controllers;

use App\Models\AiUsageLog;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Services\AiGateway;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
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
        $request->user()->update(['country_code' => $data['country_code']]);

        $userMessage = trim($data['message']);
        $question = $active->messages()->create(['role' => 'user', 'content' => $userMessage]);

        $history = $active->messages()->reorder('id', 'desc')->limit(20)->get()->reverse()
            ->map(fn (ChatMessage $message) => ['role' => $message->role, 'content' => $message->content])
            ->values()->all();

        $model = $gateway->activeModel();
        $started = microtime(true);

        try {
            $result = $gateway->reply($history, $data['country_code'], $model);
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
            if ($active->title === 'New conversation') {
                $active->title = mb_substr($userMessage, 0, 60);
            }
            $active->touch();
        } catch (Throwable $exception) {
            report($exception);
            // The text goes back into the composer, so keeping the row would duplicate it on retry.
            $question->delete();
            AiUsageLog::create([
                'user_id' => $request->user()->id,
                'ai_provider_id' => $model?->ai_provider_id,
                'ai_model_id' => $model?->id,
                'conversation_id' => $active->id,
                'http_status' => $exception instanceof RequestException ? $exception->response->status() : null,
                'latency_ms' => (int) round((microtime(true) - $started) * 1000),
                'status' => 'failed',
            ]);

            return redirect()->route('chat.show', $active)->withInput()
                ->with('chat_error', __('HABIBI could not get an answer from the AI model. Your message is still in the box below; please try again.'));
        }

        return redirect()->route('chat.show', $active);
    }
}
