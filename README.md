# Water Usage

This project was developed as my high school final project during the 2023–2024 school year, with the guidance and support of Prof. Dr. Uroš Ocepek (Dr. Uki).

Built with Laravel 10, Blade and JavaScript, the application provides an interactive visualization of water consumption across Slovenia and Europe.

Users can explore interactive maps, compare agricultural, domestic and industrial water consumption, and view school rankings based on their accumulated points.

![Home page with the Slovenia and Europe map options](docs/home.png)

## Features

- Interactive maps of Slovenia and Europe
- Water consumption visualization
- Agricultural, domestic and industrial water usage comparison
- Interactive charts
- School locations and rankings

## Data and scope

The original MySQL database was stored separately and is missing from this archive. The restored demo uses **synthetic data**, including school scores. These values are not real measurements.

A fresh SQLite database contains:

- 193 Slovenian map areas
- 12 months of water consumption data per area
- 44 European country entries
- 9 schools

The first commit contains the original application with private settings removed. Subsequent commits introduce local setup, demo data, navigation fixes and tests.

The original login and game buttons are placeholders.

## Technologies

- PHP 8.2
- Laravel 10
- Blade
- JavaScript
- Bootstrap 5
- Chart.js
- MySQL / SQLite

## Run locally

### Windows

Install PHP 8.2 with PDO SQLite, mbstring, OpenSSL and XML support, along with Composer 2.

Run the following command from the project directory:

```cmd
start.cmd
```

### macOS and Linux

```sh
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open [the home page](http://127.0.0.1:8000/home).

No separate MySQL server or Node build is required for the demo.

## Testing

```sh
php artisan test
```

## Author

**Roj Klopčič**

High school final project, 2024.