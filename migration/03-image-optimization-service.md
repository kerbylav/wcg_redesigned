# Phase 2: Image Optimization Service

This service handles automatic optimization of uploaded images, replacing the legacy `opt_images_hourly.sh` script.

## Directory Structure
```
docker/
└── image-optimizer/
    ├── Dockerfile
    ├── optimize.sh
    ├── crontab
    └── docker-entrypoint.sh
```

## Environment Variables

Add these to your `.env` file:
```bash
# Image Optimization Settings
IMAGE_OPTIMIZATION_INTERVAL_HOURS=2    # Run optimization every N hours
IMAGE_OPTIMIZATION_AGE_DAYS=7          # Process images modified in last N days
```

## Dockerfile
```dockerfile
FROM alpine:3.18

# Build arguments for UID/GID (defaults to 1000)
ARG USER_UID=1000
ARG USER_GID=1000

# Create user with specified UID/GID
RUN addgroup -g ${USER_GID} optimizer && \
    adduser -u ${USER_UID} -G optimizer -s /bin/sh -D optimizer

# Install image optimization tools
RUN apk add --no-cache \
    bash \
    dcron \
    jpegoptim \
    optipng \
    pngquant \
    gifsicle \
    imagemagick \
    findutils \
    # For nice/ionice resource management
    util-linux \
    coreutils

# Create necessary directories
RUN mkdir -p /var/log/cron /scripts && \
    chown -R optimizer:optimizer /var/log/cron

# Copy optimization script
COPY optimize.sh /scripts/
RUN chmod +x /scripts/optimize.sh

# Copy crontab template
COPY crontab /etc/crontabs/optimizer
RUN chmod 0644 /etc/crontabs/optimizer

# Copy entrypoint
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

WORKDIR /data

# Note: Running as root to manage cron, but optimization script runs as optimizer user
ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
```

## optimize.sh
```bash
#!/bin/bash
# Image optimization script with best practices

LOG_FILE="/var/log/cron/image-optimization.log"
LOCK_FILE="/var/run/image-optimizer.lock"

# Get age days from environment or use default
AGE_DAYS="${IMAGE_OPTIMIZATION_AGE_DAYS:-7}"

# Check for lock file to prevent concurrent runs
if [ -f "$LOCK_FILE" ]; then
    echo "$(date): Optimization already running, exiting" >> "$LOG_FILE"
    exit 0
fi

# Create lock file
touch "$LOCK_FILE"

# Function to clean up lock file on exit
cleanup() {
    rm -f "$LOCK_FILE"
}
trap cleanup EXIT

echo "$(date): Starting image optimization (processing images from last ${AGE_DAYS} days)" >> "$LOG_FILE"

# Optimize JPEGs modified in the last N days
echo "$(date): Optimizing JPEG images..." >> "$LOG_FILE"
find /data/uploads -mtime -${AGE_DAYS} \( -iname "*.jpg" -o -iname "*.jpeg" \) -type f -print0 | \
    xargs -0 -P 4 -I {} /bin/nice -n 10 /usr/bin/ionice -c2 -n7 \
    jpegoptim --max=82 --all-progressive --strip-all --preserve --totals {}

# Optimize PNGs modified in the last N days
echo "$(date): Optimizing PNG images..." >> "$LOG_FILE"
find /data/uploads -mtime -${AGE_DAYS} -iname "*.png" -type f -print0 | \
    xargs -0 -P 4 -I {} /bin/nice -n 10 /usr/bin/ionice -c2 -n7 \
    optipng -o7 -preserve {}

# Optimize GIFs if needed
echo "$(date): Optimizing GIF images..." >> "$LOG_FILE"
find /data/uploads -mtime -${AGE_DAYS} -iname "*.gif" -type f -print0 | \
    xargs -0 -P 4 -I {} /bin/nice -n 10 /usr/bin/ionice -c2 -n7 \
    gifsicle --batch --optimize=3 {}

echo "$(date): Image optimization completed" >> "$LOG_FILE"
```

## crontab
```cron
# Image optimization - schedule will be generated dynamically
# Template: 01 */INTERVAL_HOURS * * * /scripts/optimize.sh >> /var/log/cron/optimization.log 2>&1
```

## docker-entrypoint.sh
```bash
#!/bin/sh
set -e

# Get interval hours from environment or use default
INTERVAL_HOURS="${IMAGE_OPTIMIZATION_INTERVAL_HOURS:-2}"

# Ensure log directory exists with correct permissions
mkdir -p /var/log/cron
chown -R optimizer:optimizer /var/log/cron

# Ensure lock file directory is writable
mkdir -p /var/run
chown optimizer:optimizer /var/run

# Generate crontab for root that runs script as optimizer user
echo "# Generated crontab for image optimization" > /etc/crontabs/root
echo "01 */${INTERVAL_HOURS} * * * su -s /bin/sh optimizer -c 'IMAGE_OPTIMIZATION_AGE_DAYS=${IMAGE_OPTIMIZATION_AGE_DAYS:-7} /scripts/optimize.sh' >> /var/log/cron/optimization.log 2>&1" >> /etc/crontabs/root

# Start cron daemon in foreground
echo "Starting image optimizer cron daemon (running every ${INTERVAL_HOURS} hours)..."
exec crond -f -d 8
```

## Docker Compose Configuration

Add to `docker-compose.yml`:
```yaml
  image-optimizer:
    build:
      context: ./docker/image-optimizer
      args:
        USER_UID: ${USER_UID:-1000}
        USER_GID: ${USER_GID:-1000}
    environment:
      - IMAGE_OPTIMIZATION_INTERVAL_HOURS=${IMAGE_OPTIMIZATION_INTERVAL_HOURS:-2}
      - IMAGE_OPTIMIZATION_AGE_DAYS=${IMAGE_OPTIMIZATION_AGE_DAYS:-7}
    volumes:
      - ./src/www/uploads:/data/uploads
      - ./logs/image-optimizer:/var/log/cron
    restart: unless-stopped
```

Add to `docker-compose.prod.yml.example`:
```yaml
  # Image Optimizer service
  image-optimizer:
    cpus: 0.5
    mem_limit: 512m
    mem_reservation: 128m
    memswap_limit: 512m
    oom_score_adj: -400
```

## Best Practices Implemented

1. **Selective Processing**: Only optimizes images modified within configurable time window
2. **Resource Management**: Uses `nice` and `ionice` to minimize system impact
3. **Parallel Processing**: Processes up to 4 images simultaneously
4. **Quality Preservation**: 
   - JPEG: 82% quality with progressive encoding
   - PNG: Level 7 optimization with metadata preservation
   - GIF: Level 3 optimization
5. **Lock File**: Prevents concurrent optimization runs
6. **Comprehensive Logging**: All operations are logged with timestamps
7. **Security**: Runs as non-root user with configurable UID/GID
8. **Flexibility**: Schedule and age window configurable via environment variables

## Key Features

- **jpegoptim**: Optimizes JPEG images while preserving quality
- **optipng**: Lossless PNG compression
- **gifsicle**: GIF optimization
- **ImageMagick**: Available for advanced image processing if needed

## Testing

```bash
# Test optimization manually (runs with current environment settings)
docker-compose exec -u optimizer image-optimizer env IMAGE_OPTIMIZATION_AGE_DAYS=${IMAGE_OPTIMIZATION_AGE_DAYS:-7} /scripts/optimize.sh

# Test with custom age parameter (e.g., process last 30 days)
docker-compose exec -u optimizer image-optimizer env IMAGE_OPTIMIZATION_AGE_DAYS=30 /scripts/optimize.sh

# View optimization logs
docker-compose logs -f image-optimizer
tail -f logs/image-optimizer/image-optimization.log

# Check resource usage
docker stats image-optimizer
```

## Customization

To adjust optimization settings:

1. **Processing Schedule**: Set `IMAGE_OPTIMIZATION_INTERVAL_HOURS` in `.env` file (default: 2)
2. **Processing Window**: Set `IMAGE_OPTIMIZATION_AGE_DAYS` in `.env` file (default: 7)
3. **User Permissions**: Set `USER_UID` and `USER_GID` in `.env` file (default: 1000)

For advanced customization:
1. **JPEG Quality**: Edit `--max=82` in optimize.sh (higher = better quality, larger files)
2. **PNG Compression**: Edit `-o7` in optimize.sh (0-7, higher = better compression, slower)
3. **Parallel Processing**: Edit `-P 4` in optimize.sh to change concurrent jobs