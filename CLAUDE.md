# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Мастерская писателей is a Laravel-based content management system for writers. It's being redesigned with Laravel 12 to provide a modern social networking platform that includes features like blogs, topics, comments, user profiles, and various writing-related tools.

## Tech Stack

### Backend
- **Framework**: Laravel 12.x (PHP 8.4+)
- **Database**: SQLite (default) / MySQL (Docker)
- **Cache/Session**: Database driver
- **Queue**: Database driver
- **Email**: MailHog for development, Postfix for production
- **Container**: Docker with docker-compose

### Frontend
- **Build Tool**: Vite 7.x
- **CSS Framework**: Tailwind CSS v4
- **JavaScript**: Vanilla JS with Axios for HTTP requests

### Development Tools
- **Code Style**: Laravel Pint
- **Testing**: PHPUnit 11.x
- **Debugging**: Xdebug (configurable)
- **Package Management**: Composer 2.x, NPM

## Key Commands

### Laravel Commands (run from src/ directory)
```bash
# Start Laravel development server with all services
cd src && composer run dev

# Run artisan commands
cd src && php artisan [command]

# Common artisan commands
php artisan migrate              # Run database migrations
php artisan migrate:fresh --seed # Rebuild database with seeds
php artisan tinker              # Interactive PHP shell
php artisan cache:clear         # Clear application cache
php artisan config:clear        # Clear config cache
php artisan route:list          # Show all routes
php artisan make:controller     # Create new controller
php artisan make:model          # Create new model
php artisan make:migration      # Create new migration

# Testing
cd src && composer test         # Run PHPUnit tests
cd src && vendor/bin/phpunit   # Run PHPUnit directly

# Code formatting
cd src && vendor/bin/pint      # Format PHP code with Laravel Pint

# Frontend build
cd src && npm run dev           # Start Vite dev server
cd src && npm run build         # Build for production
```

### Docker Environment
```bash
# Set up local overrides (first time only)
cp docker-compose.override.yml.example docker-compose.override.yml
# Edit docker-compose.override.yml as needed

# Start all services
docker compose up -d

# View logs
docker compose logs -f

# Access PHP container
docker compose exec php bash

# Run Laravel commands in container
docker compose exec php php /app/artisan [command]
docker compose exec php composer install --working-dir=/app
docker compose exec php npm install --prefix=/app

# Access MySQL
docker compose exec mysql mysql -u app_user -p
# Password: app_password
```

### Debugging with Xdebug
```bash
# Enable Xdebug temporarily (for current session)
XDEBUG_ENABLED=true docker compose up -d php

# Or add to your .env file for persistent enabling
echo "XDEBUG_ENABLED=true" >> .env
docker compose up -d php

# Disable Xdebug (better performance)
XDEBUG_ENABLED=false docker compose up -d php
```

**Xdebug Configuration:**
- Xdebug is installed but disabled by default for performance
- Set `XDEBUG_ENABLED=true` in your `.env` file or as environment variable
- Configured for remote debugging on port 9000
- IDE key: `PHPSTORM`
- Host: `host.docker.internal`
- After changing XDEBUG_ENABLED, restart PHP service: `docker compose restart php php-cron`

### Running Tests
```bash
# Run tests locally
cd src && composer test

# Run tests in Docker container
docker compose exec php bash
cd /app
vendor/bin/phpunit

# For specific test file
vendor/bin/phpunit tests/Unit/ExampleTest.php

# Run with coverage
vendor/bin/phpunit --coverage-html coverage
```


## Laravel Project Structure

The Laravel application is located in the `src/` directory with the following structure:

```
src/
├── app/                # Application core code
│   ├── Http/          # Controllers, Middleware, Requests
│   ├── Models/        # Eloquent models
│   └── Providers/     # Service providers
├── bootstrap/         # Framework bootstrap files
├── config/           # Configuration files
├── database/         # Migrations, factories, seeders
│   ├── migrations/   # Database migrations
│   ├── factories/    # Model factories for testing
│   └── seeders/      # Database seeders
├── public/           # Public assets and entry point (index.php)
├── resources/        # Views, raw assets, language files
│   ├── views/        # Blade templates
│   ├── css/          # CSS files (processed by Vite)
│   └── js/           # JavaScript files (processed by Vite)
├── routes/           # Route definitions
│   └── web.php       # Web routes
├── storage/          # Compiled views, logs, cache
├── tests/            # PHPUnit tests
├── .env              # Environment configuration (not in git)
├── .env.example      # Environment configuration template
├── artisan           # Laravel CLI tool
├── composer.json     # PHP dependencies
├── package.json      # Node.js dependencies
└── vite.config.js    # Vite configuration
```

## Environment Configuration

Laravel uses the `.env` file for environment-specific configuration. Key settings:

- **APP_ENV**: Set to `local` for development, `production` for production
- **APP_DEBUG**: Set to `true` for development to see detailed errors
- **APP_KEY**: Application encryption key (auto-generated)
- **DB_CONNECTION**: Database driver (`sqlite` default, can use `mysql`)
- **QUEUE_CONNECTION**: Queue driver (`database` for async jobs)
- **CACHE_STORE**: Cache driver (`database` for caching)
- **SESSION_DRIVER**: Session storage (`database`)

When using Docker, you may need to adjust database settings to connect to the MySQL container:
```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=app_db
DB_USERNAME=app_user
DB_PASSWORD=app_password
```

## Development Notes

- The application runs at the path `/app/` inside containers
- File permissions are set to user 1000:1000 in containers
- Laravel uses SQLite by default (database file at `src/database/database.sqlite`)
- Logs are stored in `src/storage/logs/`
- Compiled Blade templates are cached in `src/storage/framework/views/`
- Use `php artisan config:cache` for production to optimize configuration loading
- Run `npm install` in the `src/` directory before starting development

## Docker Guidelines

- **NEVER** specify the `version` field in any docker-compose YAML files
- This applies to ALL docker-compose files including:
  - `docker-compose.yml`
  - `docker-compose.override.yml`
  - `docker-compose.prod.yml`
  - Any example or template files (e.g., `docker-compose.prod.yml.example`, `docker-compose.override.yml.example`)
- The version field is obsolete and will generate warnings
- Modern docker-compose works without version specification
- Use `.example` suffix (not `.dist`) for example configuration files for consistency

## Repository Structure

- **IMPORTANT**: The `./src/` directory contains the application code

## Claude Code Guidelines

- **EXTREMELY IMPORTANT**: You have ALWAYS keep track of the folder you are in. Root folder is for infrastructure and playwright execution. `src/` folder is for the project codebase. KEEP IT IN MIND ALWAYS!
- **EXTREMELY IMPORTANT**: You should NEVER perform any actions outside of current working directory!
- **EXTREMELY IMPORTANT**: Do not commit or push changes to git unless instructed!
- **EXTREMELY IMPORTANT**: Never make changes to production server data unless explicitly instructed and confirmed!
- **EXTREMELY IMPORTANT**: When checking Laravel logs, ALWAYS take at least 200 lines (tail -200) because Laravel has very long stack traces and the actual error message is often at the beginning!
- **IMPORTANT**: Always use the context7 MCP server to get up-to-date documentation for any package, framework, or library. Use `mcp__context7__resolve-library-id` first to get the library ID, then `mcp__context7__get-library-docs` to fetch the documentation.

## Playwright Testing Guidelines
- 
- **IMPORTANT**: All Playwright scripts should be created and run from the root project's folder, not `src`
- **IMPORTANT**: All Playwright scripts for checking/fixing problems MUST be placed in the `temp/scripts` folder
- **IMPORTANT**: When testing with Playwright, test ONLY with Chromium unless explicitly told otherwise (use `--project=chromium`)
- **IMPORTANT**: Playwright test commands MUST NOT require user input or Ctrl+C to break - use `--reporter=list` or `--reporter=line` to avoid HTML report server
- **IMPORTANT**: ALWAYS run Playwright tests from the main project root directory (`/Users/kerby/Projects/Personal/wcg_redesigned`), NOT from `src` subdirectory
- This ensures clear separation between permanent E2E tests (`tests/e2e/`) and temporary diagnostic/fix scripts
- The `temp/scripts` folder is for one-off scripts used to diagnose or fix specific issues
- Example structure:
  - `tests/e2e/` - Permanent E2E test suites
  - `temp/scripts/` - Temporary Playwright scripts for debugging/fixing issues
- Example commands:
  - `npm test -- --project=chromium --reporter=list` - Run tests with Chromium only, no HTML server
  - `npx playwright test temp/scripts/check-issue.js --project=chromium --reporter=list` - Run temp script without blocking
