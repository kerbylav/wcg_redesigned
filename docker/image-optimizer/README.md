# Image Optimizer Service

This Docker service automatically optimizes uploaded images to reduce file size while maintaining quality.

## Features

- Optimizes JPEG, PNG, and GIF images
- Processes only recently modified images (configurable time window)
- Runs on a configurable schedule
- Uses resource-friendly processing (nice/ionice)
- Parallel processing for better performance
- Lock file prevents concurrent runs

## Configuration

Environment variables:
- `IMAGE_OPTIMIZATION_INTERVAL_HOURS`: How often to run optimization (default: 2 hours)
- `IMAGE_OPTIMIZATION_AGE_DAYS`: Process images modified in last N days (default: 7 days)
- `USER_UID`: User ID for file permissions (default: 1000)
- `USER_GID`: Group ID for file permissions (default: 1000)

## Tools Used

- **jpegoptim**: JPEG optimization with 82% quality, progressive encoding
- **optipng**: PNG lossless compression at level 7
- **gifsicle**: GIF optimization at level 3
- **ImageMagick**: Available for advanced processing

## Testing

```bash
# Test optimization manually
docker-compose exec -u optimizer image-optimizer env IMAGE_OPTIMIZATION_AGE_DAYS=7 /scripts/optimize.sh

# View logs
docker-compose logs -f image-optimizer
tail -f logs/image-optimizer/image-optimization.log

# Check resource usage
docker stats image-optimizer
```

## Healthcheck

The service includes a health monitoring script that:
- Verifies cron daemon is running
- Checks uploads directory accessibility
- Detects and removes stuck lock files (>10 minutes old)
- Validates log directory is writable

## Files

- `Dockerfile`: Container image definition
- `optimize.sh`: Main optimization script
- `docker-entrypoint.sh`: Container initialization
- `crontab`: Cron schedule template
- `healthcheck.sh`: Service health monitoring