# Color of the Day

The Color of the Day API is a very basic read-only API designed for educational purposes. Give it a date and it returns a CSS hex value and name (if available). Version 2 can also return a whole month of colors, or do the reverse: give it a hex value and it returns the date.

Color of the Day runs on Laravel 13 and requires no database.

## Setup

Requires PHP 8.3+ and Composer.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Run the tests with `php artisan test`.

## Version 2

```
GET https://colors.zoodinkers.com/api/v2
```

| Parameter | Description |
| --- | --- |
| `date` | A date in the format `YYYY-MM-DD`, or a month in the format `YYYY-MM`. Defaults to today (UTC). |
| `hex` | A six digit hex color, such as `11dddd`. Not case-sensitive. A leading `#` must be written as `%23`. |

Both parameters are optional, but only one can be used at a time.

```
https://colors.zoodinkers.com/api/v2?date=2027-05-10
https://colors.zoodinkers.com/api/v2?hex=11dddd
```

Both of these requests return:

```json
{
	"status": "success",
	"data": {
		"date": "2027-05-10",
		"hex": "#11dddd",
		"name": "Fish Boy"
	}
}
```

| Property | Description |
| --- | --- |
| `date` | The date the color belongs to. |
| `hex` | The CSS hex value of the color. |
| `name` | The name of the color, or of the closest named color. Similar colors can share a name. **NOTE:** Color names may not correspond to CSS color names and should not be used as such. |

### A month of colors

Leave the day off the date to get every color in that month.

```
https://colors.zoodinkers.com/api/v2?date=2027-05
```

`data` is then an array with one color per day, in date order. This example is shortened:

```json
{
	"status": "success",
	"data": [
		{
			"date": "2027-05-01",
			"hex": "#467b48",
			"name": "Kemp Kelly"
		},
		{
			"date": "2027-05-02",
			"hex": "#0bb39f",
			"name": "Pool Green"
		}
	]
}
```

### Errors

Errors have a `status` of `fail`, or `error` for a server problem. `data` describes what went wrong.

```json
{
	"status": "fail",
	"data": {
		"hex": ["No date found for this color."]
	}
}
```

| Status code | Reason |
| --- | --- |
| `422` | The date or hex is invalid, or both were sent. |
| `404` | No date has that color. There are more colors than dates from year 0000 to 9999, so about 4 in 5 colors have no date. |
| `429` | Too many requests. The limit is 60 per minute. |

### How it works

Colors are calculated, not stored. Each day is numbered, and the number is scrambled with steps that can all be undone. See `app/Services/ColorOfTheDay.php`.

Most colors have no name of their own, so they get the name of the named color that looks closest. See `app/Services/ColorNameMatcher.php`.

## Version 1

Version 1 is still available at `/api` and `/api/v1`. Its colors are different from version 2.

```
https://colors.zoodinkers.com/api?date=2027-04-01
```

It takes a single optional parameter, `date`. Invalid `date` values return a `422` status.

```json
{
	"date": "2027-04-01",
	"hex": "#9c0fb3",
	"name": null
}
```

## Credits

Version 2 color names come from [color-names](https://github.com/meodai/color-names) by David Aerne, used under the MIT License.
