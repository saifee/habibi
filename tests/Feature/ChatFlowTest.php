<?php

namespace Tests\Feature;

use App\Models\AiModel;
use App\Models\AiProvider;
use App\Models\AiUsageLog;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatFlowTest extends TestCase
{
    use RefreshDatabase;

    private function user(bool $admin = false): User
    {
        $user = User::create(['name' => 'User', 'email' => uniqid().'@example.test', 'password' => 'a-secure-test-password']);
        $user->forceFill(['is_admin' => $admin])->save();

        return $user->refresh();
    }

    private function model(string $providerKey = 'openai_compatible'): AiModel
    {
        $provider = AiProvider::create([
            'name' => 'Test', 'provider_key' => $providerKey, 'base_url' => 'https://example.test/v1',
            'api_key' => 'test-secret', 'is_enabled' => true,
        ]);

        return AiModel::create([
            'ai_provider_id' => $provider->id, 'display_name' => 'Test', 'model_key' => 'test-model',
            'is_enabled' => true, 'is_default' => true,
        ]);
    }

    private function conversation(User $user): Conversation
    {
        return $user->conversations()->create(['title' => 'New conversation', 'country_code' => 'SA']);
    }

    private function fakeAnswer(string $answer = 'Marhaba.'): void
    {
        Http::fake(['*' => Http::response([
            'choices' => [['message' => ['content' => $answer]]],
            'usage' => ['prompt_tokens' => 12, 'completion_tokens' => 3],
        ])]);
    }

    public function test_a_message_is_answered_stored_logged_and_shown(): void
    {
        $user = $this->user();
        $model = $this->model();
        $conversation = $this->conversation($user);
        $this->fakeAnswer('<b>Marhaba</b>');

        $this->actingAs($user)->post(route('chat.send', $conversation), ['message' => 'Hello there', 'country_code' => 'AE'])
            ->assertRedirect(route('chat.show', $conversation));

        $this->assertSame(['user', 'assistant'], $conversation->messages()->pluck('role')->all());
        $this->assertDatabaseHas('conversations', ['id' => $conversation->id, 'title' => 'Hello there', 'country_code' => 'AE']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'country_code' => 'AE']);
        $this->assertDatabaseHas('ai_usage_logs', ['status' => 'success', 'ai_model_id' => $model->id, 'prompt_tokens' => 12]);
        $this->get(route('chat.show', $conversation))->assertOk()
            ->assertSee('Hello there')->assertSee('<b>Marhaba</b>');
    }

    public function test_the_latest_messages_are_sent_to_the_model_in_order(): void
    {
        $user = $this->user();
        $this->model();
        $conversation = $this->conversation($user);
        foreach (range(1, 24) as $number) {
            $conversation->messages()->create(['role' => $number % 2 ? 'user' : 'assistant', 'content' => "m$number"]);
        }
        $this->fakeAnswer();

        $this->actingAs($user)->post(route('chat.send', $conversation), ['message' => 'newest', 'country_code' => 'SA']);

        Http::assertSent(function ($request) {
            $messages = array_slice($request['messages'], 1);

            // The 20-message window starts on m6, an assistant turn, which providers reject as an opener.
            return $messages[0] === ['role' => 'user', 'content' => 'm7']
                && end($messages) === ['role' => 'user', 'content' => 'newest']
                && count($messages) === 19;
        });
    }

    public function test_a_provider_failure_keeps_the_text_without_storing_a_duplicate(): void
    {
        $user = $this->user();
        $model = $this->model();
        $conversation = $this->conversation($user);
        Http::fake(['*' => Http::response(['error' => 'bad key'], 401)]);

        $this->actingAs($user)->post(route('chat.send', $conversation), ['message' => 'Hello', 'country_code' => 'SA'])
            ->assertRedirect(route('chat.show', $conversation))
            ->assertSessionHas('chat_error')->assertSessionHasInput('message', 'Hello');

        $this->assertSame(0, $conversation->messages()->count());
        $this->assertDatabaseHas('ai_usage_logs', ['status' => 'failed', 'http_status' => 401, 'ai_model_id' => $model->id]);
    }

    public function test_users_cannot_send_to_another_users_conversation(): void
    {
        $this->model();
        $conversation = $this->conversation($this->user());
        Http::fake();

        $this->actingAs($this->user())->post(route('chat.send', $conversation), ['message' => 'Hi', 'country_code' => 'SA'])
            ->assertNotFound();

        Http::assertNothingSent();
    }

    public function test_sending_too_quickly_returns_to_the_chat_with_the_text(): void
    {
        $user = $this->user();
        $this->model();
        $conversation = $this->conversation($user);
        $this->fakeAnswer();
        $this->actingAs($user);

        foreach (range(1, 10) as $ignored) {
            $this->post(route('chat.send', $conversation), ['message' => 'Hi', 'country_code' => 'SA'])->assertSessionMissing('chat_error');
        }
        $this->from(route('chat.show', $conversation))
            ->post(route('chat.send', $conversation), ['message' => 'Eleventh', 'country_code' => 'SA'])
            ->assertRedirect(route('chat.show', $conversation))
            ->assertSessionHas('chat_error')->assertSessionHasInput('message', 'Eleventh');

        Http::assertSentCount(10);
        $this->assertSame(10, AiUsageLog::count());
    }

    public function test_new_conversations_need_a_post_and_pages_render_in_both_languages(): void
    {
        $user = $this->user();
        $this->actingAs($user)->get('/chat/new')->assertNotFound();
        $this->get(route('chat.index'))->assertOk()->assertSee('ابدأ محادثة');
        $this->post(route('chat.create'))->assertRedirect();
        $this->assertSame(1, $user->conversations()->count());

        $this->get(route('chat.index'))->assertOk()->assertSee('محادثة جديدة')->assertSee('dir="rtl"', false);
        $this->withSession(['locale' => 'en'])->get(route('chat.index'))->assertOk()->assertSee('New conversation');
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_admin_can_register_test_and_default_a_model(): void
    {
        $this->actingAs($this->user(admin: true));
        $this->fakeAnswer('READY');

        $this->post(route('admin.ai.providers.store'), ['name' => 'P', 'provider_key' => 'openai_compatible'])
            ->assertSessionHasErrors('base_url');
        $this->post(route('admin.ai.providers.store'), [
            'name' => 'Qwen', 'provider_key' => 'qwen', 'base_url' => 'https://example.test/v1', 'api_key' => 'first-key',
        ])->assertSessionHasNoErrors();
        $this->post(route('admin.ai.providers.store'), ['name' => 'Qwen', 'provider_key' => 'qwen', 'api_key' => 'second-key']);

        $provider = AiProvider::sole();
        $this->assertSame('https://example.test/v1', $provider->base_url);
        $this->assertSame('second-key', $provider->api_key);
        $this->assertStringNotContainsString('second-key', DB::table('ai_providers')->value('api_key'));

        $this->post(route('admin.ai.models.store'), ['ai_provider_id' => $provider->id, 'display_name' => 'Q', 'model_key' => 'qwen-x']);
        $model = AiModel::sole();
        $this->post(route('admin.ai.models.test', $model))->assertStatus(422);
        $this->patch(route('admin.ai.providers.toggle', $provider));
        $this->patch(route('admin.ai.models.toggle', $model));
        $this->post(route('admin.ai.models.test', $model))->assertSessionHasNoErrors()->assertSessionHas('status');
        $this->patch(route('admin.ai.models.default', $model));

        $this->assertTrue($model->refresh()->is_default);
        $this->get(route('admin.ai.index'))->assertOk()->assertDontSee('second-key');
    }

    public function test_non_admins_cannot_reach_ai_management(): void
    {
        $model = $this->model();
        Http::fake();
        $this->actingAs($this->user());

        $this->get(route('admin.ai.index'))->assertForbidden();
        $this->post(route('admin.ai.models.test', $model))->assertForbidden();
        $this->patch(route('admin.ai.models.default', $model))->assertForbidden();
        Http::assertNothingSent();
    }
}
