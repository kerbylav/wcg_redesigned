# Phase 1: PHP Cron Service

This service handles all PHP-based cron jobs from the Мастерская писателей application. It extends the existing PHP service image to ensure consistency with the main application.

## Directory Structure
```
docker/
└── php-cron/
    ├── Dockerfile
    ├── crontab
    ├── docker-entrypoint.sh
    └── healthcheck.sh
```

## Dockerfile

The php-cron service extends your existing PHP service to add cron capabilities:

```dockerfile
# Use build argument to allow flexibility
ARG BASE_IMAGE=writercenter_php:latest
FROM ${BASE_IMAGE}

# Switch to root to install cron
USER root

# Install cron daemon
RUN apk add --no-cache dcron

# Create directories for cron
RUN mkdir -p /var/log/cron /var/run

# Copy cron configuration
COPY crontab /etc/crontabs/www-data
RUN chmod 0644 /etc/crontabs/www-data && \
    chown www-data:www-data /etc/crontabs/www-data

# Copy entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Copy health check script
COPY healthcheck.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/healthcheck.sh

# Ensure proper permissions for www-data
RUN chown -R www-data:www-data /var/log/cron

# Health check
HEALTHCHECK --interval=5m --timeout=3s \
  CMD /usr/local/bin/healthcheck.sh || exit 1

# Switch back to www-data user
USER www-data

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
```

## Crontab Configuration
```cron
# Мастерская писателей PHP Cron Jobs
# Note: All paths are relative to /home/kerby/writercenter.ru/www

# Email notifications - every 2 minutes
*/2 * * * * php -d memory_limit=256M include/cron/notify.php >> /home/kerby/writercenter.ru/logs/notify_l.log 2>&1

# Hosting notifications - 12th and 16th of each month at 7:00 AM
00 7 12 * * php -d memory_limit=256M include/cron/hostingMailNotify.php >> /home/kerby/writercenter.ru/logs/hosting.log 2>&1
00 7 16 * * php -d memory_limit=256M include/cron/hostingMailNotify.php >> /home/kerby/writercenter.ru/logs/hosting.log 2>&1

# Club new month processing - 1st of each month at midnight
0 0 1 * * php -d memory_limit=256M include/cron/clubNewMonth.php >> /home/kerby/writercenter.ru/logs/clubNewMonthCron.log 2>&1

# Daily tasks
12 1 * * * php -d memory_limit=256M include/cron/dailyClubMember.php >> /home/kerby/writercenter.ru/logs/dailyClubMember.log 2>&1
02 4 * * * php -d memory_limit=256M include/cron/delete_readme_needbeta.php >> /home/kerby/writercenter.ru/logs/delete_stuff.log 2>&1
12 4 * * * php -d memory_limit=256M include/cron/delete_comments.php >> /home/kerby/writercenter.ru/logs/delete_comments.log 2>&1

# Hourly tasks
55 * * * * php -d memory_limit=256M include/cron/update_act_rating.php >> /home/kerby/writercenter.ru/logs/update_act_rating.log 2>&1
31 * * * * php -d memory_limit=256M include/cron/calcWritingStatisticsHourly.php >> /home/kerby/writercenter.ru/logs/cwh.log 2>&1

# Daily statistics calculation at 2:01 AM
01 2 * * * php -d memory_limit=256M include/cron/calcWritingStatisticsHourly.php daily >> /home/kerby/writercenter.ru/logs/cwhd.log 2>&1
```

## docker-entrypoint.sh
```bash
#!/bin/bash
set -e

# Ensure log directory exists with correct permissions
mkdir -p /home/kerby/writercenter.ru/logs
touch /home/kerby/writercenter.ru/logs/cron.log

# Start cron daemon in foreground
echo "Starting cron daemon..."
exec crond -f -d 8
```

## healthcheck.sh
```bash
#!/bin/bash
# Check if cron daemon is running
pgrep crond > /dev/null || exit 1

# Check if log file was updated recently (within last 10 minutes)
if [ -f /home/kerby/writercenter.ru/logs/notify_l.log ]; then
    if [ $(find /home/kerby/writercenter.ru/logs/notify_l.log -mmin -10 | wc -l) -eq 0 ]; then
        echo "Cron jobs may not be running - log file not updated recently"
        exit 1
    fi
fi

exit 0
```

## Docker Compose Configuration

```yaml
  php-cron:
    build:
      context: ./docker/php-cron
      args:
        BASE_IMAGE: writercenter_php:latest
    # Use exactly the same configuration as the main PHP service
    user: "1000:1000"
    volumes:
      - ./src:/home/kerby/writercenter.ru
      - ./php/custom.ini:/usr/local/etc/php/conf.d/custom.ini
      - ./php/www.conf:/usr/local/etc/php-fpm.d/www.conf
    depends_on:
      php:  # Ensure PHP image is built first
        condition: service_started
      mysql:
        condition: service_healthy
      redis:
        condition: service_healthy
      mailhog:
        condition: service_healthy
    environment:
      # Copy all environment variables from php service
      - MYSQL_HOST=mysql
      - MYSQL_DATABASE=${MYSQL_DATABASE}
      - MYSQL_USER=${MYSQL_USER}
      - MYSQL_PASSWORD=${MYSQL_PASSWORD}
      - REDIS_HOST=redis
      - APP_URL=${APP_URL}
      - APP_TEST=${APP_TEST}
      - WCG_MAIL_SERVER=${WCG_MAIL_SERVER}
      - WCG_MAIL_PORT=${WCG_MAIL_PORT}
    networks:
      - default
      - writercenterru_mail_network
    restart: unless-stopped
```

**Important**: The php-cron service must use exactly the same volumes, environment variables, and networks as your main PHP service to ensure consistency.

## Implementation Notes

### Why Extend the Existing PHP Image?

1. **Consistency**: Ensures all PHP extensions, configurations, and dependencies match exactly
2. **Maintenance**: Updates to the PHP service automatically benefit the cron service
3. **Efficiency**: Reuses Docker layers, reducing build time and disk space
4. **Compatibility**: Guarantees the cron jobs run in the same environment as the web application

### Key Differences from Main PHP Service

- Runs `crond` instead of `php-fpm`
- Uses crontab for scheduling instead of responding to web requests
- No need for FPM-specific health checks
- Logs go to files instead of stdout/stderr

### Building the Services

```bash
# Build the main PHP service first
docker-compose build php

# Then build the cron service (which depends on php)
docker-compose build php-cron

# Or build both
docker-compose build
```

### User Permissions

- Service runs as user `1000:1000` (matching your main PHP service)
- Cron runs as `www-data` user inside the container
- Log files will be created with these permissions

## Testing

To test individual cron jobs:
```bash
# Execute a specific job manually
docker-compose exec php-cron php -d memory_limit=256M include/cron/notify.php

# View cron logs
docker-compose logs -f php-cron

# Check specific job logs
tail -f ./logs/notify_l.log
```