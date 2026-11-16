@extends('layouts.app')
@section('title', __('HABIBI AI').' — '.__('Intelligence with a Gulf Heart.'))
@section('content')
<section class="hero">
    <div class="hero-copy">
        <div class="eyebrow"><span class="pulse"></span>{{ __('Secure Arabic-first AI platform') }}</div>
        <h1>{{ __('Your intelligent companion') }}<br><em>{{ __('Intelligence with a Gulf Heart.') }}</em></h1>
        <p class="hero-lead">{{ __('Arabic-first intelligence for the Gulf and the world.') }}</p>
        <p class="hero-sub">{{ __('Explore tomorrow, rooted in our language and culture.') }}</p>
        <div class="hero-actions">
            <a class="button button-gold button-large" href="{{ route('register') }}">{{ __('Start exploring') }} <span>←</span></a>
            <a class="text-link" href="#about">{{ __('About') }} <span>↗</span></a>
        </div>
        <div class="hero-note">{{ __('Demonstration only — no AI model is connected yet.') }}</div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="glow"></div><div class="arabic-mark">ح</div>
        <div class="art-caption">لغة · معرفة · مستقبل</div>
        <div class="floating-chip chip-top">AR <span>العربية أولاً</span></div>
        <div class="floating-chip chip-bottom">GCC <span>6 countries</span></div>
    </div>
</section>
<section class="feature-section" id="about">
    <div class="section-heading"><span class="eyebrow">THE HABIBI AI VISION</span><h2>{{ __('A new kind of AI experience') }}</h2><p>{{ __('Built around language, knowledge and people.') }}</p></div>
    <div class="feature-grid">
        <article class="feature-card" id="research"><div class="feature-icon">✦</div><h3>{{ __('Arabic Heritage & Scholarship') }}</h3><p>{{ __('Explore literature, scholarship and trusted knowledge.') }}</p><span class="card-index">01 / KNOWLEDGE</span></article>
        <article class="feature-card" id="gcc"><div class="feature-icon">⌘</div><h3>{{ __('Gulf intelligence') }}</h3><p>{{ __('Six countries. Distinct voices. Shared horizons.') }}</p><span class="card-index">02 / CULTURE</span></article>
        <article class="feature-card"><div class="feature-icon">◈</div><h3>{{ __('Education and enterprise') }}</h3><p>{{ __('A foundation for learning, institutions and innovation.') }}</p><span class="card-index">03 / IMPACT</span></article>
    </div>
</section>
<section class="closing-band"><div><span class="eyebrow">HABIBI AI · حبيبي</span><h2>{{ __('Explore tomorrow, rooted in our language and culture.') }}</h2></div><a class="button button-gold" href="{{ route('register') }}">{{ __('Create account') }} ↗</a></section>
@endsection
