#!/bin/sh
# Monitor logrotate status and report issues

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo "=== Logrotate Monitoring Report ==="
echo "Generated at: $(date)"
echo

# Check if logrotate is installed
if ! command -v logrotate >/dev/null 2>&1; then
    echo -e "${RED}ERROR: logrotate is not installed${NC}"
    exit 1
fi

# Check logrotate status file
STATUS_FILE="/var/lib/logrotate/logrotate.status"
if [ -f "$STATUS_FILE" ]; then
    echo -e "${GREEN}✓ Logrotate status file exists${NC}"
    
    # Show last rotation times
    echo
    echo "Last rotation times:"
    grep -E "writercenter|\.log" "$STATUS_FILE" | tail -20
else
    echo -e "${YELLOW}⚠ No logrotate status file found${NC}"
fi

# Check for recent rotation logs
ROTATION_LOG="/home/kerby/writercenter.ru/logs/logrotate.log"
if [ -f "$ROTATION_LOG" ]; then
    echo
    echo "Recent rotation activities:"
    tail -20 "$ROTATION_LOG"
fi

# Test configuration
echo
echo "Testing logrotate configuration..."
if /usr/sbin/logrotate -d /etc/logrotate.d/writercenter 2>&1 | grep -q "error"; then
    echo -e "${RED}✗ Configuration errors detected${NC}"
    /usr/sbin/logrotate -d /etc/logrotate.d/writercenter 2>&1 | grep -i error
else
    echo -e "${GREEN}✓ Configuration valid${NC}"
fi

# Check for rotated files
echo
echo "Recently rotated log files:"
find /home/kerby/writercenter.ru/logs -name "*.log-*" -mtime -7 -type f 2>/dev/null | head -20
find /home/kerby/writercenter.ru/www/logs -name "*.log-*" -mtime -7 -type f 2>/dev/null | head -20

echo
echo "=== End of Report ==="