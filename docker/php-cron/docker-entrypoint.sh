#!/bin/sh
set -e

# Ensure log directory exists with correct permissions
mkdir -p /app/logs
touch /app/logs/cron.log
chown -R www-data:www-data /app/logs

# Initialize logrotate state file
touch /var/lib/logrotate/logrotate.status
chmod 0644 /var/lib/logrotate/logrotate.status

# Test logrotate configuration on startup
echo "Testing logrotate configuration..."
/usr/sbin/logrotate -d /etc/logrotate.d/writercenter 2>&1 | head -20 || true

# If crontab is mounted, copy it for www-data user
if [ -f /tmp/crontab-mount ]; then
    echo "Copying mounted crontab file..."
    cp /tmp/crontab-mount /etc/crontabs/www-data
    # Important: crontab files must be owned by root with restrictive permissions
    chmod 0644 /etc/crontabs/www-data
    chown root:root /etc/crontabs/www-data
else
    echo "Warning: No mounted crontab found at /tmp/crontab-mount"
fi

# Force crond to scan for user crontabs in /etc/crontabs
touch /etc/crontabs/cron.update

# Start cron daemon in foreground (without exec to avoid setpgid issue)
echo "Starting cron daemon..."
crond -f -d 8