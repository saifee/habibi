<?php

use App\Http\Controllers\Admin\AiManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\LocaleController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('public.home'))->name('home');

Route::get('/language/{locale}', [LocaleController::class, 'update'])
    ->whereIn('locale', ['ar', 'en'])->name('language.update');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1,auth')->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1,auth')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', fn () => view('app.dashboard'))->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'create'])->middleware('throttle:20,1,chat-create')->name('chat.create');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->whereNumber('conversation')->name('chat.show');
    Route::post('/chat/{conversation}/messages', [ChatController::class, 'send'])
        ->whereNumber('conversation')->middleware('throttle:chat-send')->name('chat.send');

    Route::prefix('admin')->name('admin.')->middleware(EnsureAdmin::class)->group(function (): void {
        Route::get('/ai-management', [AiManagementController::class, 'index'])->name('ai.index');
        Route::post('/ai/providers', [AiManagementController::class, 'storeProvider'])->name('ai.providers.store');
        Route::patch('/ai/providers/{provider}/toggle', [AiManagementController::class, 'toggleProvider'])->name('ai.providers.toggle');
        Route::post('/ai/models', [AiManagementController::class, 'storeModel'])->name('ai.models.store');
        Route::patch('/ai/models/{model}/default', [AiManagementController::class, 'setDefaultModel'])->name('ai.models.default');
        Route::post('/ai/models/{model}/test', [AiManagementController::class, 'testModel'])->middleware('throttle:5,1,ai-test')->name('ai.models.test');
        Route::patch('/ai/models/{model}/toggle', [AiManagementController::class, 'toggleModel'])->name('ai.models.toggle');
        Route::put('/ai/policies/{policy}', [AiManagementController::class, 'savePolicy'])->name('ai.policies.update');
    });
});
