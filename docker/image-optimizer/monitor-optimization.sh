#!/bin/bash
# Monitor optimization efficiency

LOG_FILE="/var/log/cron/image-optimization.log"
MARKER_EXT="${IMAGE_OPTIMIZATION_MARKER_EXT:-.optimized}"

# Get recent statistics
echo "=== Optimization Efficiency Report ==="
echo "Generated: $(date)"
echo

# Count markers
MARKER_COUNT=$(find /data/uploads -name "*${MARKER_EXT}" -type f | wc -l)
echo "Total optimization markers: $MARKER_COUNT"

# Recent optimization runs
echo -e "\n=== Recent Optimization Runs ==="
grep "Optimization Statistics:" "$LOG_FILE" -A 6 | tail -42

# Skip rate trend
echo -e "\n=== Skip Rate Trend ==="
grep "Skip rate:" "$LOG_FILE" | tail -10

# Resource savings
echo -e "\n=== Estimated Resource Savings ==="
TOTAL_SKIPPED=$(grep -o "Images skipped: [0-9]*" "$LOG_FILE" | tail -10 | awk '{sum+=$3} END {print sum}')
echo "Images skipped (last 10 runs): $TOTAL_SKIPPED"
echo "Estimated CPU time saved: ~$((TOTAL_SKIPPED * 2))s"
echo "Estimated I/O operations saved: ~$((TOTAL_SKIPPED * 3))"

# Errors
echo -e "\n=== Recent Errors ==="
grep -i "error\|failed" "$LOG_FILE" | tail -10

# Orphaned markers
echo -e "\n=== Orphaned Markers ==="
ORPHANED=0
find /data/uploads -name "*${MARKER_EXT}" -type f | while read marker; do
    image="${marker%${MARKER_EXT}}"
    if [[ ! -f "$image" ]]; then
        ((ORPHANED++))
        echo "Orphaned: $marker"
    fi
done
echo "Total orphaned markers: $ORPHANED"