@extends('layouts.app')
@section('title', __('Create account').' — HABIBI AI')
@section('content')
<section class="auth-wrap"><div class="auth-card"><span class="eyebrow">HABIBI AI</span><h1>{{ __('Create your HABIBI AI account') }}</h1>
@if($errors->any())<div class="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('register.store') }}">@csrf
<label>{{ __('Name') }}<input type="text" name="name" value="{{ old('name') }}" required autocomplete="name"></label>
<label>{{ __('Email address') }}<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
<label>{{ __('Password') }}<input type="password" name="password" required autocomplete="new-password"></label>
<label>{{ __('Confirm password') }}<input type="password" name="password_confirmation" required autocomplete="new-password"></label>
<button class="button button-gold button-full" type="submit">{{ __('Create account') }}</button>
</form><p class="auth-foot">{{ __('Already have an account?') }} <a href="{{ route('login') }}">{{ __('Sign in') }}</a></p></div></section>
@endsection
