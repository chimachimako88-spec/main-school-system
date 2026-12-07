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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Realtime application updates

Authenticated pages listen for application data changes over Laravel Reverb and reload automatically when a change is broadcast. Pages with unsaved form edits defer the reload to avoid losing work.

Run `composer run dev` to start the web server, queue worker, Vite, and Reverb together. For a fresh installation, `composer setup` generates local Reverb credentials with `php artisan reverb:install`.

In production, configure the `REVERB_*` and `VITE_REVERB_*` values for the public WebSocket host, run `php artisan reverb:start` as a managed service, and keep a Laravel queue worker running to deliver broadcasts.

## Redis cache and sessions

The application uses Redis for its shared cache and sessions by default. Install and run a Redis-compatible server, then configure `REDIS_HOST`, `REDIS_PORT`, `REDIS_CLIENT=predis`, and (if required) `REDIS_PASSWORD` in `.env`. The Predis client is included, so the PHP Redis extension is not required. Existing installations with explicit `CACHE_STORE` or `SESSION_DRIVER` values should change them to `redis` and set `SESSION_STORE=redis`. Keep the same Redis service and prefix across all application instances so cache entries and logged-in sessions are shared.

The admin report-card index keeps its current filtered records fresh on each request, caches only its summary counts for up to one minute, and invalidates those counts when report cards are saved or deleted. Subject-result details are not loaded on the index because that page does not display them.

## Automatic notifications

Creating an invoice sends an in-app notification to active administrators, the linked student account, and the linked parent account. Unexpected server errors are reported to active administrators with a generic, non-sensitive message; expected validation, authorization, and not-found responses do not trigger alerts. Repeated errors from the same code location are deduplicated for 10 minutes.

## Academic-year creation rules

Creation forms offer only the academic year whose inclusive start and end dates contain today's date. The server also rejects creates that select another year or link records from a different year. Historical records remain available on list, report, and edit pages. If no year or more than one year is active by date, record creation is blocked until an administrator corrects the year dates.
