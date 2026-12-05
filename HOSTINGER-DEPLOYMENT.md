# Hostinger Shared Hosting Deployment — HABIBI AI
## 1. Create hosting resources
1. Add your new domain/subdomain as a website in Hostinger hPanel.
2. Create a MySQL database and database user; grant all privileges.
3. Record the database host, name, username and password shown by hPanel.
4. In PHP Configuration, select PHP 8.5 if available for this website.
5. Check extensions: ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, pdo, pdo_mysql, session, tokenizer and xml.

## 2. Build the app locally
Install PHP 8.5 and Composer 2, then:
```bash
git clone https://github.com/saifee/habibi.git
cd habibi
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan route:list
```
Set database details in .env and run migrations locally if a local MySQL database is available:
```bash
php artisan migrate
```

## 3. Upload securely
Recommended layout (adapt paths to Hostinger File Manager):
```
/home/ACCOUNT/domains/YOURDOMAIN/
    habibi_app/   # complete Laravel project, vendor/ and .env
    public_html/  # ONLY contents of habibi_app/public/
```
Upload the full project into habibi_app outside public_html. Upload the contents of habibi_app/public/ into public_html. Edit public_html/index.php and point the two paths to the private folder:
```php
require __DIR__.'/../habibi_app/vendor/autoload.php';
$app = require_once __DIR__.'/../habibi_app/bootstrap/app.php';
```
Keep .env outside the public web root. Never upload it into public_html. If your account directory layout differs, use the exact path shown in hPanel.

## 4. Configure production .env
```dotenv
APP_NAME="HABIBI AI"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY
APP_DEBUG=false
APP_URL=https://YOURDOMAIN
APP_LOCALE=ar
APP_FALLBACK_LOCALE=en
DB_CONNECTION=mysql
DB_HOST=HOST_FROM_HOSTINGER
DB_PORT=3306
DB_DATABASE=DATABASE_NAME
DB_USERNAME=DATABASE_USER
DB_PASSWORD="DATABASE_PASSWORD"
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```
Preserve the generated APP_KEY. Never commit credentials or share .env.

## 5. Run migrations and cache
If SSH is available:
```bash
cd ~/domains/YOURDOMAIN/habibi_app
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
Confirm CLI PHP is 8.5. Use a version-specific PHP binary only if its exact path is confirmed in your Hostinger account. If SSH is unavailable, do not create a public Artisan runner; ask for the hPanel options and use a secure alternative.

## 6. Verify
- Homepage loads in Arabic with RTL layout.
- Language switch changes to English/LTR and back.
- Registration, login, dashboard and logout work.
- APP_DEBUG=false.
- /.env is not publicly accessible.
- SSL/HTTPS is enabled.
- Remove archives, temporary scripts and backups from public_html.

## Live testing boundary
The application now includes an initial server-side AI chat gateway for OpenAI-compatible APIs and Anthropic. Configure a provider and exact model ID in /admin/ai-management, test the connection, and select a default model. Shared hosting runs the Laravel web app and calls external model APIs; it does not run vLLM, GPU inference, Python services or vector databases. See HOSTINGER-LIVE-TESTING.md for the test workflow and limitations.
