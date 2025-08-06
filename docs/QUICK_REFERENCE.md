# Мастерская писателей Quick Reference

Common commands and operations for Мастерская писателей development and maintenance.

## Table of Contents

- [Docker Services](#docker-services)
- [Maintenance Mode](#maintenance-mode)
- [Image Optimizer](#image-optimizer)
- [Background Tasks](#background-tasks)
- [Database Operations](#database-operations)
- [Logs and Debugging](#logs-and-debugging)
- [Testing](#testing)

## Docker Services

### Starting Services

```bash
# Start all services
docker-compose up -d

# Start specific service
docker-compose up -d php nginx mysql

# View running services
docker-compose ps

# Stop all services
docker-compose down
```

### Service Health

```bash
# Check health status
docker-compose ps

# View service logs
docker-compose logs -f [service-name]

# Restart unhealthy service
docker-compose restart [service-name]
```

## Maintenance Mode

### Quick Commands

```bash
# Activate maintenance mode
docker-compose exec php cp maintenance.html.example maintenance.html

# Deactivate maintenance mode
docker-compose exec php rm maintenance.html

# Check if maintenance mode is active
docker-compose exec php ls -la maintenance.html
```

### During Migration

```bash
# Create custom maintenance page
echo "<h1>Миграция сервера в процессе</h1>" > src/www/maintenance.html

# Or use the example template
cp src/www/maintenance.html.example src/www/maintenance.html

# Verify it's working
curl -I https://writercenter.ru  # Should return 503

# Remove when done
rm src/www/maintenance.html
```

For detailed information, see [Maintenance Mode Documentation](operations/maintenance-mode.md).

## Image Optimizer

### Basic Operations

```bash
# Check optimizer status
docker-compose ps image-optimizer

# View optimizer logs
docker-compose logs -f image-optimizer

# View optimization results
tail -f logs/image-optimizer/image-optimization.log
```

### Manual Optimization

```bash
# Run optimization (last 7 days)
docker-compose exec -u optimizer image-optimizer \
  env IMAGE_OPTIMIZATION_AGE_DAYS=7 /scripts/optimize.sh

# Optimize all images from last 30 days
docker-compose exec -u optimizer image-optimizer \
  env IMAGE_OPTIMIZATION_AGE_DAYS=30 /scripts/optimize.sh

# Force optimize all images
docker-compose exec -u optimizer image-optimizer \
  env IMAGE_OPTIMIZATION_AGE_DAYS=9999 /scripts/optimize.sh
```

### Configuration

```bash
# Edit environment settings
nano .env

# Key variables:
IMAGE_OPTIMIZATION_INTERVAL_HOURS=2  # Run every N hours
IMAGE_OPTIMIZATION_AGE_DAYS=7        # Process last N days
```

## Background Tasks

### PHP Cron Tasks

```bash
# Monitor cron logs
docker-compose logs -f php-cron

# Check cron status
docker-compose exec php-cron ps aux

# Run specific cron manually
docker-compose exec php php www/include/cron/[script-name].php
```

## Database Operations

### Access MySQL

```bash
# Connect to MySQL CLI
docker-compose exec mysql mysql -u app_user -p
# Password: app_password

# Quick query
docker-compose exec mysql mysql -u app_user -papp_password wcg_test -e "SELECT COUNT(*) FROM prefix_user;"
```

### Backup & Restore

```bash
# Backup database
docker-compose exec mysql mysqldump -u app_user -papp_password wcg_test > backup.sql

# Restore database
docker-compose exec -T mysql mysql -u app_user -papp_password wcg_test < backup.sql
```

## Logs and Debugging

### View Logs

```bash
# Application logs
tail -f src/logs/site/error.*.log

# Cron task logs
tail -f src/logs/cron/*.log

# Image optimizer logs
tail -f logs/image-optimizer/image-optimization.log

# PHP error logs
docker-compose logs php | grep -i error
```

### Debug Mode

```bash
# Enable debug mode
docker-compose exec php sed -i 's/APP_TEST=false/APP_TEST=true/' /home/kerby/writercenter.ru/www/.env

# Check current mode
docker-compose exec php grep APP_TEST /home/kerby/writercenter.ru/www/.env
```

## Testing

### PHPUnit Tests

```bash
# Run all tests
docker-compose exec php bash -c "cd /home/kerby/writercenter.ru/www && vendor/bin/phpunit"

# Run specific test
docker-compose exec php bash -c "cd /home/kerby/writercenter.ru/www && vendor/bin/phpunit tests/Unit/TestExporter.php"
```

### Code Quality

```bash
# PHP syntax check
docker-compose exec php find www -name "*.php" -exec php -l {} \;

# Check specific file
docker-compose exec php php -l www/path/to/file.php
```

## Common Issues

### Permission Problems

```bash
# Fix upload permissions
docker-compose exec php chown -R www-data:www-data www/uploads

# Fix log permissions
docker-compose exec php chown -R www-data:www-data www/logs
```

### Clear Cache

```bash
# Clear template cache
docker-compose exec php rm -rf www/templates/compiled/*

# Clear general cache
docker-compose exec php rm -rf www/tmp/cache/*
```

### Service Won't Start

```bash
# Check for port conflicts
lsof -i :8888  # nginx
lsof -i :3306  # mysql

# View detailed error
docker-compose logs [service-name] --tail=50

# Rebuild service
docker-compose build --no-cache [service-name]
```

## Environment Management

### Switch Environments

```bash
# Development
cp docker-compose.override.yml.example docker-compose.override.yml

# Production
docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

### Update Services

```bash
# Pull latest images
docker-compose pull

# Rebuild custom images
docker-compose build

# Update and restart
docker-compose up -d --build
```

## Useful Aliases

Add to your shell profile for quick access:

```bash
# Docker compose shortcuts
alias dc='docker-compose'
alias dcup='docker-compose up -d'
alias dcdown='docker-compose down'
alias dcps='docker-compose ps'
alias dclogs='docker-compose logs -f'

# Мастерская писателей specific
alias wc-php='docker-compose exec php'
alias wc-mysql='docker-compose exec mysql mysql -u app_user -papp_password wcg_test'
alias wc-optimize='docker-compose exec -u optimizer image-optimizer env IMAGE_OPTIMIZATION_AGE_DAYS=7 /scripts/optimize.sh'
alias wc-logs='tail -f src/logs/site/error.*.log'
```