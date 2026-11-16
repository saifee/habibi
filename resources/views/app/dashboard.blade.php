@extends('layouts.app')
@section('title', __('Your workspace').' — HABIBI AI')
@section('content')
<section class="dashboard-wrap"><div class="dashboard-heading"><div><span class="eyebrow">HABIBI AI / WORKSPACE</span><h1>{{ __('Welcome') }}, {{ auth()->user()->name }}</h1><p>{{ __('Your workspace foundation is ready.') }}</p></div>
<div class="dashboard-actions">
@if(auth()->user()->is_admin)<a class="button button-gold" href="{{ route('admin.ai.index') }}">{{ __('AI Management') }}</a>@endif
<form method="POST" action="{{ route('logout') }}">@csrf<button class="button button-outline" type="submit">{{ __('Sign out') }}</button></form>
</div></div>
<div class="notice"><strong>✦ {{ __('Demonstration only — no AI model is connected yet.') }}</strong><p>{{ __('AI chat will be activated in a later phase.') }}</p></div>
<div class="workspace-grid"><article class="workspace-card"><span>01</span><h2>{{ __('Your intelligent companion') }}</h2><p>{{ __('AI chat will be activated in a later phase.') }}</p><span class="status-pill">COMING IN PHASE 2</span></article><article class="workspace-card"><span>02</span><h2>{{ __('Arabic Heritage & Scholarship') }}</h2><p>{{ __('Explore literature, scholarship and trusted knowledge.') }}</p><span class="status-pill">FOUNDATION</span></article><article class="workspace-card"><span>03</span><h2>{{ __('Gulf intelligence') }}</h2><p>{{ __('Six countries. Distinct voices. Shared horizons.') }}</p><span class="status-pill">FOUNDATION</span></article></div>
</section>
@endsection
