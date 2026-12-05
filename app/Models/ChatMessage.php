<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class ChatMessage extends Model
{
    protected $fillable = [
        'conversation_id', 'role', 'content', 'provider_key', 'model_key',
        'prompt_tokens', 'completion_tokens',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }
}