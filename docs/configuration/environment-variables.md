# Environment Variables Reference

This document provides a comprehensive reference for all environment variables used in Мастерская писателей. These variables can be configured in your `.env` file.

## Table of Contents

- [Core Configuration](#core-configuration)
- [Volume Configuration](#volume-configuration)
- [Database Configuration](#database-configuration)
- [Mail Configuration](#mail-configuration)
- [Service-Specific Configuration](#service-specific-configuration)
  - [IP Access Restrictions](#ip-access-restrictions)
  - [Image Optimizer](#image-optimizer)

## Core Configuration

### User and Group IDs

```bash
# User ID and Group ID for container processes (default: 1000:1000)
# Change these if your host user has different UID/GID
USER_UID=1000
USER_GID=1000
```

These variables ensure proper file permissions between host and containers.

### Application Settings

```bash
# Application test mode
APP_TEST=true

# Application URL (used for generating links)
APP_URL=https://new.writercenter.ru
```

## Volume Configuration

### Data Volumes

```bash
# MySQL data volume (can be a path or volume name)
DATA_VOLUME=mysql_data

# Uploads directory path (default: ./src/www/uploads)
# Customize where uploaded files are stored
UPLOADS_VOLUME=./src/www/uploads

```

**Usage Examples:**
- Local path: `UPLOADS_VOLUME=./uploads`
- Absolute path: `UPLOADS_VOLUME=/mnt/storage/uploads`
- External drive: `UPLOADS_VOLUME=/Volumes/External/uploads`

## Database Configuration

```bash
# MySQL root password
MYSQL_ROOT_PASSWORD=root

# Application database name
MYSQL_DATABASE=wcg_test

# Application database user
MYSQL_USER=app_user

# Application database password
MYSQL_PASSWORD=app_password
```

## Mail Configuration

```bash
# Mail server hostname
MAIL_HOSTNAME=mail.writercenter.ru

# Mail domain
MAIL_DOMAIN=writercenter.ru

# Мастерская писателей mail server (mailhog for dev, SMTP host for prod)
WCG_MAIL_SERVER=mailhog

# Мастерская писателей mail port
WCG_MAIL_PORT=1025
```

## Service-Specific Configuration

### IP Access Restrictions

```bash
# Comma-separated list of allowed IP addresses or CIDR blocks
# Examples: "192.168.1.100,10.0.0.0/24" or "203.0.113.10,198.51.100.0/24"
# Leave empty to allow all IPs (default behavior)
ALLOWED_IPS=
```

For detailed configuration, see [IP Access Restrictions](./ip-restrictions.md).

### Image Optimizer

```bash
# Run optimization every N hours (default: 2)
IMAGE_OPTIMIZATION_INTERVAL_HOURS=2

# Process images modified in last N days (default: 7)
IMAGE_OPTIMIZATION_AGE_DAYS=7

# Enable marker-based deduplication (default: true)
# Prevents reprocessing already optimized images
IMAGE_OPTIMIZATION_USE_MARKERS=true

# Extension for optimization marker files (default: .optimized)
IMAGE_OPTIMIZATION_MARKER_EXT=.optimized

# Auto-remove markers for deleted images (default: true)
IMAGE_OPTIMIZATION_CLEANUP_ORPHANS=true
```


## Example .env Files

### Development Environment

```bash
# User/Group IDs
USER_UID=1000
USER_GID=1000

# Volumes
DATA_VOLUME=mysql_data
UPLOADS_VOLUME=./src/www/uploads

# Application
APP_TEST=true
APP_URL=https://new.writercenter.test

# Mail (using MailHog)
MAIL_HOSTNAME=mail.writercenter.ru
MAIL_DOMAIN=writercenter.ru
WCG_MAIL_SERVER=mailhog
WCG_MAIL_PORT=1025

# Database
MYSQL_ROOT_PASSWORD=root
MYSQL_DATABASE=wcg_test
MYSQL_USER=app_user
MYSQL_PASSWORD=app_password

# Image Optimizer
IMAGE_OPTIMIZATION_INTERVAL_HOURS=2
IMAGE_OPTIMIZATION_AGE_DAYS=7

```

### Production Environment

```bash
# User/Group IDs (match server user)
USER_UID=1001
USER_GID=1001

# Volumes (external storage)
DATA_VOLUME=/mnt/mysql/writercenter
UPLOADS_VOLUME=/mnt/storage/uploads

# Application
APP_TEST=false
APP_URL=https://writercenter.ru

# Mail (real SMTP)
MAIL_HOSTNAME=mail.writercenter.ru
MAIL_DOMAIN=writercenter.ru
WCG_MAIL_SERVER=smtp.writercenter.ru
WCG_MAIL_PORT=25

# Database (secure passwords)
MYSQL_ROOT_PASSWORD=CHANGE_ME_SECURE_PASSWORD
MYSQL_DATABASE=writercenter_prod
MYSQL_USER=wc_app
MYSQL_PASSWORD=CHANGE_ME_SECURE_PASSWORD

# Image Optimizer (less frequent)
IMAGE_OPTIMIZATION_INTERVAL_HOURS=6
IMAGE_OPTIMIZATION_AGE_DAYS=14

```

## Best Practices

1. **Never commit `.env` to version control** - Use `.env.example` as a template
2. **Use strong passwords in production** - Generate secure passwords for database
3. **Customize paths for your system** - Adjust volume paths based on available storage
4. **Monitor resource usage** - Adjust memory limits and intervals based on server capacity
5. **Keep defaults when possible** - Only override variables you need to change

## Related Documentation

- [Docker Services Overview](../docker-services.md)
- [IP Access Restrictions](./ip-restrictions.md)
- [Image Optimizer Service](../services/image-optimizer.md)
- [Development Setup](../development/setup.md)