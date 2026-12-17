# Imran Dev BD package hub

Use PHP 8.4 with intl, mbstring, DOM, curl, zip, GD and PDO, Composer 2 and Node 22. Run in hub on a fresh checkout.

~~~sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan filament:assets
npm ci
npm run build
php artisan test
php artisan catalog:sync --now
php artisan catalog:owner me@imrandev.bd
php artisan serve
~~~

Keep the generated key stable. Set GITHUB_TOKEN to a read-only public repository token in the private environment before syncing. Set GITHUB_WEBHOOK_SECRET to a random secret matching the GitHub webhook configured for JSON push, issues and release events at /hooks/github. Sign in at /admin and enroll an authenticator. Never put credentials into Git.

## Existing Windows workspace

From the workspace root, run .\Start-Hub.ps1 to serve on loopback port 8108. Pass Artisan arguments to the same script for maintenance. The ignored php.ini uses the existing local PHP installation and Windows CA export. On another machine configure PHP independently.

## Production preparation

Use MySQL with utf8mb4, DB_CONNECTION=mysql and private DB credentials. Set APP_ENV=production, APP_DEBUG=false, APP_URL to the HTTPS origin, SESSION_SECURE_COOKIE=true, REDIS_CLIENT=predis, QUEUE_CONNECTION=redis and CACHE_STORE=redis. Set queue retry_after above 180 seconds via REDIS_QUEUE_RETRY_AFTER=240. Use a shared cache for unique jobs. Point FastPanel only at hub/public. Deny dotfiles and route missing paths to index.php. Enable TLS.

Run schedule:run every minute and supervise php artisan queue:work --timeout=180 --tries=3 with stopwaitsecs above 180. Monitor /up, failed_jobs and sync_runs. Verify the configured FPM extensions, backup restoration, MFA enrollment, asset paths, queue retries and signatures on staging before launch. Deployment has not been validated.
