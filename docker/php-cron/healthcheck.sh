#!/bin/sh
# Check if cron daemon is running
pgrep crond > /dev/null || exit 1

# Check if healthcheck file exists and was touched recently (within last 2 minutes)
if [ -f /app/tmp/cron-healthcheck ]; then
    if [ $(find /app/tmp/cron-healthcheck -mmin -2 | wc -l) -eq 0 ]; then
        echo "Cron jobs may not be running - healthcheck file not updated recently"
        exit 1
    fi
    # File exists and is recent - all good
    exit 0
else
    # During startup, the file might not exist yet - that's ok for the first minute
    # Check if container has been running for more than 90 seconds
    if [ -f /proc/1/stat ]; then
        UPTIME=$(awk '{print int($22/100)}' /proc/1/stat)
        if [ $UPTIME -gt 90 ]; then
            echo "Healthcheck file does not exist after 90 seconds"
            exit 1
        fi
    fi
    # Still in startup phase, consider healthy
    exit 0
fi