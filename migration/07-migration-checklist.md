# Migration Checklist

This checklist helps track progress through each phase of the cron job migration.

## Pre-Migration Preparation

### Planning
- [ ] Review all existing cron jobs and understand their purpose
- [ ] Create backup of current crontab: `crontab -l > crontab.backup.$(date +%Y%m%d)`
- [ ] Document any custom scripts or configurations
- [ ] Identify dependencies between jobs
- [ ] Plan migration order (recommended: PHP → Image → Backup)

### Environment Setup
- [ ] Ensure Docker and Docker Compose are updated
- [ ] Create necessary directories:
  ```bash
  mkdir -p docker/{php-cron,image-optimizer,backup}
  mkdir -p logs/{image-optimizer,backups}
  mkdir -p backups/{mysql,files}
  mkdir -p monitoring/{prometheus,grafana,loki,promtail}
  ```
- [ ] Set correct permissions: `chmod -R 755 logs backups`
- [ ] Verify network connectivity between containers

## Phase 1: PHP Cron Service ✅

### Build and Deploy
- [x] Create Dockerfile in `docker/php-cron/`
- [x] Create crontab file with all PHP jobs
- [x] Create docker-entrypoint.sh and healthcheck.sh
- [x] Add service to docker-compose.yml
- [x] Build image: `docker-compose build php-cron`
- [x] Start service: `docker-compose up -d php-cron`

### Testing (24-hour parallel run)
- [x] Verify service is healthy: `docker-compose ps php-cron`
- [x] Check cron daemon is running: `docker-compose exec php-cron ps aux | grep crond`
- [x] Monitor logs: `docker-compose logs -f php-cron`
- [x] Verify each job executes on schedule:
  - [x] notify.php (every 2 minutes)
  - [ ] update_act_rating.php (hourly at :55)
  - [ ] calcWritingStatisticsHourly.php (hourly at :31)
  - [ ] Daily jobs at specified times
  - [ ] Monthly jobs on correct dates
- [ ] Compare output with legacy cron logs
- [ ] Check for any errors or warnings

### Cutover
- [ ] Disable legacy cron jobs one by one
- [ ] Monitor for 24 hours after cutover
- [ ] Document any issues or adjustments made

### Additional Improvements Implemented
- [x] Dynamic image reference using `additional_contexts`
- [x] Crontab mounted as volume for easy updates without rebuilds
- [x] Created README.md documentation for the service

## Phase 2: Image Optimization Service

### Build and Deploy
- [ ] Create Dockerfile in `docker/image-optimizer/`
- [ ] Create optimize.sh script
- [ ] Create crontab and entrypoint
- [ ] Add service to docker-compose.yml
- [ ] Build image: `docker-compose build image-optimizer`
- [ ] Start service: `docker-compose up -d image-optimizer`

### Testing
- [ ] Run manual optimization: `docker-compose exec image-optimizer /scripts/optimize.sh`
- [ ] Verify lock file mechanism works
- [ ] Check resource usage: `docker stats image-optimizer`
- [ ] Verify only recent images are processed
- [ ] Test with sample images:
  - [ ] JPEG optimization
  - [ ] PNG optimization
  - [ ] GIF optimization
- [ ] Confirm image quality is maintained
- [ ] Monitor CPU/memory usage during optimization

### Cutover
- [ ] Disable legacy `opt_images_hourly.sh` cron
- [ ] Verify scheduled runs work correctly
- [ ] Monitor logs for any issues

## Phase 3: Backup Services

### MySQL Backup Deployment
- [ ] Add mysql-backup service to docker-compose.yml
- [ ] Configure environment variables:
  - [ ] Database credentials
  - [ ] Backup schedule
  - [ ] Retention policy
- [ ] Start service: `docker-compose up -d mysql-backup`
- [ ] Verify initial backup is created

### File Backup Deployment
- [ ] Create Dockerfile in `docker/backup/`
- [ ] Create backup scripts:
  - [ ] backup-files.sh
  - [ ] cleanup.sh
- [ ] Add file-backup service to docker-compose.yml
- [ ] Configure environment variables
- [ ] Start service: `docker-compose up -d file-backup`

### Testing
- [ ] Run manual MySQL backup: `docker-compose exec mysql-backup /backup.sh`
- [ ] Run manual file backup: `docker-compose exec file-backup /scripts/backup-files.sh`
- [ ] Verify backup files are created correctly
- [ ] Test restore procedures:
  - [ ] MySQL restore to test database
  - [ ] File restore to test directory
- [ ] Verify cleanup script removes old backups
- [ ] Check backup sizes are reasonable

### Cutover
- [ ] Disable legacy backup scripts
- [ ] Verify scheduled backups run
- [ ] Set up offsite backup if required (S3)
- [ ] Document restore procedures

## Post-Migration Tasks

### Monitoring Setup
- [ ] Deploy monitoring stack (if using Prometheus/Grafana)
- [ ] Configure log aggregation (if using Loki)
- [ ] Set up health check automation
- [ ] Configure alerting:
  - [ ] Email alerts
  - [ ] Slack/Discord webhooks
- [ ] Create monitoring dashboards

### Documentation
- [ ] Update system documentation
- [ ] Create runbooks for common issues
- [ ] Document any customizations made
- [ ] Update team wiki/knowledge base
- [ ] Create troubleshooting guide

### Training
- [ ] Train team on new Docker-based system
- [ ] Review monitoring procedures
- [ ] Practice incident response
- [ ] Document lessons learned

### Cleanup
- [ ] Remove legacy cron entries
- [ ] Archive old scripts
- [ ] Clean up unused configurations
- [ ] Remove temporary test files

## Verification Checklist (1 Week Post-Migration)

### System Health
- [ ] All services show as healthy
- [ ] No unexpected restarts
- [ ] Resource usage is stable
- [ ] No memory leaks detected

### Functionality
- [ ] All jobs execute on schedule
- [ ] Email notifications working
- [ ] Statistics calculations accurate
- [ ] Search functionality normal
- [ ] Backups created successfully

### Performance
- [ ] Job execution times acceptable
- [ ] No performance degradation
- [ ] System load normal
- [ ] Network traffic patterns normal

### Operations
- [ ] Logs are being collected
- [ ] Alerts are functioning
- [ ] Team comfortable with new system
- [ ] Documentation is complete

## Rollback Procedures

If issues arise, follow these steps:

### Quick Rollback (Per Service)
1. Stop the problematic Docker service
2. Re-enable the corresponding legacy cron jobs
3. Investigate and fix issues
4. Re-attempt migration

### Full Rollback
1. Stop all Docker cron services
2. Restore original crontab: `crontab crontab.backup.YYYYMMDD`
3. Verify all legacy jobs are running
4. Plan remediation for next attempt

## Sign-off

- [ ] Operations Team Approval
- [ ] Development Team Approval
- [ ] Management Approval
- [ ] Migration Complete

Date Completed: _______________

Completed By: _______________