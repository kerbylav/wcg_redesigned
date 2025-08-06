# Log Rotation Service

The Log Rotation service is a Docker-based solution that automatically manages log files across the Мастерская писателей application, preventing unbounded disk usage while preserving important historical data. This service runs within the php-cron container, executing daily rotations with configurable retention policies.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Architecture](#architecture)
- [Configuration](#configuration)
- [Log Categories](#log-categories)
- [Usage](#usage)
- [Monitoring](#monitoring)
- [Troubleshooting](#troubleshooting)
- [Best Practices](#best-practices)
- [Technical Details](#technical-details)

## Overview

The Log Rotation service processes three distinct categories of logs using industry-standard logrotate:
- **Application logs** in `/src/www/logs/` (14-day retention)
- **Service logs** in `/src/logs/` (7-day retention)  
- **Docker service logs** in `/logs/` (varied retention)

The service runs daily at 3:17 AM UTC, implementing size-based triggers, compression, and automatic cleanup to maintain optimal disk usage.

## Features

- 🔄 **Automatic Rotation**: Daily scheduled runs via cron
- 📊 **Smart Retention**: Different policies for different log types
- 🗜️ **Compression**: Automatic gzip compression of rotated logs
- 🚫 **Non-disruptive**: Uses copytruncate to avoid service restarts
- 📏 **Size Limits**: Rotation triggers on file size thresholds
- 🔍 **Monitoring Tools**: Built-in scripts for health and metrics
- 📝 **Rotation Logging**: Tracks all rotation activities
- 🔐 **Permission Preservation**: Maintains correct file ownership
- ⚡ **Performance Optimized**: Delayed compression for active logs

## Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    php-cron Container                       │
│  ┌─────────────────┐  ┌─────────────────┐                 │
│  │   Cron Daemon   │  │ Health Monitor  │                 │
│  │   (crond)       │  │                 │                 │
│  └────────┬────────┘  └────────┬────────┘                 │
│           │                     │                          │
│           ▼                     ▼                          │
│  ┌─────────────────────────────────────┐                  │
│  │      Logrotate Service              │                  │
│  │  ┌───────────┐  ┌──────────────┐  │                  │
│  │  │ State File│  │ Config Files │  │                  │
│  │  │ Manager   │  │ (4 configs)  │  │                  │
│  │  └───────────┘  └──────────────┘  │                  │
│  │                                     │                  │
│  │  ┌──────────────────────────────┐  │                  │
│  │  │   Rotation Pipeline          │  │                  │
│  │  │  ┌──────┐ ┌──────┐ ┌──────┐│  │                  │
│  │  │  │ App  │ │ Svc  │ │Docker││  │                  │
│  │  │  │ Logs │ │ Logs │ │ Logs ││  │                  │
│  │  │  └──────┘ └──────┘ └──────┘│  │                  │
│  │  └──────────────────────────────┘  │                  │
│  └─────────────────────────────────────┘                  │
└─────────────────────────────────────────────────────────────┘
                    │         │         │
                    ▼         ▼         ▼
          ┌───────────┐ ┌───────────┐ ┌───────────┐
          │/src/www/  │ │/src/logs/ │ │  /logs/   │
          │  logs/    │ │           │ │           │
          └───────────┘ └───────────┘ └───────────┘
```

## Configuration

### Rotation Policies

| Log Category | Location | Rotation | Retention | Size Limit | Compression |
|-------------|----------|----------|-----------|------------|-------------|
| Application logs | `/src/www/logs/*.log` | Daily | 14 days | 100MB | Yes (delayed) |
| Service logs | `/src/logs/*.log` | Daily | 7 days | 50MB | Yes (delayed) |
| PHP-FPM logs | `/src/logs/php-fpm-*.log` | Daily | 7 days | 20MB | Yes (delayed) |
| Image optimizer | `/logs/image-optimizer/*.log` | Weekly | 4 weeks | 50MB | Yes (delayed) |

### Configuration Files

The service uses modular configuration files located in `/etc/logrotate.d/`:

1. **writercenter** - Main configuration with global defaults
2. **writercenter-app** - Application log settings
3. **writercenter-services** - System service log settings
4. **writercenter-docker** - Docker service log settings

### Key Configuration Options

```
# Global settings applied to all logs
compress          # Enable compression
delaycompress     # Compress on next rotation cycle
missingok         # Don't error if log missing
notifempty        # Skip empty logs
copytruncate      # Copy and truncate instead of moving
dateext           # Add date to rotated filenames
dateformat -%Y%m%d # Format: filename.log-20250124
```

## Log Categories

### Application Logs (`/src/www/logs/`)

Primary application logs with extended retention:
- `cron.log` - Cron job execution logs
- `log.log` - General application log
- `sql_error.log` - Database error tracking
- Cron job execution logs
- Various calculation and statistics logs

### Service Logs (`/src/logs/`)

System service logs with standard retention:
- `php-fpm-error.log` - PHP-FPM error log
- `php-fpm-slow.log` - Slow query log
- `logrotate.log` - Rotation activity log
- Background service logs

### Docker Service Logs (`/logs/`)

Container-specific logs with varied retention:
- `image-optimizer/*.log` - Image optimization logs

## Usage

### Viewing Current Configuration

```bash
# Check loaded configuration
docker-compose exec php-cron cat /etc/logrotate.d/writercenter-app

# Test configuration (dry run)
docker-compose exec php-cron /usr/sbin/logrotate -d /etc/logrotate.d/writercenter-app

# View rotation state
docker-compose exec php-cron cat /var/lib/logrotate/logrotate.status
```

### Manual Rotation

```bash
# Force rotation of application logs
docker-compose exec php-cron /usr/sbin/logrotate -f /etc/logrotate.d/writercenter-app

# Force rotation of all logs
docker-compose exec php-cron /usr/sbin/logrotate -f /etc/logrotate.d/writercenter

# Verbose rotation for debugging
docker-compose exec php-cron /usr/sbin/logrotate -vf /etc/logrotate.d/writercenter-app
```

### Checking Rotation Results

```bash
# List rotated logs
docker-compose exec php-cron find /home/kerby/writercenter.ru -name "*.log-*" -type f

# Check compressed logs
docker-compose exec php-cron find /home/kerby/writercenter.ru -name "*.gz" -type f

# View rotation log
docker-compose exec php-cron tail -f /home/kerby/writercenter.ru/logs/logrotate.log
```

## Monitoring

### Health Monitoring

The service includes comprehensive monitoring scripts:

```bash
# Run monitoring report
docker-compose exec php-cron /usr/local/bin/monitor-logrotate.sh

# Collect log metrics
docker-compose exec php-cron /usr/local/bin/collect-log-metrics.sh

# Check permissions
docker-compose exec php-cron /usr/local/bin/check-permissions.sh

# Get JSON metrics for automation
docker-compose exec php-cron /usr/local/bin/collect-log-metrics.sh json
```

### Monitoring Outputs

#### Status Report
Shows:
- Logrotate installation status
- Recent rotation times
- Configuration validation
- List of recently rotated files

#### Metrics Collection
Provides:
- Directory statistics
- File counts and sizes
- Largest file identification
- Disk usage information

#### Permission Check
Verifies:
- File ownership (1000:1000 / www-data)
- Directory permissions
- Configuration readability

### Automated Monitoring

Add to user crontab for regular monitoring:

```bash
# Daily rotation report
0 4 * * * /usr/local/bin/monitor-logrotate.sh >> /home/kerby/writercenter.ru/logs/logrotate-monitor.log 2>&1

# Hourly metrics collection
0 * * * * /usr/local/bin/collect-log-metrics.sh json >> /home/kerby/writercenter.ru/logs/log-metrics.json 2>&1
```

## Troubleshooting

### Rotation Not Working

1. **Check if logrotate is running:**
   ```bash
   docker-compose exec php-cron ps aux | grep logrotate
   ```

2. **Verify cron schedule:**
   ```bash
   docker-compose exec php-cron crontab -l
   ```

3. **Test configuration:**
   ```bash
   docker-compose exec php-cron /usr/sbin/logrotate -d /etc/logrotate.d/writercenter 2>&1 | grep error
   ```

### Permission Issues

1. **Alpine Linux user issue:**
   - Use `www-data` instead of numeric UID (1000)
   - Already fixed in current configuration

2. **Check file ownership:**
   ```bash
   docker-compose exec php-cron ls -la /home/kerby/writercenter.ru/www/logs/
   ```

3. **Fix permissions if needed:**
   ```bash
   docker-compose exec php-cron chown -R www-data:www-data /home/kerby/writercenter.ru/logs/
   ```

### Disk Space Issues

1. **Check current usage:**
   ```bash
   docker-compose exec php-cron df -h /home/kerby/writercenter.ru
   ```

2. **Find large logs:**
   ```bash
   docker-compose exec php-cron find /home/kerby/writercenter.ru -name "*.log" -size +100M
   ```

3. **Emergency cleanup:**
   ```bash
   # Remove logs older than 30 days
   docker-compose exec php-cron find /home/kerby/writercenter.ru -name "*.log-*" -mtime +30 -delete
   ```

### Configuration Errors

1. **Duplicate log entries:**
   - Check for overlapping patterns in different config files
   - Use specific patterns or separate configs

2. **Rotation failures:**
   - Check logrotate.status for error states
   - Verify target directories exist
   - Ensure sufficient disk space

## Best Practices

### 1. **Regular Monitoring**
- Review rotation logs weekly
- Monitor disk usage trends
- Check for failed rotations

### 2. **Retention Policy**
- Balance history needs with disk space
- Consider compliance requirements
- Adjust based on log growth patterns

### 3. **Performance Optimization**
- Use copytruncate for active services
- Enable compression for older logs
- Set appropriate size thresholds

### 4. **Testing Changes**
- Always test with dry-run (-d) first
- Verify permissions after changes
- Monitor first rotation after modifications

### 5. **Backup Considerations**
- Coordinate with backup schedules
- Consider backing up before bulk deletions
- Maintain off-site log archives if required

## Technical Details

### Logrotate Options Explained

#### copytruncate
- Copies log content to new file, then truncates original
- Avoids need to restart services
- Small risk of log loss during copy window
- Ideal for continuously written logs

#### delaycompress
- Delays compression until next rotation
- Allows services to finish writing to rotated logs
- Reduces risk of corrupted compressed files

#### dateext with dateformat
- Adds date suffix to rotated files
- Format: `logfile.log-20250124`
- Ensures predictable naming
- Simplifies cleanup scripts

### State Management

Logrotate maintains state in `/var/lib/logrotate/logrotate.status`:
- Tracks last rotation time per file
- Prevents duplicate rotations
- Persists across container restarts

### Resource Usage

- **CPU**: Minimal, runs with nice priority
- **Memory**: Low, processes files sequentially
- **I/O**: Moderate during rotation/compression
- **Disk**: Temporary spike during copytruncate

## Production Deployment

### Resource Recommendations

Since logrotate runs in the php-cron container, ensure adequate resources:

```yaml
php-cron:
  cpus: 0.25             # Quarter CPU core
  mem_limit: 256m        # 256MB RAM limit
  mem_reservation: 128m  # 128MB reserved
```

### Monitoring Integration

For production environments, integrate with monitoring systems:

```bash
# Prometheus metrics endpoint
curl http://localhost:9090/metrics | grep logrotate

# Send alerts on rotation failures
if ! docker-compose exec php-cron /usr/sbin/logrotate /etc/logrotate.d/writercenter; then
  send_alert "Log rotation failed"
fi
```

### Disaster Recovery

In case of rotation system failure:

1. **Immediate:** Free disk space manually
2. **Short-term:** Increase rotation frequency
3. **Long-term:** Review retention policies

## Related Documentation

- [Docker Services Overview](../docker-services.md)
- [PHP-Cron Service](./php-cron.md)
- [Monitoring Guide](../operations/monitoring.md)
- [Backup Procedures](../operations/backup.md)