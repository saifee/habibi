@extends('layouts.app')
@section('title', __('Sign in').' — HABIBI AI')
@section('content')
<section class="auth-wrap"><div class="auth-card"><span class="eyebrow">HABIBI AI</span><h1>{{ __('Welcome back') }}</h1>
@if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login.store') }}">@csrf
<label>{{ __('Email address') }}<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
<label>{{ __('Password') }}<input type="password" name="password" required autocomplete="current-password"></label>
<label class="remember"><input type="checkbox" name="remember"> {{ __('Remember me') }}</label>
<button class="button button-gold button-full" type="submit">{{ __('Sign in') }}</button>
</form><p class="auth-foot">{{ __("Don't have an account?") }} <a href="{{ route('register') }}">{{ __('Create account') }}</a></p></div></section>
@endsection
