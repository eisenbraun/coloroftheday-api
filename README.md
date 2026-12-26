# Color of the Day

The Color of the Day API is a very basic read-only API designed for educational purposes. The API will accept a date (`YYYY-MM-DD`) and returns a CSS hex value and name (if available).

Color of the Day runs on Laravel 12 and requires no database.

## Setup

Requires PHP 8.2+ and Composer.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Endpoints

There is only one endpoint `/api/` and it takes a single attribute `date`. The date can be any past or future date.

```
http://colors.zoodinkers.com/api?date=2027-04-01
```