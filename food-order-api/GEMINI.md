# Food Order API

## Project Overview

This is a Food Order API built using the Laravel framework. It provides a comprehensive set of endpoints for managing user authentication, restaurants, menu items, shopping carts, orders, user addresses, favorite dishes/restaurants, and payment processing. The API also includes administrative functionalities for order management.

**Key Technologies:**
*   **Backend Framework:** Laravel (PHP)
*   **Authentication:** Laravel Sanctum (for API token authentication)
*   **Payment Processing:** Stripe (via `stripe/stripe-php` library)
*   **Database:** Configurable via Laravel's database abstraction (typically MySQL, PostgreSQL, SQLite).

## Building and Running

This project uses Composer for PHP dependency management and npm/Yarn for frontend assets (though primarily a backend API, `package.json` suggests some frontend build steps).

### Setup

To set up the project locally, run the following command:

```bash
composer run setup
```

This script will:
1.  Install PHP dependencies via Composer.
2.  Copy `.env.example` to `.env` if `.env` does not exist.
3.  Generate an application key.
4.  Run database migrations (`php artisan migrate --force`).
5.  Install Node.js dependencies via npm.
6.  Build frontend assets (`npm run build`).

**Note:** After running setup, you may need to configure your `.env` file with database credentials and other environment-specific settings.

### Running the Development Server

To run the development server, queue listener, logs, and frontend watcher concurrently, use:

```bash
composer run dev
```

This command leverages `npx concurrently` to run:
*   `php artisan serve`: Laravel's built-in development server.
*   `php artisan queue:listen --tries=1 --timeout=0`: Listens for queue jobs.
*   `php artisan pail --timeout=0`: Tails logs for real-time monitoring.
*   `npm run dev`: Watches for changes in frontend assets.

### Running Tests

To execute the project's tests, use:

```bash
composer run test
```

This command will:
1.  Clear the configuration cache.
2.  Run PHPUnit tests.

## Development Conventions

*   **Coding Style:** Laravel Pint is used for enforcing coding standards, as indicated by the `laravel/pint` dev dependency.
*   **API Structure:** API routes are defined in `routes/api.php` and handled by controllers within `app/Http/Controllers/Api`.
*   **Database Migrations:** Database schema changes are managed through Laravel migrations (`database/migrations`).
*   **Seeders:** Initial data for the application can be populated using database seeders (`database/seeders`).
*   **Models:** Eloquent ORM models are located in `app/Models/`.
*   **Authentication:** API authentication relies on Laravel Sanctum.
*   **Authorization:** Policies and gates are used for fine-grained authorization, as seen with `can:create-restaurant` and `can:admin` middleware in `routes/api.php`.
