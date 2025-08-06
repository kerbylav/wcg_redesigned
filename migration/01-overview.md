# Мастерская писателей Cron Migration - Overview

## Goals

- Containerize all cron jobs for better isolation and management
- Maintain the same functionality as the legacy system
- Enable better monitoring and logging
- Simplify deployment and scaling
- Follow Docker best practices for each service type

## Migration Status

### Phase 1: PHP Cron Service ✅ COMPLETED
- All PHP-based cron jobs successfully migrated to Docker
- Service running with health checks and monitoring
- Dynamic crontab loading implemented (no rebuild required for schedule changes)
- See `docker/php-cron/README.md` for operational details

### Phase 2: Image Optimization Service ⏳ PENDING
### Phase 3: Backup Services ⏳ PENDING

## Path Mapping

- Legacy path: `/home/kerby/writercenter.ru/` → Docker path: `/home/kerby/writercenter.ru/` (inside container)
- Source files: `./src` (host) → `/home/kerby/writercenter.ru` (container)

## Current State Analysis

### PHP Cron Jobs
- **High Frequency**: notify.php (*/2 min), update_act_rating.php (hourly), calcWritingStatisticsHourly.php (hourly)
- **Daily**: dailyClubMember.php, delete_readme_needbeta.php, delete_comments.php, calcWritingStatisticsHourly.php daily
- **Monthly**: hostingMailNotify.php (12th & 16th), clubNewMonth.php (1st)

### System Jobs
- Image optimization: `opt_images_hourly.sh` (every 2 hours)
- MySQL backups: wcg_test and tsk databases (nightly)
- Tartarus backups: Incremental (daily) and full (monthly)

## Migration Architecture

### Service Separation
1. **php-cron**: Handles all PHP-based cron jobs
2. **image-optimizer**: Dedicated service for image optimization
3. **backup**: Handles database and file backups

### Common Principles
- Each service runs in its own container
- Services share the same network for inter-container communication
- Volumes are used for persistent data and shared files
- Health checks ensure service reliability
- Logging is centralized and rotated

## Analyzed PHP Scripts Summary

### Core System Maintenance
- **clearcache.php** - Clears system cache
- **ping.php** - Service health check (currently disabled)

### Email and Notifications
- **notify.php** - Email notification processor
- **hostingMailNotify.php** - Monthly hosting donation reminders

### User and Rating Management
- **update_rating.php** - Updates project ratings
- **update_users.php** - Updates user data
- **update_lists.php** - Updates user lists

### Writing Statistics
- **calcWritingStatistics.php** - Calculates writing statistics for projects
- **calcWritingStatisticsHourly.php** - Hourly writing statistics
- **calcCommentsLength.php** - Calculates comment lengths

### Club Membership
- **clubNewMonth.php** - Monthly club membership processing
- **dailyClubMember.php** - Daily club member payment check

### Project Management
- **rebuild_projects.php** - Rebuilds project data
- **create_projects.php** - Creates projects (batch processor)

### Background Task Processing
- **tasker.php** - Main background task processor
- **run_tasker** - Shell script to run tasker continuously

### Key Observations for Docker Migration
1. **File Path Dependencies**: Many scripts have hardcoded paths that need updating
2. **Lock Files**: Most cron jobs use lock files to prevent concurrent execution
3. **Memory Limits**: Scripts typically run with 256MB or 512MB memory limits
4. **Logging**: Most scripts log to `/home/kerby/writercenter.ru/logs/` directory with descriptive names
5. **Background Execution**: Some scripts spawn background processes
6. **Database-Driven**: Many operations are driven by database queues