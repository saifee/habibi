<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiModel;
use App\Models\AiProvider;
use App\Models\CountryPolicy;
use App\Models\AiUsageLog;
use App\Services\AiGateway;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AiManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.ai-management', [
            'providers' => AiProvider::with('models')->orderBy('name')->get(),
            'policies' => CountryPolicy::orderByRaw("CASE WHEN country_code = 'GCC' THEN 0 ELSE 1 END")
                ->orderBy('country_name')->get(),
            'usage' => [
                'requests' => AiUsageLog::where('created_at', '>=', now()->subDays(30))->count(),
                'failed' => AiUsageLog::where('created_at', '>=', now()->subDays(30))->where('status', 'failed')->count(),
                'prompt_tokens' => (int) AiUsageLog::where('created_at', '>=', now()->subDays(30))->sum('prompt_tokens'),
                'completion_tokens' => (int) AiUsageLog::where('created_at', '>=', now()->subDays(30))->sum('completion_tokens'),
            ],
        ]);
    }

    public function storeProvider(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'provider_key' => ['required', 'in:qwen,deepseek,openai,anthropic,xai,openai_compatible'],
            'base_url' => ['nullable', Rule::requiredIf(fn () => $request->input('provider_key') === 'openai_compatible'), 'url', 'max:500', function ($attribute, $value, $fail): void {
                if (filled($value) && (parse_url($value, PHP_URL_SCHEME) !== 'https' || parse_url($value, PHP_URL_USER) !== null)) {
                    $fail('Provider endpoints must use HTTPS and must not contain embedded credentials.');
                }
            }],
            'api_key' => ['nullable', 'string', 'max:10000'],
        ]);

        // Blank fields keep the stored value, so rotating a key does not reset a custom endpoint.
        $values = ['name' => $data['name']];
        if (filled($data['base_url'] ?? null)) {
            $values['base_url'] = $data['base_url'];
        }
        if (filled($data['api_key'] ?? null)) {
            $values['api_key'] = $data['api_key'];
        }

        AiProvider::updateOrCreate(['provider_key' => $data['provider_key']], $values);

        return back()->with('status', 'Provider saved. Add a model ID before routing requests to it.');
    }

    public function storeModel(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ai_provider_id' => ['required', 'exists:ai_providers,id'],
            'display_name' => ['required', 'string', 'max:120'],
            'model_key' => ['required', 'string', 'max:190'],
        ]);

        AiModel::updateOrCreate(
            ['ai_provider_id' => $data['ai_provider_id'], 'model_key' => $data['model_key']],
            ['display_name' => $data['display_name']]
        );

        return back()->with('status', 'Model registry entry saved. Enable the provider and model, then test the connection.');
    }

    public function testModel(AiModel $model, AiGateway $gateway): RedirectResponse
    {
        abort_unless($model->is_enabled && $model->provider?->is_enabled, 422, 'Enable the provider and model before testing.');

        try {
            $gateway->reply([
                ['role' => 'user', 'content' => 'Reply with the single word READY.'],
            ], 'GCC', $model);

            return back()->with('status', 'Connection successful: '.$model->display_name.' returned a response.');
        } catch (Throwable $exception) {
            report($exception);

            $status = $exception instanceof RequestException ? ' (HTTP '.$exception->response->status().')' : '';

            return back()->withErrors(['provider_test' => 'Connection test failed'.$status.'. Check the provider URL, API key, model ID and server outbound HTTPS access.']);
        }
    }

    public function setDefaultModel(AiModel $model): RedirectResponse
    {
        abort_unless($model->is_enabled && $model->provider()->where('is_enabled', true)->exists(), 422, 'Enable the provider and model before making it the default.');

        AiModel::query()->update(['is_default' => false]);
        $model->update(['is_default' => true]);

        return back()->with('status', 'Default AI model updated.');
    }

    public function toggleProvider(AiProvider $provider): RedirectResponse
    {
        $provider->update(['is_enabled' => ! $provider->is_enabled]);

        return back()->with('status', 'Provider availability updated.');
    }

    public function toggleModel(AiModel $model): RedirectResponse
    {
        $model->update(['is_enabled' => ! $model->is_enabled]);

        return back()->with('status', 'Model availability updated.');
    }

    public function savePolicy(Request $request, CountryPolicy $policy): RedirectResponse
    {
        $data = $request->validate([
            'policy_text' => ['required', 'string', 'max:20000'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);

        $policy->update([
            'policy_text' => $data['policy_text'],
            'is_enabled' => $request->boolean('is_enabled'),
        ]);

        return back()->with('status', 'Policy profile saved.');
    }
}
