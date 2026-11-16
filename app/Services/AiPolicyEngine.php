<?php

namespace App\Services;

use App\Models\CountryPolicy;

class AiPolicyEngine
{
    /**
     * Build policy context for a future model request.
     * Country-specific policy is additive to the shared GCC baseline.
     */
    public function systemInstructions(?string $countryCode = null): string
    {
        $baseline = CountryPolicy::query()
            ->where('country_code', 'GCC')
            ->where('is_enabled', true)
            ->value('policy_text');

        $country = strtoupper((string) $countryCode);
        $specific = $country !== '' && $country !== 'GCC'
            ? CountryPolicy::query()
                ->where('country_code', $country)
                ->where('is_enabled', true)
                ->value('policy_text')
            : null;

        return collect([
            'You are operating within HABIBI AI. Follow the platform policy context below while remaining accurate, respectful, transparent about uncertainty, and clear about the distinction between law, platform policy, cultural context and scholarly opinion.',
            $baseline,
            $specific ? 'Additional country profile for '.$country.': '.$specific : null,
        ])->filter()->implode("\n\n");
    }
}
