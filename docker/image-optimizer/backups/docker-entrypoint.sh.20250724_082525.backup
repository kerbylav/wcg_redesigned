#!/bin/sh
set -e

# Set proper permissions for cron
chmod 0600 /etc/crontabs/root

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
exec crond -f