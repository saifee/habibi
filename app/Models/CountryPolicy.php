<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryPolicy extends Model
{
    protected $fillable = ['country_code', 'country_name', 'policy_text', 'is_enabled'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean'];
    }
}
