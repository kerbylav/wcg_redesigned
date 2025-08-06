#!/bin/sh
# Health check script for image-optimizer service

# Check 1: Verify cron daemon is running
if ! pgrep crond >/dev/null 2>&1; then
    echo "FAIL: Cron daemon is not running"
    exit 1
fi

# Check 2: Verify uploads directory is accessible
if [ ! -d /data/uploads ]; then
    echo "FAIL: Uploads directory not accessible"
    exit 1
fi

# Check 3: Check for stuck lock file (older than 10 minutes)
LOCK_FILE="/var/run/image-optimizer.lock"
if [ -f "$LOCK_FILE" ]; then
    # Find lock files older than 10 minutes
    if [ -z "$(find "$LOCK_FILE" -mmin -10 2>/dev/null)" ]; then
        echo "WARNING: Lock file is older than 10 minutes, removing..."
        rm -f "$LOCK_FILE"
    fi
fi

# Check 4: Verify log directory is writable
if ! touch /var/log/cron/.healthcheck 2>/dev/null; then
    echo "FAIL: Log directory is not writable"
    exit 1
fi
rm -f /var/log/cron/.healthcheck

echo "OK: Image optimizer is healthy"
exit 0