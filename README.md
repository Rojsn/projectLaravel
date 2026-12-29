# Water Usage

My secondary school final project, developed in 2023–2024 with Laravel 10, Blade and JavaScript. The interface combines Slovenian and English text.

Choose Slovenia or Europe on the home page. Hover over a place to see its water use, then click to compare agricultural, household and industrial use. The Slovenian map also includes school pins. The home page ranks the top three schools by points.

![Home page with the Slovenia and Europe map options](docs/home.png)

## Data and scope

The original MySQL database was stored separately and is missing from this archive. The restored demo uses **synthetic data**, including school scores. These values are not real measurements. Place and school names come from the original maps and seed files. A fresh SQLite database contains 193 Slovenian map areas with 12 months of data each, 44 country entries and 9 schools.

The first commit contains the archived application with private settings removed. The second adds local setup, demo data, navigation fixes and tests. The original login and game buttons are placeholders. This project is intended for local use. Review and update its historical dependencies before hosting it as a live service.

## Run locally

Use PHP 8.2 with PDO SQLite, mbstring, OpenSSL and XML support, plus Composer 2. On Windows, run `start.cmd` from the project directory. It installs missing dependencies, initializes the demo database and starts the server. Open [the home page](http://127.0.0.1:8000/home). Press Ctrl+C to stop.

For a fresh clone on macOS or Linux, run these commands from the project directory.

```sh
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

No separate MySQL server or Node build is needed for the demo. Bootstrap and Chart.js 4.4.9 are served locally. Some fonts and icons load from external providers.

Run `php artisan test` to test against an in-memory SQLite database. Keep the local .env file and database out of Git.
