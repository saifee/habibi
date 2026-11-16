<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('habibi:about', function () {
    $this->comment('HABIBI AI — Phase 1 application foundation.');
})->purpose('Display HABIBI AI application information');
