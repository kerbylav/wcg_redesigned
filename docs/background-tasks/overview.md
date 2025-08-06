# Background Task Processing in Мастерская писателей

Мастерская писателей employs PHP cron-based background task processing to handle asynchronous operations. This document provides an overview of the task processing system and its architecture.

## Table of Contents

1. [Introduction](#introduction)
2. [System Architecture](#system-architecture)
3. [Task Processing System](#task-processing-system)
4. [Docker Services](#docker-services)
5. [Monitoring and Logging](#monitoring-and-logging)
6. [Quick Reference](#quick-reference)

## Introduction

Мастерская писателей uses background tasks for operations that are:
- Time-consuming (file imports, mass communications)
- Resource-intensive (document parsing, data processing)
- Scheduled or delayed (email notifications, synchronization)
- Non-blocking (user shouldn't wait for completion)

## System Architecture

```
┌─────────────────────────────────────────────────────────┐
│                   Мастерская писателей Application               │
├─────────────────────────────────────────────────────────┤
│                PHP Cron Task System                     │
├─────────────────────────────────────────────────────────┤
│ Core Tasks:                                             │
│ - Mail processing                                        │
│ - File imports                                          │
│ - Data synchronization                                   │
│ - Scheduled maintenance                                  │
└─────────────────────────────────────────────────────────┘
         │
         ▼
┌─────────────────┐
│   php-cron      │
│ Docker Service  │
└─────────────────┘
```

## Task Processing System

### PHP Cron Implementation

The background task system is implemented using PHP cron jobs running in a dedicated Docker container.

**Key Characteristics:**
- Built into Мастерская писателей core
- Scheduled execution via cron daemon
- Simple queue mechanism
- Lock file protection
- Direct PHP script execution

**Task Types:**
- Email delivery and notifications
- Document imports and conversions
- System maintenance tasks
- Data synchronization
- User activity calculations

**Use Cases:**
- Core Мастерская писателей operations
- Document imports and conversions
- System maintenance tasks
- Email queue processing
- Scheduled data updates

## Docker Services

The task system runs as a Docker service defined in `docker-compose.yml`:

```yaml
php-cron:
  image: ${PHP_IMAGE}
  # Runs: PHP cron daemon
  # Health: Checks cron process and lock files
  # Logs: /logs/cron/
```

### Service Management

```bash
# View service status
docker-compose ps php-cron

# Monitor logs
docker-compose logs -f php-cron

# Restart service
docker-compose restart php-cron

# Check health
docker-compose exec php-cron ps aux | grep cron
```

## Monitoring and Logging

### Log Files

- **Cron Tasks**: `/src/logs/cron/`
- **General Application**: `/src/logs/site/`

### Health Monitoring

The cron service uses process monitoring for health checks:
- Cron daemon must be running
- Lock files indicate active task processing
- Docker automatically restarts unhealthy services

### Database Monitoring

```sql
-- Check active tasks (example for legacy task table)
SELECT * FROM wcg_writercenter_task 
WHERE task_active = 1 
ORDER BY task_date;

-- Check for stuck tasks
SELECT * FROM wcg_writercenter_task_status 
WHERE task_active = 1 
AND last_ping < DATE_SUB(NOW(), INTERVAL 30 MINUTE);
```

## Quick Reference

### Manual Task Execution

```bash
# Run specific cron script manually
docker-compose exec php php /home/kerby/writercenter.ru/www/include/cron/[script-name].php

# Check cron status
docker-compose exec php-cron ps aux | grep cron

# View cron logs
tail -f src/logs/cron/*.log
```

### Task Status

**Check if tasks are processing:**
```bash
# Check for active lock files
ls -la /src/tmp/*.lock

# Monitor cron process
docker-compose exec php-cron ps aux | grep cron
```

### Troubleshooting

1. **Tasks not processing:**
   - Check Docker service status
   - Verify cron daemon is running
   - Review log files for errors

2. **Stuck tasks:**
   - Remove stale lock files
   - Restart php-cron service
   - Check for PHP memory/execution limits

3. **Performance issues:**
   - Monitor task execution times
   - Review memory usage in containers
   - Check for database connection issues

## See Also

- [Comparison and Migration](comparison.md)
- [Health Monitoring](../HEALTH_MONITORING.md)