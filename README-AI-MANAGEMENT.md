# HABIBI AI — Model and GCC Policy Management

This phase adds an administrator-managed registry for external AI providers and models, plus a shared GCC policy baseline and six country-specific profiles.

## Included
- Provider registry for Qwen, DeepSeek, OpenAI / ChatGPT, Anthropic / Claude, xAI / Grok and OpenAI-compatible endpoints.
- Model registry with exact provider model IDs.
- Encrypted-at-rest provider API keys using Laravel's encrypted Eloquent cast.
- Administrator-only management screen.
- Shared GCC baseline plus SA, AE, QA, KW, BH and OM policy profiles.
- AiPolicyEngine service to compose the baseline and country-specific instructions for each model request.
- Artisan command to grant admin access to an existing account.

## Setup
1. Pull the latest main branch and run composer install if needed.
2. Run php artisan migrate.
3. Register your user account through the website.
4. Grant administrator access from the server terminal:
   php artisan habibi:make-admin your-email@example.com
5. Sign in and open /admin/ai-management.
6. Add a provider, then add one or more exact model IDs.

## Security
- Set a strong APP_KEY before saving provider API keys. Laravel encrypted casts rely on the application encryption key.
- Keep .env out of Git. Never put real provider keys in source files, issues, logs or screenshots.
- Provider API keys are hidden from model serialization and are not displayed in the admin UI after saving.
- Restrict access to the admin route and protect the application with HTTPS.
- Rotate any key that may have been exposed.

## Important implementation boundary
Chat requests go to the default enabled model of an enabled provider, with the country-aware policy text as system instructions. If the default is unavailable, the first other enabled model is used. Test connection sends one small real request. The platform does not moderate generated responses, enforce quotas, or charge users. See HOSTINGER-LIVE-TESTING.md.

## Policy design
The GCC profile is a common minimum. Country profiles add context and must not silently overwrite the shared baseline. Administrators should distinguish binding law, official guidance, platform safety rules, cultural context and scholarly opinions. The system should preserve respectful discussion, comparative religion, education and legitimate research, including where scholarly views differ.
