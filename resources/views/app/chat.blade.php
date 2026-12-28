@extends('layouts.app')
@section('title', __('Chat').' — HABIBI AI')
@section('content')
<section class="chat-shell">
    <aside class="chat-sidebar">
        <form method="POST" action="{{ route('chat.create') }}">@csrf<button class="button button-gold button-full" type="submit">＋ {{ __('New conversation') }}</button></form>
        <h3>{{ __('Your conversations') }}</h3>
        @forelse($conversations as $item)
            <a class="chat-thread {{ $conversation?->id === $item->id ? 'active' : '' }}" href="{{ route('chat.show', $item) }}" dir="auto">{{ $item->title === 'New conversation' ? __('New conversation') : $item->title }}</a>
        @empty
            <p class="muted">{{ __('Your conversations will appear here.') }}</p>
        @endforelse
        <p class="chat-disclaimer">{{ __('AI responses can be inaccurate. Verify important religious, legal, medical and financial information with qualified sources.') }}</p>
    </aside>
    <div class="chat-main">
        <div class="chat-topline"><div><span class="eyebrow">HABIBI AI / PRIVATE CHAT</span><h1>{{ __('Your Gulf-aware AI companion') }}</h1></div><span class="status-pill">{{ __('LIVE TEST') }}</span></div>
        @if(session('chat_error'))<div class="alert">{{ session('chat_error') }}</div>@endif
        @if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
        <div class="chat-messages" id="chat-messages">
            @if($conversation)
                @foreach($conversation->messages as $message)
                    <article class="chat-bubble {{ $message->role === 'user' ? 'user' : 'assistant' }}">
                        <small>{{ $message->role === 'user' ? __('You') : 'HABIBI AI' }}</small>
                        <div dir="auto">{{ $message->content }}</div>
                        @if($message->role === 'assistant' && $message->model_key)<small class="message-meta">{{ $message->model_key }}</small>@endif
                    </article>
                @endforeach
            @else
                <div class="chat-empty"><div class="chat-empty-mark">ح</div><h2>Marhaba. أهلاً وسهلاً</h2><p>{{ __('Ask in Arabic or English. Choose your country so HABIBI can apply the right local context.') }}</p></div>
            @endif
        </div>
        @if($conversation)
            <form class="chat-composer" id="chat-composer" method="POST" action="{{ route('chat.send', $conversation) }}">
                @csrf
                <label for="country_code">{{ __('Country context') }}</label>
                <select id="country_code" name="country_code">
                    @foreach(['SA'=>'Saudi Arabia','AE'=>'United Arab Emirates','QA'=>'Qatar','KW'=>'Kuwait','BH'=>'Bahrain','OM'=>'Oman'] as $code=>$country)
                        <option value="{{ $code }}" @selected(old('country_code', $conversation->country_code) === $code)>{{ __($country) }}</option>
                    @endforeach
                </select>
                <textarea name="message" dir="auto" aria-label="{{ __('Your message') }}" rows="3" maxlength="8000" required placeholder="Write your message… / اكتب رسالتك هنا" autofocus>{{ old('message') }}</textarea>
                <div class="composer-footer"><span>{{ __('Do not share passwords, payment details or sensitive personal information.') }}</span><button class="button button-gold" type="submit" data-waiting="{{ __('Waiting for the answer…') }}">{{ __('Send message') }} ↑</button></div>
            </form>
        @else
            <form method="POST" action="{{ route('chat.create') }}">@csrf<button class="button button-gold button-full" type="submit">{{ __('Start a conversation') }}</button></form>
        @endif
    </div>
</section>
<script>
const box=document.getElementById('chat-messages');if(box){box.scrollTop=box.scrollHeight;}
// Answers can take a while; block a second click so the same question is not sent (and billed) twice.
const composer=document.getElementById('chat-composer');
if(composer){
    const button=composer.querySelector('button[type=submit]'),label=button.textContent;
    composer.addEventListener('submit',()=>{button.disabled=true;button.textContent=button.dataset.waiting;});
    window.addEventListener('pageshow',()=>{button.disabled=false;button.textContent=label;});
}
</script>
@endsection
