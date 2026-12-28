# HABIBI AI — Hostinger Live Testing

This branch adds the first live AI chat path to the Laravel application. It is intended for controlled development testing on Hostinger Shared Hosting, not a public production launch.

## What is included
- Authenticated, private conversations and chat messages.
- Per-conversation GCC country selection (SA, AE, QA, KW, BH, OM).
- Server-side provider calls; browser clients never receive provider API keys.
- OpenAI-compatible chat completions for Qwen, DeepSeek, OpenAI, xAI and compatible endpoints.
- Anthropic Messages API support for Claude.
- Encrypted provider API keys using Laravel encrypted model casts.
- Admin model enable/disable, default model selection and a small connection test.
- GCC baseline plus additive country-specific policy instructions.
- Basic usage records: requests, provider/model, latency, token counts and failures.
- Per-user chat send throttling and admin test throttling. Sign-up and login are limited per IP address.

## Hostinger requirements
- PHP 8.3+ (the repository requires PHP ^8.3).
- Composer 2.
- MySQL with InnoDB.
- Required PHP extensions: ctype, curl, fileinfo, mbstring, openssl, pdo, pdo_mysql, tokenizer, xml, and json.
- HTTPS enabled.
- Outbound HTTPS requests permitted by the hosting account.

No Python, Node build, Docker, Redis, Qdrant or GPU is required for this initial web application. Do not attempt to run vLLM or a 32B/72B model on shared hosting.

## Deployment
Follow HOSTINGER-DEPLOYMENT.md. Deploy the merged application code with Composer dependencies, keep the complete Laravel project and .env outside public_html, and expose only the contents of Laravel's public/ directory.

After uploading:
```bash
php artisan optimize:clear
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Set APP_ENV=production, APP_DEBUG=false, a valid HTTPS APP_URL, and a strong generated APP_KEY. Do not regenerate an existing key after storing encrypted provider credentials.

## First administrator
Register through the website, then run:
```bash
php artisan habibi:make-admin your-email@example.com
```
Sign in and open /admin/ai-management.

## Connect the first model
1. Obtain an API key directly from the model provider.
2. Add the provider in AI Management.
3. Use the provider's official API base URL. For OpenAI-compatible providers, include the API version path, normally ending in /v1. For Anthropic, use https://api.anthropic.com/v1.
4. Add the exact model identifier required by the provider.
5. Enable the provider and model.
6. Click Test connection.
7. Make the model the default.
8. Open HABIBI Chat and send a non-sensitive test prompt.

Provider defaults when Base URL is blank:
- Qwen: https://dashscope-intl.aliyuncs.com/compatible-mode/v1
- DeepSeek: https://api.deepseek.com/v1
- OpenAI: https://api.openai.com/v1
- xAI: https://api.x.ai/v1
- Anthropic: https://api.anthropic.com/v1

For other providers, choose Other OpenAI-compatible API and enter the provider's documented compatible endpoint.

## Important limitations
- Country policy text is included in the model's system instructions. It is not a certified or deterministic religious, legal, cultural or safety moderation engine.
- There is no independent judge model, prompt-injection classifier, ingestion pipeline, RAG corpus, Arabic scholar knowledge graph, vector database, automated source verification, subscription billing, or enterprise tenant isolation in this initial live-testing slice.
- The first gateway supports standard non-streaming chat responses. Provider-specific features and tool calling are not implemented.
- Usage token counts depend on what the provider returns. Cost calculation and user quotas are not yet implemented. Registration is open, so anyone with an account can spend on your provider key: set a spending limit in the provider's own dashboard before sharing the site.
- The connection test sends a small real API request and may incur provider charges.
- The configured provider receives the user's prompt and recent conversation context. Review its privacy, data-retention and regional-processing terms. Do not use real sensitive personal, health, financial or confidential data during early testing.
- The app must not be marketed as a source of fatwas. For personal religious rulings, users should consult qualified scholars.

## Before production
Run the full test suite, verify PHP syntax and migrations against both MySQL and SQLite where supported, test provider error handling, review data retention and account deletion, add robust moderation and prompt-injection tests, add cost limits and abuse controls, and complete a security review. A successful Hostinger page load is not evidence that the AI system is production-ready.
