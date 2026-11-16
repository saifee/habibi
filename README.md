# HABIBI AI — حبيبي AI

**Intelligence with a Gulf Heart.**  
**ذكاء يفهمك. من الخليج، وللخليج.**

Arabic-first, English-switchable application foundation for the GCC.

## Phase 1
- Laravel 13 / PHP 8.3+
- Arabic default, English switch
- Automatic RTL/LTR direction
- Premium Gulf-inspired public landing page
- Registration, login, logout and protected dashboard
- MySQL-ready migration
- Hostinger shared-hosting deployment guide
- No AI model is connected yet. Chat and research are clearly marked as future phases.

## Install
1. Install PHP 8.5, Composer 2 and MySQL locally.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Set database credentials.
5. Run `php artisan key:generate`.
6. Run `php artisan migrate`.
7. Run `php artisan serve`.

See [HOSTINGER-DEPLOYMENT.md](HOSTINGER-DEPLOYMENT.md) for production deployment.

## Stack
Laravel 13, Blade, MySQL, plain CSS. No Node build, Docker, Redis, Python service or GPU is required for Phase 1.

## Security
Never commit `.env`, API keys, database credentials, production dumps, or private user data. Keep `APP_DEBUG=false` in production.

## Roadmap
Phase 1: Foundation and bilingual interface.  
Phase 2: Chat workspace and model gateway integration.  
Phase 3: Arabic Heritage & Scholarship knowledge centre.  
Phase 4: GCC country experiences and admin controls.  
Phase 5: subscriptions, enterprise and education features.

This repository is an initial application scaffold, not a deployed production service.
