# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

WriterCenter is a PHP-based content management system built on the LiveStreet CMS framework. It's a social networking platform for writers that includes features like blogs, topics, comments, user profiles, and various writing-related tools.

For comprehensive documentation, see the [`docs/`](docs/) directory, particularly:
- [System Overview](docs/architecture/system-overview.md)
- [Directory Structure](docs/architecture/directory-structure.md)
- [Development Setup](docs/development/setup.md)

## Tech Stack

- **Email**: MailHog for development, Postfix for production
- **Container**: Docker with docker-compose

## Key Commands

### Starting the Development Environment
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
# Run PHPUnit tests from PHP container
docker compose exec php bash
cd /app
vendor/bin/phpunit

# For specific test file
vendor/bin/phpunit tests/Unit/TestExporter.php
```


## Development Notes

- The application runs at the path `/app/` inside containers
- File permissions are set to user 1000:1000 in containers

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

- **EXTREMELY IMPORTANT**: You should NEVER perform any actions outside of current working directory!
- **EXTREMELY IMPORTANT**: Do not commit or push changes to git unless instructed!
- **EXTREMELY IMPORTANT**: Never make changes to production server data unless explicitly instructed and confirmed!

## Playwright Testing Guidelines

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
