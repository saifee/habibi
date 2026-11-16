<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiProvider extends Model
{
    protected $fillable = ['name', 'provider_key', 'base_url', 'api_key', 'is_enabled'];
    protected $hidden = ['api_key'];

    protected function casts(): array
    {
        return ['api_key' => 'encrypted', 'is_enabled' => 'boolean'];
    }

    public function models(): HasMany
    {
        return $this->hasMany(AiModel::class);
    }
}
