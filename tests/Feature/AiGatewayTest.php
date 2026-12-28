<?php

namespace Tests\Feature;

use App\Models\AiModel;
use App\Models\AiProvider;
use App\Services\AiGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiGatewayTest extends TestCase
{
    use RefreshDatabase;

    public function test_openai_compatible_provider_returns_assistant_text(): void
    {
        Http::fake([
            'https://example.test/v1/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => 'Marhaba.']]],
                'usage' => ['prompt_tokens' => 12, 'completion_tokens' => 3],
            ], 200),
        ]);

        $provider = AiProvider::create([
            'name' => 'Test Provider',
            'provider_key' => 'openai_compatible',
            'base_url' => 'https://example.test/v1',
            'api_key' => 'test-secret',
            'is_enabled' => true,
        ]);

        $model = AiModel::create([
            'ai_provider_id' => $provider->id,
            'display_name' => 'Test Model',
            'model_key' => 'test-model',
            'is_enabled' => true,
            'is_default' => true,
        ]);

        $result = app(AiGateway::class)->reply([
            ['role' => 'user', 'content' => 'Hello'],
        ], 'SA', $model);

        $this->assertSame('Marhaba.', $result['answer']);
        $this->assertSame(12, $result['prompt_tokens']);
        $this->assertSame(3, $result['completion_tokens']);
        Http::assertSent(fn ($request) => $request->url() === 'https://example.test/v1/chat/completions'
            && $request->hasHeader('Authorization', 'Bearer test-secret'));
    }

    public function test_openai_models_get_the_token_parameter_they_accept(): void
    {
        Http::fake(['https://api.openai.com/v1/chat/completions' => Http::response([
            'choices' => [['message' => ['content' => 'Hi']]],
        ])]);

        app(AiGateway::class)->reply([['role' => 'user', 'content' => 'Hello']], 'SA', $this->modelFor('openai'));

        Http::assertSent(fn ($request) => isset($request['max_completion_tokens'])
            && ! isset($request['max_tokens']) && ! isset($request['temperature']));
    }

    public function test_anthropic_request_and_response_use_the_messages_format(): void
    {
        Http::fake(['https://api.anthropic.com/v1/messages' => Http::response([
            'content' => [['type' => 'thinking', 'thinking' => 'hidden'], ['type' => 'text', 'text' => 'Ahlan']],
            'usage' => ['input_tokens' => 9, 'output_tokens' => 4],
        ])]);

        $result = app(AiGateway::class)->reply([['role' => 'user', 'content' => 'Hello']], 'QA', $this->modelFor('anthropic'));

        $this->assertSame('Ahlan', $result['answer']);
        $this->assertSame([9, 4], [$result['prompt_tokens'], $result['completion_tokens']]);
        Http::assertSent(fn ($request) => $request->hasHeader('x-api-key', 'test-secret')
            && str_contains($request['system'], 'HABIBI AI policy baseline')
            && $request['messages'] === [['role' => 'user', 'content' => 'Hello']]);
    }

    private function modelFor(string $providerKey): AiModel
    {
        $provider = AiProvider::create([
            'name' => $providerKey, 'provider_key' => $providerKey, 'api_key' => 'test-secret', 'is_enabled' => true,
        ]);

        return AiModel::create([
            'ai_provider_id' => $provider->id, 'display_name' => 'Test', 'model_key' => 'test-model', 'is_enabled' => true,
        ]);
    }
}
