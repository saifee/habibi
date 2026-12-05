<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class AiUsageLog extends Model
{
    protected $fillable = [
        'user_id', 'ai_provider_id', 'ai_model_id', 'conversation_id',
        'prompt_tokens', 'completion_tokens', 'http_status', 'latency_ms', 'status',
    ];
}