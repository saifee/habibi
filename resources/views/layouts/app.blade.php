<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#103b32">
    <meta name="description" content="{{ __('Secure Arabic-first AI platform') }}">
    <title>@yield('title', __('HABIBI AI'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/habibi.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}"><span class="brand-mark">ح</span><span>HABIBI <b>AI</b></span></a>
    <nav class="nav-links">
        <a href="{{ route('home') }}">{{ __('Home') }}</a>
        <a href="{{ route('home') }}#research">{{ __('Research') }}</a>
        <a href="{{ route('home') }}#gcc">{{ __('GCC') }}</a>
        <a href="{{ route('home') }}#about">{{ __('About') }}</a>
    </nav>
    <div class="nav-actions">
        @if(app()->getLocale() === 'ar')
            <a class="lang-link" href="{{ route('language.update', 'en') }}">English</a>
        @else
            <a class="lang-link" href="{{ route('language.update', 'ar') }}">العربية</a>
        @endif
        @auth
            <a class="button button-outline" href="{{ route('dashboard') }}">{{ __('Your workspace') }}</a>
        @else
            <a class="button button-outline" href="{{ route('login') }}">{{ __('Sign in') }}</a>
            <a class="button button-gold" href="{{ route('register') }}">{{ __('Create account') }}</a>
        @endauth
    </div>
</header>
<main>@yield('content')</main>
<footer class="footer"><span>© {{ date('Y') }} HABIBI AI</span><span>{{ __('Intelligence with a Gulf Heart.') }}</span></footer>
</body>
</html>
