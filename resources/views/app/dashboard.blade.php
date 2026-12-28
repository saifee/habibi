@extends('layouts.app')
@section('title', __('Your workspace').' — HABIBI AI')
@section('content')
<section class="dashboard-wrap">
    <div class="dashboard-heading">
        <div><span class="eyebrow">HABIBI AI / WORKSPACE</span><h1>{{ __('Welcome') }}, {{ auth()->user()->name }}</h1><p>{{ __('Your workspace foundation is ready.') }}</p></div>
        <div class="dashboard-actions">
            <a class="button button-gold" href="{{ route('chat.index') }}">{{ __('Open HABIBI Chat') }}</a>
            @if(auth()->user()->is_admin)<a class="button button-outline" href="{{ route('admin.ai.index') }}">{{ __('AI Management') }}</a>@endif
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="button button-outline" type="submit">{{ __('Sign out') }}</button></form>
        </div>
    </div>
    <div class="notice"><strong>✦ {{ __('Live testing mode') }}</strong><p>{{ __('Chat is available when an administrator has configured and enabled an AI provider, API key and model. Responses may be inaccurate; verify important information.') }}</p></div>
    <div class="workspace-grid">
        <article class="workspace-card"><span>01</span><h2>{{ __('Your intelligent companion') }}</h2><p>{{ __('Chat in Arabic or English with country-aware context.') }}</p><a class="button button-gold" href="{{ route('chat.index') }}">{{ __('Start chatting') }}</a></article>
        <article class="workspace-card"><span>02</span><h2>{{ __('Arabic Heritage & Scholarship') }}</h2><p>{{ __('Explore literature, scholarship and trusted knowledge.') }}</p><span class="status-pill">{{ __('KNOWLEDGE CENTRE — IN DEVELOPMENT') }}</span></article>
        <article class="workspace-card"><span>03</span><h2>{{ __('Gulf intelligence') }}</h2><p>{{ __('Six countries. Distinct voices. Shared horizons.') }}</p><span class="status-pill">{{ __('COUNTRY CONTEXT ENABLED') }}</span></article>
    </div>
</section>
@endsection
