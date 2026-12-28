<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('chat-send', fn (Request $request) => Limit::perMinute(10)
            ->by((string) $request->user()?->id)
            ->response(fn () => back()->withInput()
                ->with('chat_error', __('You are sending messages too quickly. Please wait a minute and try again.'))));
    }
}
