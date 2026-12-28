@extends('layouts.app')
@section('title', __('AI Management').' — HABIBI AI')
@section('content')
<section class="dashboard-wrap">
    <div class="dashboard-heading">
        <div><span class="eyebrow">HABIBI AI / ADMINISTRATION</span><h1>{{ __('AI Management') }}</h1><p>Manage model providers, model IDs and the shared GCC / country policy profiles.</p></div>
        <a class="button button-outline" href="{{ route('dashboard') }}">{{ __('Back to workspace') }}</a>
    </div>
    @if(session('status'))<div class="notice"><strong>{{ session('status') }}</strong></div>@endif
    @if($errors->any())<div class="notice"><strong>Please correct the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="workspace-grid usage-grid">
        <article class="workspace-card"><span>30 DAYS</span><h2>{{ number_format($usage['requests']) }}</h2><p>AI requests</p></article>
        <article class="workspace-card"><span>30 DAYS</span><h2>{{ number_format($usage['prompt_tokens'] + $usage['completion_tokens']) }}</h2><p>Reported tokens</p></article>
        <article class="workspace-card"><span>30 DAYS</span><h2>{{ number_format($usage['failed']) }}</h2><p>Failed requests</p></article>
    </div>

    <div class="workspace-grid">
        <article class="workspace-card">
            <span>01</span><h2>Register an AI provider</h2>
            <p>API credentials are encrypted at rest by Laravel and are never rendered back into this page.</p>
            <form method="POST" action="{{ route('admin.ai.providers.store') }}" class="admin-form">@csrf
                <label>Provider name<input name="name" required maxlength="100" placeholder="Qwen"></label>
                <label>Provider type<select name="provider_key" required>
                    <option value="qwen">Qwen</option><option value="deepseek">DeepSeek</option><option value="openai">OpenAI / ChatGPT</option><option value="anthropic">Anthropic / Claude</option><option value="xai">xAI / Grok</option><option value="openai_compatible">Other OpenAI-compatible API</option>
                </select></label>
                <label>API base URL (blank keeps the saved URL, or uses the provider default)<input type="url" name="base_url" maxlength="500" placeholder="https://api.example.com/v1"></label>
                <label>API key<input type="password" name="api_key" autocomplete="new-password" maxlength="10000" placeholder="Paste provider API key"></label>
                <button class="button button-gold" type="submit">Save provider</button>
            </form>
        </article>
        <article class="workspace-card">
            <span>02</span><h2>Register a model</h2>
            <p>Use the exact model identifier supplied by the provider.</p>
            <form method="POST" action="{{ route('admin.ai.models.store') }}" class="admin-form">@csrf
                <label>Provider<select name="ai_provider_id" required>@foreach($providers as $provider)<option value="{{ $provider->id }}">{{ $provider->name }}</option>@endforeach</select></label>
                <label>Display name<input name="display_name" required maxlength="120" placeholder="Qwen model"></label>
                <label>Provider model ID<input name="model_key" required maxlength="190" placeholder="provider/model-id"></label>
                <button class="button button-gold" type="submit" @disabled($providers->isEmpty())>Save model</button>
            </form>
        </article>
    </div>

    <article class="workspace-card admin-section"><h2>Configured providers and models</h2>
        @forelse($providers as $provider)
            <div class="admin-record"><div><strong>{{ $provider->name }}</strong><p>{{ $provider->provider_key }} · {{ $provider->base_url ?: 'Provider default endpoint' }} · {{ $provider->api_key ? 'API key stored' : 'No API key stored' }}</p>
                @foreach($provider->models as $model)<div class="admin-model"><div><strong>{{ $model->display_name }}</strong> <code>{{ $model->model_key }}</code> @if($model->is_default)<span class="status-pill">DEFAULT</span>@endif</div>
                    @if($model->is_enabled && $provider->is_enabled)
                    <form method="POST" action="{{ route('admin.ai.models.test', $model) }}">@csrf<button class="button button-outline" type="submit">Test connection</button></form>
                    @endif
                    <form method="POST" action="{{ route('admin.ai.models.toggle', $model) }}">@csrf @method('PATCH')<button class="button button-outline" type="submit">{{ $model->is_enabled ? 'Disable model' : 'Enable model' }}</button></form>
                    @if($model->is_enabled && $provider->is_enabled && !$model->is_default)
                    <form method="POST" action="{{ route('admin.ai.models.default', $model) }}">@csrf @method('PATCH')<button class="button button-outline" type="submit">Make default</button></form>
                    @endif
                </div>@endforeach
            </div><form method="POST" action="{{ route('admin.ai.providers.toggle', $provider) }}">@csrf @method('PATCH')<button class="button button-outline" type="submit">{{ $provider->is_enabled ? 'Disable provider' : 'Enable provider' }}</button></form></div>
        @empty <p>No providers registered yet.</p> @endforelse
    </article>

    <article class="workspace-card admin-section"><h2>GCC values and country policy profiles</h2>
        <p>Each country profile is additive to the shared baseline. Keep legal requirements, platform rules, cultural guidance and scholarly disagreement clearly distinguished. Do not use these settings to suppress respectful education or legitimate academic discussion.</p>
        @foreach($policies as $policy)
            <form method="POST" action="{{ route('admin.ai.policies.update', $policy) }}" class="policy-form">@csrf @method('PUT')
                <div class="policy-heading"><strong>{{ $policy->country_name }} ({{ $policy->country_code }})</strong><label><input type="checkbox" name="is_enabled" value="1" @checked($policy->is_enabled)> Enabled</label></div>
                <textarea name="policy_text" rows="5" maxlength="20000" required>{{ $policy->policy_text }}</textarea>
                <button class="button button-outline" type="submit">Save {{ $policy->country_name }} profile</button>
            </form>
        @endforeach
    </article>
    <div class="notice"><strong>Live inference is enabled for configured providers.</strong><p>Choose one enabled model as the default. Chat requests are sent server-side; API keys are encrypted in the database and are never exposed to browsers. Country policies are injected as model instructions. This is an early testing guardrail, not a certified religious, legal or safety moderation system. Review provider privacy terms before sending user data. Never paste production secrets into GitHub or support messages.</p></div>
</section>
@endsection
