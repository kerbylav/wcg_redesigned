# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

WriterCenter is a PHP-based content management system built on the LiveStreet CMS framework. It's a social networking platform for writers that includes features like blogs, topics, comments, user profiles, and various writing-related tools.

For comprehensive documentation, see the [`docs/`](docs/) directory, particularly:
- [System Overview](docs/architecture/system-overview.md)
- [Directory Structure](docs/architecture/directory-structure.md)
- [Development Setup](docs/development/setup.md)

## Tech Stack

- **Backend**: PHP 7.0 (runs in Docker via PHP-FPM)
- **Framework**: LiveStreet CMS (custom MVC framework)
- **Database**: MySQL 8.0
- **Cache**: Redis 6
- **Template Engine**: Smarty
- **Frontend**: Mootools for JS, Vue.js components in `./src/`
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


## Architecture Overview

### Core Structure

The application follows a modular MVC architecture:

- **Engine** (`/src/www/engine/`): Core framework classes
  - `Engine.class.php`: Main engine class that bootstraps the application
  - `Router.class.php`: Handles URL routing to actions
  - `Module.class.php`: Base class for all modules
  - `Action.class.php`: Base class for controller actions

- **Actions** (`/src/www/classes/actions/`): Controllers that handle HTTP requests
  - Each action corresponds to a page type (Blog, Topic, Profile, etc.)
  - Actions extend from `Action.class.php`

- **Modules** (`/src/www/classes/modules/`): Business logic components
  - `User`: User management and authentication
  - `Blog`: Blog functionality
  - `Topic`: Topic/article management
  - `Comment`: Comment system
  - `ACL`: Access control lists

- **Plugins** (`/src/www/plugins/`): Extensible plugin system
  - Each plugin has its own directory with classes, templates, and config
  - Plugins can hook into system events and extend functionality

### Database

The application uses MySQL with an ORM layer:
- Base ORM classes: `EntityORM`, `MapperORM`, `ModuleORM`
- Database name: `wcg_test` (development)
- Connection is managed through the module system

### Templates

- Located in `/src/www/templates/skin/`
- Uses Smarty template engine
- Compiled templates cached in `/src/www/templates/compiled/`

### Background Processing

- Background tasks handled by PHP cron service
- Tasks include email sending, report generation, project imports
- Uses lock files to prevent concurrent execution

### Caching

- Redis: Used for general caching

### Frontend Components

- Vue.js components in `/src/www/` for interactive features:
  - Action lists
  - Editorial windows
  - Filters and pagination
  - Components are not built with a bundler - loaded directly

## Important Directories

- `/src/`: Main application code
- `/src/config/`: Configuration files
- `/src/engine/`: Core framework files
- `/src/classes/`: Application-specific classes
- `/src/plugins/`: Plugin directory
- `/src/templates/`: Smarty templates
- `/src/uploads/`: User uploaded files
- `/src/logs/`: Application logs
- `/src/tmp/`: Temporary files and locks

## Development Notes

- The application runs at the path `/app/` inside containers
- File permissions are set to user 1000:1000 in containers
- Error reporting is enabled in development (see index.php)
- Profiler logs are written to `/src/logs/`
- Multiple cron jobs run various maintenance tasks (see `/src/include/cron/`)

## Documentation

Comprehensive documentation is available in the `docs/` directory:

- [Quick Start Guide](docs/getting-started/quick-start.md)
- [Development Setup](docs/development/setup.md)
- [Testing Guide](docs/development/testing.md)
- [Plugin Development](docs/development/plugins.md)
- [Troubleshooting](docs/operations/troubleshooting.md)
- [Network Configuration](docs/configuration/networking.md)
- [Mail Server Setup](docs/mail-server/setup.md)

## Quick Reference

See [Quick Reference](docs/QUICK_REFERENCE.md) for common commands and tasks.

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
- Files in `./src/` can exist uncommitted in the main repository - this is normal
- Only commit files from `./src/` to the main repository if **explicitly instructed**
- The WriterCenter application code in `./src/www/` is managed independently

## Production Server Access

### Connection Details
- **SSH Access**: `forge@host3.kerby.pro`
- **Project Path**: `/home/forge/writercenter.ru/`
- **Environment**: Docker-based (same structure as development)

### Important Guidelines
- **NEVER make changes to production data unless explicitly instructed and confirmed**
- **Always test scripts locally before running on production**
- **Clean up any test files created on production after debugging**

### Working with Production
1. Production uses the same Docker structure as development
2. Database credentials are in `.env` file - use `source .env` to load them
3. MySQL access: `docker compose exec mysql mysql -u $MYSQL_USER -p$MYSQL_PASSWORD $MYSQL_DATABASE`
4. PHP container: `docker compose exec php bash`
5. The `src/www` is a git submodule - check both main repo and submodule status

### Common Production Tasks
```bash
# Check Docker containers status
ssh forge@host3.kerby.pro "cd /home/forge/writercenter.ru && docker compose ps"

# View logs
ssh forge@host3.kerby.pro "cd /home/forge/writercenter.ru && docker compose logs -f [service_name]"

# Access PHP container
ssh forge@host3.kerby.pro "cd /home/forge/writercenter.ru && docker compose exec php bash"

# Check git status (main repo and source)
ssh forge@host3.kerby.pro "cd /home/forge/writercenter.ru && git status"
ssh forge@host3.kerby.pro "cd /home/forge/writercenter.ru/src && git status"
```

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

## Icon Design Best Practices

When creating SVG icons for the project (especially for maintenance pages or UI elements):

### Design Principles
1. **Use thin lines**: Keep stroke-width between 0.75-1.5 for elegance
2. **Clear visual metaphor**: Every element should serve a purpose
3. **Minimalist approach**: Remove unnecessary decorative elements
4. **Professional appearance**: Clean, modern line art style

### Technical Guidelines
- Use `stroke` instead of thick filled shapes for modern look
- Main elements: `stroke-width="1"` 
- Detail lines: `stroke-width="0.75"`
- Important paths (arrows): `stroke-width="1.25"`
- Small indicators (LEDs): `r="0.3"` for circles
- Apply `stroke-linecap="round" stroke-linejoin="round"` for smooth edges

### Example Structure
```svg
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
  <!-- Main shapes -->
  <rect x="2" y="7" width="7" height="10" rx="0.5" />
  
  <!-- Detail lines -->
  <line x1="3.5" y1="9" x2="7.5" y2="9" stroke-width="0.75" />
  
  <!-- Status indicators -->
  <circle cx="4" cy="15" r="0.3" fill="currentColor" />
  
  <!-- Directional elements -->
  <path d="M9.5 12 L14.5 12" stroke-width="1.25" />
</svg>
```