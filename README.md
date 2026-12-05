# HABIBI AI — حبيبي AI

**Intelligence with a Gulf Heart.**  
**ذكاء يفهمك. من الخليج، وللخليج.**

Arabic-first, English-switchable application foundation for the GCC.

## Current foundation
- Laravel 13 / PHP 8.3+
- Arabic default, English switch
- Automatic RTL/LTR direction
- Gulf-inspired public landing page
- Registration, login, logout and protected dashboard
- MySQL migrations and Hostinger shared-hosting guide
- Admin-managed AI provider and model registry for Qwen, DeepSeek, OpenAI / ChatGPT, Anthropic / Claude, xAI / Grok and OpenAI-compatible endpoints
- Live server-side chat gateway for OpenAI-compatible APIs and Anthropic Messages API
- Private conversations, GCC country context, model connection tests, default model selection and basic usage logs
- Encrypted-at-rest provider API credentials
- Shared GCC policy baseline with separate Saudi, UAE, Qatar, Kuwait, Bahrain and Oman profiles

## Install
1. Install PHP 8.5, Composer 2 and MySQL locally.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Set database credentials.
5. Run `php artisan key:generate`.
6. Run `php artisan migrate`.
7. Run `php artisan serve`.

See [HOSTINGER-DEPLOYMENT.md](HOSTINGER-DEPLOYMENT.md) for production deployment and [README-AI-MANAGEMENT.md](README-AI-MANAGEMENT.md) for provider, model and country-policy administration.

## Grant administrator access
Register your account, then run this from the application terminal:
`php artisan habibi:make-admin your-email@example.com`

Sign in and open `/admin/ai-management`.

## Important implementation boundary
The first live chat gateway is implemented for controlled testing with OpenAI-compatible providers and Anthropic. An administrator must configure a valid API key and exact model ID, enable the provider/model, test the connection and select a default model. Country policies are sent as system instructions, not enforced by a certified moderation engine. Basic token/request/latency logs are stored; cost calculation, quotas, robust independent moderation, RAG, billing and production hardening remain future work.

## Stack
Laravel 13, Blade, MySQL, plain CSS. No Node build, Docker, Redis, Python service or GPU is required for the current foundation.

## Security
Never commit `.env`, API keys, database credentials, production dumps, or private user data. Keep `APP_DEBUG=false` in production. Set a strong `APP_KEY` before storing provider credentials. HTTPS is required for production.

## Roadmap
Phase 1: Foundation and bilingual interface.  
Phase 2A: Provider/model registry and GCC policy configuration foundation.  
Phase 2B: Secure model gateway, provider adapters, routing and response policy enforcement.  
Phase 3: Arabic Heritage & Scholarship knowledge centre.  
Phase 4: GCC country experiences and admin controls.  
Phase 5: subscriptions, enterprise and education features.

This repository is an evolving application scaffold, not a deployed production service. Validate dependencies, migrations and runtime behavior in a local/staging environment before production deployment.
