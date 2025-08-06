# Troubleshooting Guide

This guide covers common issues and their solutions for the Docker-based cron services.

## General Docker Issues

### Container Won't Start

**Symptoms**: Container exits immediately or shows as "Restarting"

**Diagnosis**:
```bash
# Check container logs
docker-compose logs --tail=50 [service-name]

# Check container exit code
docker-compose ps -a

# Inspect container
docker inspect [container-name]
```

**Common Solutions**:
1. **Permission Issues**:
   ```bash
   # Fix volume permissions
   sudo chown -R 1000:1000 ./logs ./src
   ```

2. **Port Conflicts**:
   ```bash
   # Check port usage
   netstat -tulpn | grep [port-number]
   ```

3. **Missing Dependencies**:
   ```bash
   # Rebuild image
   docker-compose build --no-cache [service-name]
   ```

### Container Can't Connect to Other Services

**Symptoms**: "Connection refused" or "Unknown host" errors

**Solutions**:
1. Verify services are on same network:
   ```bash
   docker network ls
   docker inspect [container-name] | grep NetworkMode
   ```

2. Test connectivity:
   ```bash
   docker-compose exec [service] ping [target-service]
   docker-compose exec [service] telnet [target-service] [port]
   ```

3. Check environment variables:
   ```bash
   docker-compose exec [service] env | grep -E '(HOST|PORT)'
   ```

## PHP Cron Service Issues

### Cron Jobs Not Running

**Symptoms**: No new entries in log files, jobs not executing

**Diagnosis**:
```bash
# Check if cron daemon is running
docker-compose exec php-cron ps aux | grep crond

# Check crontab is loaded
docker-compose exec php-cron crontab -l

# Check for syntax errors
docker-compose exec php-cron sh -c "crontab -l | crontab -"
```

**Solutions**:
1. **Cron daemon not running**:
   ```bash
   # Restart service
   docker-compose restart php-cron
   ```

2. **Invalid crontab syntax**:
   - Verify cron expression format
   - Ensure paths are absolute
   - Check for special characters

3. **PHP errors**:
   ```bash
   # Run job manually to see errors
   docker-compose exec php-cron php -d memory_limit=256M include/cron/notify.php
   ```

### Memory Limit Errors

**Symptoms**: "Allowed memory size exhausted" errors

**Solutions**:
1. Increase memory limit in crontab:
   ```cron
   * * * * * php -d memory_limit=512M script.php
   ```

2. Optimize the script to use less memory

3. Add swap to host if needed

### Database Connection Errors

**Symptoms**: "SQLSTATE[HY000] [2002] Connection refused"

**Solutions**:
1. Check database service is running:
   ```bash
   docker-compose ps mysql
   ```

2. Verify connection parameters:
   ```bash
   docker-compose exec php-cron php -r "var_dump(getenv('DB_HOST'), getenv('DB_NAME'));"
   ```

3. Test direct connection:
   ```bash
   docker-compose exec php-cron mysql -h mysql -u app_user -p
   ```

## Image Optimizer Issues

### Optimization Not Working

**Symptoms**: Images not being optimized, no output in logs

**Diagnosis**:
```bash
# Check if script is executable
docker-compose exec image-optimizer ls -la /scripts/

# Run manually
docker-compose exec image-optimizer /scripts/optimize.sh

# Check for lock file
docker-compose exec image-optimizer ls -la /var/run/
```

**Solutions**:
1. **Lock file stuck**:
   ```bash
   docker-compose exec image-optimizer rm -f /var/run/image-optimizer.lock
   ```

2. **No images to process**:
   ```bash
   # Check for recent images
   docker-compose exec image-optimizer find /data/uploads -mtime -7 -name "*.jpg" | head
   ```

3. **Permission issues**:
   ```bash
   # Fix permissions
   docker-compose exec image-optimizer chown -R root:root /data/uploads
   ```

### High CPU/Memory Usage

**Symptoms**: Container using excessive resources

**Solutions**:
1. Limit parallel processing in optimize.sh:
   ```bash
   # Change from -P 4 to -P 2
   xargs -0 -P 2 -I {} ...
   ```

2. Add resource limits to docker-compose:
   ```yaml
   deploy:
     resources:
       limits:
         cpus: '0.25'
         memory: 256M
   ```


## Backup Service Issues

### MySQL Backup Fails

**Symptoms**: No backup files created, errors in logs

**Solutions**:
1. **Authentication errors**:
   ```bash
   # Test connection
   docker-compose exec mysql-backup sh -c 'mysql -h $MYSQL_HOST -u $MYSQL_USER -p$MYSQL_PASS -e "SHOW DATABASES;"'
   ```

2. **Disk space**:
   ```bash
   df -h ./backups/mysql
   ```

3. **Permission issues**:
   ```bash
   chmod -R 777 ./backups/mysql
   ```

### File Backup Too Large

**Symptoms**: Backup takes too long, uses too much space

**Solutions**:
1. Add more exclusions to backup-files.sh:
   ```bash
   --exclude='*/node_modules/*' \
   --exclude='*/vendor/*' \
   --exclude='*.mp4' \
   ```

2. Adjust incremental backup frequency

3. Reduce retention period

## Monitoring Issues

### Logs Not Rotating

**Symptoms**: Log files growing too large

**Solutions**:
1. Check logrotate configuration
2. Run manually:
   ```bash
   logrotate -f /path/to/logrotate.conf
   ```

3. Use Docker logging driver limits:
   ```yaml
   logging:
     options:
       max-size: "10m"
       max-file: "3"
   ```

### Health Checks Failing

**Symptoms**: Services show as unhealthy

**Solutions**:
1. Run health check manually:
   ```bash
   docker-compose exec [service] /usr/local/bin/healthcheck.sh
   ```

2. Adjust health check parameters:
   ```yaml
   healthcheck:
     interval: 5m
     timeout: 10s
     retries: 5
   ```

## Emergency Procedures

### Service Completely Down

1. **Immediate Recovery**:
   ```bash
   # Stop problematic service
   docker-compose stop [service]
   
   # Re-enable legacy cron
   crontab -e  # Uncomment relevant lines
   ```

2. **Collect Diagnostics**:
   ```bash
   # Save logs
   docker-compose logs [service] > service-crash-$(date +%s).log
   
   # Save container state
   docker inspect [container] > container-state-$(date +%s).json
   ```

### Data Corruption


2. **For Backups**:
   - Use previous backup
   - Verify integrity before restore

### Performance Emergency

1. **Immediate Relief**:
   ```bash
   # Reduce cron frequency temporarily
   docker-compose exec [service] crontab -e
   
   # Kill resource-heavy processes
   docker-compose exec [service] pkill -f [process-name]
   ```

2. **Add Resource Limits**:
   ```yaml
   deploy:
     resources:
       limits:
         cpus: '0.5'
         memory: 512M
   ```

## Common Error Messages

### "No such file or directory"
- Check volume mounts in docker-compose.yml
- Verify source paths exist on host
- Check file permissions

### "Permission denied"
- Run with correct user (1000:1000)
- Fix volume permissions on host
- Check SELinux if enabled

### "Cannot allocate memory"
- Increase Docker memory limits
- Add swap space to host
- Reduce concurrent jobs

### "Lock file exists"
- Remove stale lock files
- Check for zombie processes
- Implement lock timeout

## Getting Help

1. **Collect Information**:
   ```bash
   docker-compose version
   docker version
   docker-compose ps
   docker-compose logs --tail=100 [service]
   ```

2. **Check Documentation**:
   - Review migration guide
   - Check service-specific docs
   - Consult Docker documentation

3. **Debug Mode**:
   - Add `-x` to bash scripts
   - Increase log verbosity
   - Run jobs manually

4. **Support Channels**:
   - Internal team chat
   - GitHub issues
   - Docker community forums