![CI](https://github.com/Ahmad-Alabd-Alomar/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

# Public Holidays

**Live:** [https://web-lab13-holidays-production-6108ff3c.up.railway.app](https://web-lab13-holidays-production-6108ff3c.up.railway.app)

## Red run (not deployed)
[https://github.com/Ahmad-Alabd-Alomar/web-lab13-holidays/actions/runs/52992644822](https://github.com/Ahmad-Alabd-Alomar/web-lab13-holidays/actions/runs/52992644822)

A small PHP app that shows public holidays by country and year. The frontend calls my backend endpoint (`api/holidays.php`), which fetches data from the public [Nager.Date API](https://date.nager.at/api/v3/PublicHolidays/{year}/{countryCode}).

## Endpoints
- `GET /api/holidays.php?country=BA&year=2027` — returns public holidays as JSON
- `GET /api/health.php` — returns app status and the currently deployed commit hash

## Run locally
```bash
composer install
php -S localhost:8000 -t public
vendor/bin/phpunit
