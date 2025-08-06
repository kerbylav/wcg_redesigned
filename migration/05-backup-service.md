# Phase 4: Backup Service

This phase implements comprehensive backup solutions for both MySQL databases and application files.

## MySQL Backup Service

We use the proven `fradelg/mysql-cron-backup` image for database backups.

### Docker Compose Configuration
```yaml
  mysql-backup:
    image: fradelg/mysql-cron-backup
    volumes:
      - ./backups/mysql:/backup
    environment:
      - MYSQL_HOST=mysql
      - MYSQL_USER=root
      - MYSQL_PASS=${MYSQL_ROOT_PASSWORD}
      - MYSQL_DATABASE=wcg_test
      - MAX_BACKUPS=15
      - INIT_BACKUP=1
      - CRON_TIME=0 1 * * *  # Daily at 1 AM
      - GZIP_LEVEL=9
      - MYSQLDUMP_OPTS=--no-tablespaces --single-transaction --quick --lock-tables=false
    depends_on:
      - mysql
    networks:
      - default
    restart: unless-stopped
```

### MySQL Backup Features
- **Automatic Scheduling**: Runs daily at 1 AM by default
- **Retention Policy**: Keeps last 15 backups (configurable)
- **Initial Backup**: Creates backup on container start
- **Compression**: Maximum gzip compression (level 9)
- **Safe Dumping**: Uses transactions for consistent backups

## File Backup Service

For application files, we create a custom backup solution.

### Directory Structure
```
docker/
└── backup/
    ├── Dockerfile
    ├── backup-files.sh
    ├── cleanup.sh
    └── docker-entrypoint.sh
```

### Dockerfile
```dockerfile
FROM alpine:3.18

# Install backup tools
RUN apk add --no-cache \
    bash \
    dcron \
    tar \
    gzip \
    rsync \
    findutils \
    # For S3 uploads (optional)
    aws-cli

# Create directories
RUN mkdir -p /backup /scripts

# Copy backup scripts
COPY backup-files.sh /scripts/
COPY cleanup.sh /scripts/
RUN chmod +x /scripts/*.sh

# Copy entrypoint
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

WORKDIR /backup

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
```

### backup-files.sh
```bash
#!/bin/bash
# File backup script with incremental support

BACKUP_NAME="${BACKUP_NAME:-writercenter}"
BACKUP_DIR="/backup"
DATA_DIR="/data"
DATE=$(date +%Y%m%d_%H%M%S)
LOG_FILE="/backup/backup.log"

echo "$(date): Starting backup" >> "$LOG_FILE"

# Determine backup type (full on Sunday, incremental otherwise)
if [ $(date +%w) -eq 0 ]; then
    BACKUP_TYPE="full"
    BACKUP_FILE="${BACKUP_DIR}/${BACKUP_NAME}_${DATE}_full.tar.gz"
    
    # Create full backup
    tar -czf "$BACKUP_FILE" \
        --exclude='*/cache/*' \
        --exclude='*/tmp/*' \
        --exclude='*/logs/*' \
        --exclude='*.log' \
        -C "$DATA_DIR" . >> "$LOG_FILE" 2>&1
else
    BACKUP_TYPE="incremental"
    BACKUP_FILE="${BACKUP_DIR}/${BACKUP_NAME}_${DATE}_incr.tar.gz"
    SNAPSHOT_FILE="${BACKUP_DIR}/.snapshot"
    
    # Create incremental backup
    tar -czf "$BACKUP_FILE" \
        --exclude='*/cache/*' \
        --exclude='*/tmp/*' \
        --exclude='*/logs/*' \
        --exclude='*.log' \
        --newer="$SNAPSHOT_FILE" \
        -C "$DATA_DIR" . >> "$LOG_FILE" 2>&1
    
    # Update snapshot timestamp
    touch "$SNAPSHOT_FILE"
fi

echo "$(date): Backup completed - Type: $BACKUP_TYPE, File: $BACKUP_FILE" >> "$LOG_FILE"

# Optional: Upload to S3
if [ ! -z "$AWS_S3_BUCKET" ]; then
    echo "$(date): Uploading to S3..." >> "$LOG_FILE"
    aws s3 cp "$BACKUP_FILE" "s3://${AWS_S3_BUCKET}/backups/" >> "$LOG_FILE" 2>&1
fi
```

### cleanup.sh
```bash
#!/bin/bash
# Cleanup old backups

RETENTION_DAYS="${RETENTION_DAYS:-30}"
BACKUP_DIR="/backup"
LOG_FILE="/backup/cleanup.log"

echo "$(date): Starting cleanup (retention: $RETENTION_DAYS days)" >> "$LOG_FILE"

# Remove old backups
find "$BACKUP_DIR" -name "*.tar.gz" -mtime +$RETENTION_DAYS -delete -print >> "$LOG_FILE" 2>&1

echo "$(date): Cleanup completed" >> "$LOG_FILE"
```

### docker-entrypoint.sh
```bash
#!/bin/sh
set -e

# Ensure backup directory exists
mkdir -p /backup

# Set up cron jobs
cat > /etc/crontabs/root << EOF
# File backup - daily at 3 AM
0 3 * * * /scripts/backup-files.sh

# Cleanup old backups - daily at 4 AM
0 4 * * * /scripts/cleanup.sh
EOF

chmod 0644 /etc/crontabs/root

# Start cron daemon in foreground
echo "Starting backup cron daemon..."
exec crond -f -d 8
```

### Docker Compose Configuration
```yaml
  file-backup:
    build: ./docker/backup
    volumes:
      - ./src:/data:ro
      - ./backups/files:/backup
    environment:
      - BACKUP_SCHEDULE="0 3 * * *"  # Daily at 3 AM
      - RETENTION_DAYS=30
      - BACKUP_NAME=writercenter
      # Optional S3 configuration
      # - AWS_S3_BUCKET=your-bucket-name
      # - AWS_ACCESS_KEY_ID=your-key
      # - AWS_SECRET_ACCESS_KEY=your-secret
    restart: unless-stopped
```

## Backup Strategy

### Schedule
- **MySQL Backup**: 1:00 AM daily
- **File Backup**: 3:00 AM daily (full on Sunday, incremental other days)
- **Cleanup**: 4:00 AM daily

### Retention
- **MySQL**: 15 backups (about 2 weeks)
- **Files**: 30 days

### Storage
- Local directory: `./backups/mysql` and `./backups/files`
- Optional S3 upload for offsite storage

## Testing Backups

### MySQL Backup
```bash
# Trigger manual backup
docker-compose exec mysql-backup /backup.sh

# List backups
ls -la backups/mysql/

# Test restore (example)
docker-compose exec mysql-backup sh -c 'zcat /backup/db_backup_*.sql.gz | mysql -h mysql -u root -p$MYSQL_ROOT_PASSWORD test_db'
```

### File Backup
```bash
# Trigger manual backup
docker-compose exec file-backup /scripts/backup-files.sh

# List backups
ls -la backups/files/

# Test restore (example)
tar -tzf backups/files/writercenter_*_full.tar.gz | head -20
```

## Best Practices Implemented

1. **Separation of Concerns**: Different containers for different backup types
2. **Incremental Backups**: Reduces storage and processing time for files
3. **Compression**: Maximum compression for space efficiency
4. **Retention Policies**: Automatic cleanup of old backups
5. **Logging**: Comprehensive logging of all operations
6. **Flexibility**: Optional S3 upload for offsite backups

## Monitoring

Add these checks to your monitoring system:
- Verify new backup files are created daily
- Check backup file sizes are reasonable
- Monitor available disk space
- Test restore procedures monthly