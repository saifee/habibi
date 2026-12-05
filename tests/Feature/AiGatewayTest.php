<?php

namespace Tests\\Feature;

use App\\Models\\AiModel;
use App\\Models\\AiProvider;
use App\\Services\\AiGateway;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Illuminate\\Support\\Facades\\Http;
use Tests\\TestCase;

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
}