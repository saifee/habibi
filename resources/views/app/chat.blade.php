@extends('layouts.app')
@section('title', 'HABIBI AI Chat')
@section('content')
<section class="chat-shell">
    <aside class="chat-sidebar">
        <a class="button button-gold button-full" href="{{ route('chat.create') }}">＋ New conversation</a>
        <h3>Your conversations</h3>
        @forelse($conversations as $item)
            <a class="chat-thread {{ $conversation?->id === $item->id ? 'active' : '' }}" href="{{ route('chat.show', $item) }}">{{ $item->title }}</a>
        @empty
            <p class="muted">Your conversations will appear here.</p>
        @endforelse
        <p class="chat-disclaimer">AI responses can be inaccurate. Verify important religious, legal, medical and financial information with qualified sources.</p>
    </aside>
    <div class="chat-main">
        <div class="chat-topline"><div><span class="eyebrow">HABIBI AI / PRIVATE CHAT</span><h1>Your Gulf-aware AI companion</h1></div><span class="status-pill">LIVE TEST</span></div>
        @if(session('chat_error'))<div class="alert">{{ session('chat_error') }}</div>@endif
        <div class="chat-messages" id="chat-messages">
            @if($conversation)
                @foreach($conversation->messages as $message)
                    <article class="chat-bubble {{ $message->role === 'user' ? 'user' : 'assistant' }}">
                        <small>{{ $message->role === 'user' ? 'You' : 'HABIBI AI' }}</small>
                        <div>{{ $message->content }}</div>
                        @if($message->role === 'assistant' && $message->model_key)<small class="message-meta">{{ $message->model_key }}</small>@endif
                    </article>
                @endforeach
            @else
                <div class="chat-empty"><div class="chat-empty-mark">ح</div><h2>Marhaba. أهلاً وسهلاً</h2><p>Ask in Arabic or English. Choose your country so HABIBI can apply the right local context.</p></div>
            @endif
        </div>
        @if($conversation)
            <form class="chat-composer" method="POST" action="{{ route('chat.send', $conversation) }}">
                @csrf
                <label for="country_code">Country context</label>
                <select id="country_code" name="country_code">
                    @foreach(['SA'=>'Saudi Arabia','AE'=>'United Arab Emirates','QA'=>'Qatar','KW'=>'Kuwait','BH'=>'Bahrain','OM'=>'Oman'] as $code=>$country)
                        <option value="{{ $code }}" @selected(($conversation->country_code ?: auth()->user()->country_code) === $code)>{{ $country }}</option>
                    @endforeach
                </select>
                <textarea name="message" rows="3" maxlength="8000" required placeholder="Write your message… / اكتب رسالتك هنا" autofocus>{{ old('message') }}</textarea>
                <div class="composer-footer"><span>Do not share passwords, payment details or sensitive personal information.</span><button class="button button-gold" type="submit">Send message ↑</button></div>
            </form>
        @else
            <a class="button button-gold" href="{{ route('chat.create') }}">Start a conversation</a>
        @endif
    </div>
</section>
<script>
const box=document.getElementById('chat-messages');if(box){box.scrollTop=box.scrollHeight;}
</script>
@endsection