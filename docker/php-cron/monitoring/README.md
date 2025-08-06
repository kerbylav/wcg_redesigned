# Logrotate Monitoring Scripts

This directory contains monitoring scripts for the Мастерская писателей logrotate implementation.

## Scripts

### monitor-logrotate.sh
Provides a comprehensive report on logrotate status including:
- Verification that logrotate is installed
- Status file check
- Recent rotation activities
- Configuration validation
- List of recently rotated files

Usage:
```bash
docker-compose exec php-cron /usr/local/bin/monitor-logrotate.sh
```

### collect-log-metrics.sh
Collects metrics about log files for monitoring:
- Directory statistics
- File counts and sizes
- Largest files identification
- Disk usage information

Usage:
```bash
# Human-readable output
docker-compose exec php-cron /usr/local/bin/collect-log-metrics.sh

# JSON output for monitoring systems
docker-compose exec php-cron /usr/local/bin/collect-log-metrics.sh json
```

### check-permissions.sh
Verifies correct permissions on log files and directories:
- Ownership checks (should be 1000:1000)
- Permission mode validation
- Logrotate state file verification
- Configuration readability

Usage:
```bash
docker-compose exec php-cron /usr/local/bin/check-permissions.sh
```

## Integration

These scripts will be copied to the php-cron container and can be run:
- Manually for troubleshooting
- Via cron for regular monitoring
- Through monitoring systems that can parse JSON output

## Adding to Cron

To run these regularly, add to user crontab:
```
# Daily logrotate monitoring report
0 4 * * * /usr/local/bin/monitor-logrotate.sh >> /home/kerby/writercenter.ru/logs/logrotate-monitor.log 2>&1

# Hourly metrics collection
0 * * * * /usr/local/bin/collect-log-metrics.sh json >> /home/kerby/writercenter.ru/logs/log-metrics.json 2>&1
```