# Varshil Kodinariya: Portfolio (Laravel)

A one-page freelance portfolio built with Laravel 13. It has no front-end build step: styles are in `public/css/site.css` and the script is in `public/js/site.js`.

## Edit your content

All text, projects, services, skills and links are in **`config/portfolio.php`**.
To show a **Résumé** button, copy your PDF to `public/Varshil_Kodinariya_Resume.pdf`.

## Run locally

With PHP 8.3+ and Composer installed:

```bash
composer install
php artisan migrate
php artisan serve        # http://localhost:8000
```

Without PHP, use Docker:

```bash
docker run --rm -it -p 8000:8000 -v "$PWD":/app -w /app composer:2 \
  php artisan serve --host=0.0.0.0 --port=8000
```

## Contact form and inbox

- Each enquiry is saved to the database and emailed to the address in `config/portfolio.php`.
- Read enquiries at **`/inbox`**. Set `ADMIN_USER` and `ADMIN_PASSWORD` in `.env` first. If no password is set, `/inbox` returns 404.
- Spam protection: a hidden honeypot field and a limit of 5 submissions per minute.
- To receive real emails, set the `MAIL_*` values in `.env`. For Gmail, use an App Password:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=kodinariyavarshil55@gmail.com
MAIL_PASSWORD="your-16-char-app-password"
MAIL_FROM_ADDRESS=kodinariyavarshil55@gmail.com
```

## Deploy (Hostinger or any PHP host)

1. Upload the project, or `git clone` it on the server, and run `composer install --no-dev --optimize-autoloader`.
2. Copy `.env.example` to `.env`, then set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://yourdomain.com`, `ADMIN_PASSWORD` and the mail settings.
3. Run `php artisan key:generate`, `php artisan migrate --force` and `php artisan config:cache`.
4. Point the domain's document root at the **`public/`** folder.
5. Make `storage/` and `bootstrap/cache/` writable.
