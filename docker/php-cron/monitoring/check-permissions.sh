#!/bin/sh
# Check permissions on log files and directories

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Expected UID and GID
EXPECTED_UID=1000
EXPECTED_GID=1000

echo "=== Log Permissions Check ==="
echo "Expected owner: $EXPECTED_UID:$EXPECTED_GID (www-data)"
echo

# Function to check permissions
check_permissions() {
    local path=$1
    local type=$2
    
    if [ ! -e "$path" ]; then
        echo -e "${YELLOW}⚠ $type not found: $path${NC}"
        return
    fi
    
    # Get file stats
    if stat --version >/dev/null 2>&1; then
        # GNU stat
        owner_uid=$(stat -c %u "$path")
        owner_gid=$(stat -c %g "$path")
        perms=$(stat -c %a "$path")
    else
        # BSD stat (macOS)
        owner_uid=$(stat -f %u "$path")
        owner_gid=$(stat -f %g "$path")
        perms=$(stat -f %Lp "$path")
    fi
    
    # Check ownership
    if [ "$owner_uid" -eq "$EXPECTED_UID" ] && [ "$owner_gid" -eq "$EXPECTED_GID" ]; then
        echo -e "${GREEN}✓ $type has correct ownership${NC}: $path"
    else
        echo -e "${RED}✗ $type has incorrect ownership${NC}: $path (found $owner_uid:$owner_gid)"
    fi
    
    # Check permissions for files
    if [ -f "$path" ]; then
        if [ "$perms" = "664" ] || [ "$perms" = "644" ]; then
            echo -e "${GREEN}✓ $type has correct permissions${NC}: $perms"
        else
            echo -e "${YELLOW}⚠ $type has unusual permissions${NC}: $perms"
        fi
    fi
    
    echo
}

# Check directories
echo "Checking directories..."
check_permissions "/home/kerby/writercenter.ru/logs" "Directory"
check_permissions "/home/kerby/writercenter.ru/www/logs" "Directory"

# Check logrotate state
echo "Checking logrotate state..."
check_permissions "/var/lib/logrotate/logrotate.status" "State file"

# Check sample of log files
echo "Checking sample log files..."
for logfile in /home/kerby/writercenter.ru/logs/*.log /home/kerby/writercenter.ru/www/logs/*.log; do
    if [ -f "$logfile" ]; then
        check_permissions "$logfile" "Log file"
        # Only check first 3 files to avoid spam
        break
    fi
done

# Check if logrotate configs are readable
echo "Checking logrotate configurations..."
for config in /etc/logrotate.d/writercenter*; do
    if [ -f "$config" ]; then
        if [ -r "$config" ]; then
            echo -e "${GREEN}✓ Config readable${NC}: $config"
        else
            echo -e "${RED}✗ Config not readable${NC}: $config"
        fi
    fi
done

echo
echo "=== End of Permissions Check ==="