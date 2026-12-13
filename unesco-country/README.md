## UNESCO admin portal

Sign in at `/admin` with your username or email address. Access requires an administrator account. Create or promote one from this directory:

```bash
php artisan migrate
php artisan unesco:make-admin your@email.com --username=your-username
php artisan storage:link
npm run build
```

The command prompts for a password of at least 12 characters. There are no built-in production credentials.

The dashboard links to dedicated editors:

- **Banner:** opening words, ordered photo/video slides, video cover pictures and automatic playback.
- **Notices & ticker:** ordered announcements, draft/published state, publication and expiry dates, banner/ticker visibility, links and ticker speed.
- **Pages & content:** English and French text for the homepage, institutional pages, leadership, programme areas, existing programmes, heritage, contact details and footer.
- **News, Programmes, Events and Publications:** articles, programme information, event dates and registration, reports and downloadable files.
- **Gallery:** photo/video uploads, YouTube links, captions, descriptions, ordering and visibility.
- **Image library:** searchable website pictures, uploads, site-wide replacements and restoration of originals.
- **Advertisements:** artwork, destination links, English/French copy, homepage or footer placement, publication windows and order.
- **Enquiry inbox:** contact submissions and follow-up.

Visibility switches for existing notices, the banner panel and the ticker save immediately. Use Save changes for notice text, dates and newly added notices. Save other changes before leaving an editor or switching languages. Article publishing requires a publication date. Draft, future and expired notices are hidden publicly; the banner notice panel stays hidden when there are no published notices. The older content-manager URL remains available for the chatbot setting and older bookmarks.

New uploads use the public disk under `storage/app/public`. Existing website images and videos remain under `public/images` and `public/videos`. Keep `storage/app/public` writable and the `public/storage` symlink when deploying. Run `php artisan migrate --force` during deployment for advertisement storage and the existing `admi` administrator username correction; the correction preserves the password and skips an occupied `admin` username.

The editor accepts images up to 15 MB and videos up to 50 MB; publication documents accept PDF or Word files up to 20 MB. `public/.user.ini` sets PHP upload limits for hosts supporting per-directory configuration. Configure the web server request limit to at least 64 MB as well. For local testing with these upload limits, run from `public/`:

```bash
php -d upload_max_filesize=50M -d post_max_size=64M -S 127.0.0.1:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
```

Run `php artisan test` from the application directory for access, login, resource editing, uploads and website-save regression checks. Tests use an isolated in-memory database.

### Programmes and translations

Active programmes created in admin appear immediately in the selected area of the public programme directory, on their detail pages and in site search. Set the programme area and fill the English and French tabs. Archived or deleted programmes are hidden publicly. The edit page provides a website preview link.

The public `/fr` site uses the maintained French catalogue in `resources/lang/fr.json`. Routes and media paths are shared across languages. In the banner, notices, gallery and page editors, choose English or Français to edit that language; save before switching. French content overrides are stored separately from English overrides.

### Contact enquiries and email delivery

Open **Enquiry inbox** in admin to search submissions, mark them new/read/replied and add private follow-up notes. Original sender details and message text are read-only. Public contact submissions are retained even when email is unavailable.

Use **Notification inbox** to set the recipient address, or configure `CONTACT_NOTIFICATION_EMAIL` in the environment. An inbox address saved in admin takes precedence. Configure a live Laravel mail transport (for example `MAIL_MAILER=smtp` with the provider's host, port, credentials and authorised sender), then run a queue worker:

```bash
php artisan queue:work --tries=3 --timeout=30
```

The `log` and `array` mailers do not deliver email; the inbox shows **not_configured** for these modes. Delivery is shown as pending, sent or failed. Jobs retry three times, and failed or previously unconfigured messages can be sent from the inbox once the mail configuration is corrected. Restart queue workers after changing mail configuration. No SMTP credentials or production admin passwords are stored in source control.

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
