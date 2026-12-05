<?php

namespace App\\Services;

use App\\Models\\AiModel;
use App\\Models\\AiProvider;
use Illuminate\\Support\\Facades\\Http;
use RuntimeException;

class AiGateway
{
    public function reply(array $messages, string $countryCode = 'SA', ?AiModel $selectedModel = null): array
    {
        $model = $selectedModel ?? AiModel::query()
            ->with('provider')
            ->where('is_enabled', true)
            ->whereHas('provider', fn ($query) => $query->where('is_enabled', true))
            ->orderByDesc('is_default')
            ->first();

        if (! $model || ! $model->provider) {
            throw new RuntimeException('No enabled AI model is configured. Ask an administrator to configure a provider, API key and model.');
        }

        $provider = $model->provider;
        if (! filled($provider->api_key)) {
            throw new RuntimeException('The selected AI provider has no API key configured.');
        }

        $system = app(AiPolicyEngine::class)->systemInstructions($countryCode);
        $started = microtime(true);

        if ($provider->provider_key === 'anthropic') {
            $response = Http::timeout(60)->connectTimeout(10)
                ->withHeaders([
                    'x-api-key' => $provider->api_key,
                    'anthropic-version' => '2023-06-01',
                    'content-type' => 'application/json',
                ])->post($this->anthropicUrl($provider), [
                    'model' => $model->model_key,
                    'max_tokens' => 1800,
                    'system' => $system,
                    'messages' => $this->cleanMessages($messages),
                ]);
            $response->throw();
            $payload = $response->json();
            $answer = collect($payload['content'] ?? [])
                ->where('type', 'text')->pluck('text')->implode("\n");
            $usage = $payload['usage'] ?? [];
            $promptTokens = (int) ($usage['input_tokens'] ?? 0);
            $completionTokens = (int) ($usage['output_tokens'] ?? 0);
        } else {
            $response = Http::timeout(60)->connectTimeout(10)
                ->withToken($provider->api_key)
                ->acceptJson()
                ->post($this->openAiUrl($provider), [
                    'model' => $model->model_key,
                    'messages' => array_merge(
                        [['role' => 'system', 'content' => $system]],
                        $this->cleanMessages($messages)
                    ),
                    'temperature' => 0.4,
                    'max_tokens' => 1800,
                ]);
            $response->throw();
            $payload = $response->json();
            $answer = (string) data_get($payload, 'choices.0.message.content', '');
            $usage = $payload['usage'] ?? [];
            $promptTokens = (int) ($usage['prompt_tokens'] ?? 0);
            $completionTokens = (int) ($usage['completion_tokens'] ?? 0);
        }

        $answer = trim($answer);
        if ($answer === '') {
            throw new RuntimeException('The AI provider returned an empty response.');
        }

        return [
            'answer' => $answer,
            'provider' => $provider,
            'model' => $model,
            'prompt_tokens' => $promptTokens,
            'completion_tokens' => $completionTokens,
            'latency_ms' => (int) round((microtime(true) - $started) * 1000),
            'http_status' => $response->status(),
        ];
    }

    private function cleanMessages(array $messages): array
    {
        return collect($messages)->take(-20)->map(fn (array $message) => [
            'role' => in_array($message['role'] ?? '', ['user', 'assistant'], true) ? $message['role'] : 'user',
            'content' => mb_substr((string) ($message['content'] ?? ''), 0, 8000),
        ])->values()->all();
    }

    private function openAiUrl(AiProvider $provider): string
    {
        $base = rtrim($provider->base_url ?: match ($provider->provider_key) {
            'qwen' => 'https://dashscope-intl.aliyuncs.com/compatible-mode/v1',
            'deepseek' => 'https://api.deepseek.com/v1',
            'openai' => 'https://api.openai.com/v1',
            'xai' => 'https://api.x.ai/v1',
            default => '',
        }, '/');

        if ($base === '') {
            throw new RuntimeException('This provider requires a valid API base URL.');
        }

        return str_ends_with($base, '/chat/completions') ? $base : $base.'/chat/completions';
    }

    private function anthropicUrl(AiProvider $provider): string
    {
        $base = rtrim($provider->base_url ?: 'https://api.anthropic.com/v1', '/');
        return str_ends_with($base, '/messages') ? $base : $base.'/messages';
    }
}