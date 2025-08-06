# PHP Cron Service

This service handles all PHP-based cron jobs for Мастерская писателей.

## Features

- Extends the main PHP service image (dynamic reference using `additional_contexts`)
- Runs Alpine's dcron daemon
- Executes all cron jobs as `www-data` user
- Health monitoring via cron activity checks
- **Dynamic crontab loading** - edit the crontab file without rebuilding the image

## Updating Cron Jobs

The crontab file is mounted as a volume, allowing you to modify it without rebuilding the Docker image:

1. Edit the crontab file:
   ```bash
   vim docker/php-cron/crontab
   ```

2. Restart the container to apply changes:
   ```bash
   docker-compose restart php-cron
   ```

3. Verify changes were applied:
   ```bash
   docker-compose exec php-cron cat /etc/crontabs/www-data
   ```

## Crontab Format

- No user field needed (Alpine determines user by filename)
- All paths should be absolute
- Jobs run as `www-data` user
- Logs go to `/home/kerby/writercenter.ru/logs/`

Example:
```cron
# Email notifications - every 2 minutes
*/2 * * * * cd /home/kerby/writercenter.ru/www && php -d memory_limit=256M include/cron/notify.php >> /home/kerby/writercenter.ru/logs/notify_l.log 2>&1
```

## Monitoring

Check service status:
```bash
docker-compose ps php-cron
docker-compose logs -f php-cron
```

Check if cron jobs are running:
```bash
# Look for recent modifications to log files
ls -la src/logs/*.log | grep "$(date '+%b %e')"
```

## Troubleshooting

If cron jobs aren't running:
1. Check the container logs for errors
2. Verify crontab syntax
3. Ensure log directories exist with correct permissions
4. Check health status: `docker-compose ps`