# Мастерская писателей Cron to Docker Migration Guide

This directory contains comprehensive documentation for migrating Мастерская писателей's legacy cron jobs to a modern Docker-based architecture.

## 🚀 Migration Status

- ✅ **Phase 1: PHP Cron Service** - COMPLETED (2025-07-23)
  - All PHP cron jobs migrated successfully
  - Dynamic crontab loading implemented
  - Service running with health monitoring
- ⏳ **Phase 2: Image Optimization Service** - PENDING
- ⏳ **Phase 3: Backup Services** - PENDING

## 📚 Documentation Structure

### Core Documents

1. **[01-overview.md](01-overview.md)** - Project overview and current state analysis
   - Migration goals and architecture
   - Path mapping between legacy and Docker
   - Analysis of existing cron jobs
   - Key observations for migration

2. **[02-php-cron-service.md](02-php-cron-service.md)** - Phase 1: PHP application cron jobs
   - Service configuration and Dockerfile
   - Crontab setup for all PHP jobs
   - Health checks and monitoring
   - Testing procedures

3. **[03-image-optimization-service.md](03-image-optimization-service.md)** - Phase 2: Image optimization
   - Replacement for `opt_images_hourly.sh`
   - Best practices for image compression
   - Resource management with nice/ionice
   - Optimization settings and customization

4. **[05-backup-service.md](05-backup-service.md)** - Phase 3: Backup solutions
   - MySQL backups with fradelg/mysql-cron-backup
   - File backups with incremental support
   - Retention policies and cleanup
   - Optional S3 integration

### Operations Guides

6. **[06-monitoring-and-logging.md](06-monitoring-and-logging.md)** - Monitoring and observability
   - Centralized logging options (Loki, file-based)
   - Health check implementation
   - Prometheus + Grafana setup
   - Alert configuration

7. **[07-migration-checklist.md](07-migration-checklist.md)** - Step-by-step migration checklist
   - Pre-migration preparation
   - Phase-by-phase implementation steps
   - Testing and verification procedures
   - Rollback plans

8. **[08-troubleshooting.md](08-troubleshooting.md)** - Common issues and solutions
   - Service-specific troubleshooting
   - Error message reference
   - Emergency procedures
   - Debug techniques

9. **[09-maintenance-operations.md](09-maintenance-operations.md)** - Ongoing maintenance procedures
   - Daily, weekly, and monthly tasks
   - Update procedures
   - Performance optimization
   - Automation scripts

## 🚀 Quick Start

1. **Review Current State**: Start with [01-overview.md](01-overview.md) to understand the existing cron jobs
2. **Choose Migration Phase**: Select which service to migrate first (PHP cron is recommended)
3. **Follow Service Guide**: Use the specific service documentation (02-05)
4. **Use Checklist**: Track progress with [07-migration-checklist.md](07-migration-checklist.md)
5. **Monitor & Maintain**: Implement monitoring from guide 06 and follow maintenance procedures

## 🏗️ Migration Architecture

The migration splits the monolithic crontab into 3 specialized Docker services:

```
┌─────────────────┐     ┌──────────────────┐     ┌──────────────┐
│   php-cron      │     │ image-optimizer  │     │   backup     │
├─────────────────┤     ├──────────────────┤     ├──────────────┤
│ • notify.php    │     │ • JPEG optimize  │     │ • MySQL dump │
│ • statistics    │     │ • PNG compress   │     │ • File backup│
│ • user updates  │     │ • GIF optimize   │     │ • S3 upload  │
│ • club tasks    │     │ • Recent files   │     │ • Retention  │
└─────────────────┘     └──────────────────┘     └──────────────┘
```

## 📋 Key Features

- **Phased Migration**: Each service can be deployed independently
- **Best Practices**: Based on 2024 Docker and service-specific recommendations
- **Monitoring Built-in**: Health checks, logging, and alerting
- **Production Ready**: Includes troubleshooting and maintenance guides
- **Rollback Support**: Clear procedures for reverting changes

## 🔧 Prerequisites

- Docker 20.10+ and Docker Compose 1.29+
- Basic understanding of Docker concepts
- Access to existing crontab and scripts
- Backup of current configuration

## 📊 Migration Timeline

Recommended timeline for production migration:

1. **Week 1**: Deploy PHP cron service, run in parallel
2. **Week 2**: Deploy image optimizer service
3. **Week 3**: Deploy backup services, verify all working
4. **Week 4**: Disable legacy cron, monitor closely
5. **Week 5+**: Optimization and fine-tuning

## ⚠️ Important Notes

- The original `opt_images_hourly.sh` script was not found in the repository; a modern replacement is provided
- All services use user ID 1000:1000 for consistency with the main PHP service
- Logs are centralized in `./logs` directory
- Each service includes health checks for reliability

## 🆘 Getting Help

1. Check [08-troubleshooting.md](08-troubleshooting.md) for common issues
2. Review service-specific logs in `./logs`
3. Use health check scripts to diagnose problems
4. Consult [09-maintenance-operations.md](09-maintenance-operations.md) for routine tasks

## 📝 Version History

- **v1.0** (Current) - Initial migration guide with 4 service architecture
- Based on analysis of legacy crontab dated 2024

---

For questions or improvements, please create an issue or submit a pull request.