<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('is_admin')->default(false)->after('password');
        });

        Schema::create('ai_providers', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('provider_key', 50)->unique();
            $table->string('base_url', 500)->nullable();
            $table->text('api_key')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();
        });

        Schema::create('ai_models', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ai_provider_id')->constrained('ai_providers')->cascadeOnDelete();
            $table->string('display_name', 120);
            $table->string('model_key', 190);
            $table->boolean('is_enabled')->default(false);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['ai_provider_id', 'model_key'], 'ai_models_provider_model_unique');
        });

        Schema::create('country_policies', function (Blueprint $table): void {
            $table->id();
            $table->string('country_code', 3)->unique();
            $table->string('country_name', 100);
            $table->longText('policy_text');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });

        $baseline = 'HABIBI AI policy baseline: Follow applicable law and platform safety requirements. Be respectful toward Islam, other religions, cultures, families and communities. Do not stereotype people or present one interpretation as the only scholarly view where legitimate disagreement exists. Support respectful religious discussion, comparative study, education, history and academic research. Distinguish verified facts, official legal information, scholarly interpretations and personal opinions. Do not fabricate religious rulings, legal advice, citations or official positions. When local rules are uncertain or changing, say so and recommend checking authoritative sources. Do not facilitate violence, exploitation, abuse, harassment or illegal activity.';
        $countries = [
            ['GCC', 'Shared GCC baseline'],
            ['SA', 'Saudi Arabia'],
            ['AE', 'United Arab Emirates'],
            ['QA', 'Qatar'],
            ['KW', 'Kuwait'],
            ['BH', 'Bahrain'],
            ['OM', 'Oman'],
        ];
        foreach ($countries as [$code, $name]) {
            DB::table('country_policies')->insert([
                'country_code' => $code,
                'country_name' => $name,
                'policy_text' => $code === 'GCC' ? $baseline : '',
                'is_enabled' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('country_policies');
        Schema::dropIfExists('ai_models');
        Schema::dropIfExists('ai_providers');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('is_admin');
        });
    }
};
