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

There is only one endpoint `/api/` and it takes a single attribute `date`. The date can be any past or future date. Invalid `date` values will return a `422` status.

```
http://colors.zoodinkers.com/api?date=2027-04-01
```

## Returned Data
The returned JSON object will always return three properties: `date`, `hex`, and `name`.

```json
{
	"date": "2027-04-01",
	"hex": "#9c0fb3",
	"name": null
}
```

| Property | Description |
| --- | --- |
| `date` | The provided date when making the request or the current date if no date was provided. |
| `hex`  | The CSS hex value for the provided date's color |
| `name` | The color name, if available, or `null` if not. **NOTE:** Color names may not correspond to CSS color names and should not be used as such. |

