# Maintenance Operations

This guide covers routine maintenance tasks for the Docker-based cron services.

## Daily Operations

### Health Monitoring

**Morning Check (Recommended daily)**:
```bash
#!/bin/bash
# Daily health check script

echo "=== Мастерская писателей Daily Health Check ==="
echo "Date: $(date)"
echo

# Check all services are running
docker-compose ps

# Check for any restart loops
echo -e "\n=== Container Restarts ==="
docker-compose ps --format json | jq -r '.[] | "\(.Service): \(.State) (Restarts: \(.Health))"'

# Check disk space
echo -e "\n=== Disk Usage ==="
df -h | grep -E "(Filesystem|/var/lib/docker|backups|logs)"

# Recent errors
echo -e "\n=== Recent Errors (last 24h) ==="
find ./logs -name "*.log" -mtime -1 -exec grep -l ERROR {} \; 2>/dev/null
```

### Log Review

**Check for critical errors**:
```bash
# PHP Cron errors
grep -i "error\|fatal\|exception" logs/*.log | tail -20

# Image optimizer issues
grep -i "failed\|error" logs/image-optimizer/*.log | tail -10


# Backup failures
grep -i "failed\|error" logs/backups/*.log | tail -10
```

## Weekly Operations

### Performance Review

```bash
#!/bin/bash
# Weekly performance check

echo "=== Weekly Performance Report ==="
echo "Week ending: $(date)"
echo

# Container resource usage
echo "=== Resource Usage ==="
docker stats --no-stream --format "table {{.Container}}\t{{.CPUPerc}}\t{{.MemUsage}}"

# Job execution counts
echo -e "\n=== Job Execution Stats ==="
echo "Notification jobs: $(grep -c "Starting notification" logs/notify_l.log)"
echo "Rating updates: $(grep -c "Updating ratings" logs/update_act_rating.log)"
echo "Images optimized: $(grep -c "optimized" logs/image-optimizer/*.log)"

# Backup sizes
echo -e "\n=== Backup Status ==="
ls -lh backups/mysql/*.gz | tail -5
echo "Total MySQL backup size: $(du -sh backups/mysql | cut -f1)"
echo "Total file backup size: $(du -sh backups/files | cut -f1)"
```

### Service Updates

**Update containers (if needed)**:
```bash
# Pull latest base images
docker-compose pull

# Rebuild services with updates
docker-compose build --no-cache

# Restart services one by one
for service in php-cron image-optimizer mysql-backup file-backup; do
    echo "Restarting $service..."
    docker-compose restart $service
    sleep 30
    docker-compose ps $service
done
```

## Monthly Operations

### Full System Audit

```bash
#!/bin/bash
# Monthly system audit

echo "=== Monthly System Audit ==="
echo "Date: $(date)"
echo

# Check all cron schedules
echo "=== Cron Schedules ==="
for service in php-cron image-optimizer; do
    echo -e "\n--- $service ---"
    docker-compose exec $service crontab -l 2>/dev/null || echo "No crontab"
done

# Verify backup integrity
echo -e "\n=== Backup Integrity ==="
# Test MySQL backup
latest_mysql_backup=$(ls -t backups/mysql/*.gz | head -1)
echo "Testing: $latest_mysql_backup"
zcat "$latest_mysql_backup" | head -n 50 | grep -q "MySQL dump" && echo "✓ MySQL backup valid" || echo "✗ MySQL backup corrupted"

# Check log sizes
echo -e "\n=== Log Sizes ==="
find ./logs -name "*.log" -size +100M -exec ls -lh {} \;

# Security check
echo -e "\n=== Security Audit ==="
# Check for exposed ports
docker-compose ps --format json | jq -r '.[] | select(.Ports != null) | "\(.Service): \(.Ports)"'
```

### Cleanup Tasks

```bash
#!/bin/bash
# Monthly cleanup

echo "Starting monthly cleanup..."

# Rotate old logs
find ./logs -name "*.log" -mtime +30 -exec gzip {} \;
find ./logs -name "*.log.gz" -mtime +90 -delete

# Clean Docker system
docker system prune -f
docker image prune -f

# Clean old test databases (if any)
docker-compose exec mysql mysql -u root -p$MYSQL_ROOT_PASSWORD -e "SHOW DATABASES LIKE 'test_%';" | \
    grep test_ | \
    xargs -I {} docker-compose exec mysql mysql -u root -p$MYSQL_ROOT_PASSWORD -e "DROP DATABASE {};"

echo "Cleanup completed"
```

## Routine Maintenance Tasks

### Updating Cron Schedules

**For PHP Cron**:
1. Edit the crontab file:
   ```bash
   vim docker/php-cron/crontab
   ```

2. Rebuild and restart:
   ```bash
   docker-compose build php-cron
   docker-compose up -d php-cron
   ```

3. Verify new schedule:
   ```bash
   docker-compose exec php-cron crontab -l
   ```

### Managing Disk Space

**When disk space is low**:

1. **Clean old backups**:
   ```bash
   # Keep only last 7 days of MySQL backups
   find backups/mysql -name "*.gz" -mtime +7 -delete
   
   # Keep only last 14 days of file backups
   find backups/files -name "*.tar.gz" -mtime +14 -delete
   ```

2. **Compress old logs**:
   ```bash
   # Compress logs older than 7 days
   find logs -name "*.log" -mtime +7 -exec gzip {} \;
   ```

3. **Clean Docker resources**:
   ```bash
   # Remove unused images
   docker image prune -a -f
   
   # Clean build cache
   docker builder prune -f
   
   # Remove stopped containers
   docker container prune -f
   ```

### Database Maintenance

**Optimize tables (monthly)**:
```bash
# Run during low-traffic period
docker-compose exec mysql mysqlcheck -u root -p$MYSQL_ROOT_PASSWORD --optimize wcg_test
```

**Check table integrity**:
```bash
docker-compose exec mysql mysqlcheck -u root -p$MYSQL_ROOT_PASSWORD --check wcg_test
```

### Manual Job Execution

**Running specific jobs manually**:

```bash
# PHP Cron jobs
docker-compose exec php-cron php -d memory_limit=256M include/cron/notify.php
docker-compose exec php-cron php -d memory_limit=256M include/cron/update_act_rating.php

# Image optimization
docker-compose exec image-optimizer /scripts/optimize.sh


# Manual backup
docker-compose exec mysql-backup /backup.sh
docker-compose exec file-backup /scripts/backup-files.sh
```

### Testing Procedures

**Test restore procedures (quarterly)**:

1. **MySQL Restore Test**:
   ```bash
   # Create test database
   docker-compose exec mysql mysql -u root -p$MYSQL_ROOT_PASSWORD -e "CREATE DATABASE restore_test;"
   
   # Restore latest backup
   latest_backup=$(ls -t backups/mysql/*.gz | head -1)
   zcat "$latest_backup" | docker-compose exec -T mysql mysql -u root -p$MYSQL_ROOT_PASSWORD restore_test
   
   # Verify
   docker-compose exec mysql mysql -u root -p$MYSQL_ROOT_PASSWORD -e "USE restore_test; SHOW TABLES;"
   
   # Cleanup
   docker-compose exec mysql mysql -u root -p$MYSQL_ROOT_PASSWORD -e "DROP DATABASE restore_test;"
   ```

2. **File Restore Test**:
   ```bash
   # Create test directory
   mkdir -p /tmp/restore_test
   
   # Extract latest backup
   latest_backup=$(ls -t backups/files/*_full.tar.gz | head -1)
   tar -xzf "$latest_backup" -C /tmp/restore_test
   
   # Verify
   ls -la /tmp/restore_test | head -10
   
   # Cleanup
   rm -rf /tmp/restore_test
   ```

## Service-Specific Maintenance

### PHP Cron Service

**Update PHP packages**:
```bash
# If you need to add PHP extensions
docker-compose exec php-cron docker-php-ext-install [extension-name]
```

**Clear application cache**:
```bash
docker-compose exec php-cron php include/cron/clearcache.php
```

### Image Optimizer

**Adjust optimization levels**:
1. Edit `docker/image-optimizer/optimize.sh`
2. Modify quality settings:
   - JPEG: `--max=XX` (70-95)
   - PNG: `-oX` (0-7)
3. Rebuild service

**Process specific directory**:
```bash
docker-compose exec image-optimizer find /data/uploads/special -name "*.jpg" -exec jpegoptim --max=90 {} \;
```



### Backup Services

**Change backup schedule**:
1. For MySQL backup:
   ```yaml
   environment:
     - CRON_TIME=0 2 * * *  # Change to 2 AM
   ```

2. For file backup, edit crontab in docker-entrypoint.sh

**Manual backup with custom name**:
```bash
# MySQL
docker-compose exec mysql-backup sh -c 'mysqldump -h $MYSQL_HOST -u $MYSQL_USER -p$MYSQL_PASS --all-databases | gzip > /backup/manual_$(date +%Y%m%d_%H%M%S).sql.gz'

# Files
docker-compose exec file-backup tar -czf /backup/manual_$(date +%Y%m%d_%H%M%S).tar.gz -C /data .
```

## Emergency Maintenance

### Service Won't Stop

```bash
# Force stop
docker-compose kill [service-name]

# If still running
docker ps -a | grep [service-name]
docker rm -f [container-id]
```

### Corrupted Container

```bash
# Remove and recreate
docker-compose rm -f [service-name]
docker-compose up -d [service-name]
```

### Full System Restart

```bash
# Graceful restart
docker-compose down
docker-compose up -d

# With cleanup
docker-compose down -v  # Warning: removes volumes
docker-compose up -d
```

## Maintenance Schedule Template

| Task | Frequency | Time | Responsible |
|------|-----------|------|-------------|
| Health check | Daily | 9:00 AM | Ops Team |
| Log review | Daily | 9:30 AM | Ops Team |
| Performance review | Weekly | Monday 10:00 AM | Ops Team |
| Service updates | Weekly | Tuesday 2:00 AM | Automated |
| Full audit | Monthly | 1st Monday | Team Lead |
| Cleanup tasks | Monthly | 1st Sunday 3:00 AM | Automated |
| Restore test | Quarterly | First weekend | Ops Team |
| Security audit | Quarterly | With restore test | Security Team |

## Automation Scripts

Create a `maintenance/` directory with these scripts:
- `daily-check.sh` - Daily health monitoring
- `weekly-performance.sh` - Weekly stats
- `monthly-audit.sh` - Full system audit
- `cleanup.sh` - Automated cleanup
- `emergency-recovery.sh` - Quick recovery procedures

Schedule with system cron:
```cron
0 9 * * * /path/to/maintenance/daily-check.sh
0 10 * * 1 /path/to/maintenance/weekly-performance.sh
0 10 1 * * /path/to/maintenance/monthly-audit.sh
```