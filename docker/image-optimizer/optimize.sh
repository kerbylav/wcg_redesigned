#!/bin/bash
# Enhanced image optimization script with deduplication

# Change to accessible directory
cd /data || exit 1

# Source configuration and utilities
source /scripts/optimization-lib.sh

LOG_FILE="/var/log/cron/image-optimization.log"
LOCK_FILE="/var/run/image-optimizer.lock"
AGE_DAYS="${IMAGE_OPTIMIZATION_AGE_DAYS:-7}"

# Statistics counters
TOTAL_FOUND=0
TOTAL_PROCESSED=0
TOTAL_SKIPPED=0
START_TIME=$(date +%s)

# Atomic lock file handling using flock
exec 200>"$LOCK_FILE"
flock -n 200
if [ $? -ne 0 ]; then
    echo "$(date): Optimization already running, exiting" >> "$LOG_FILE"
    exit 0
fi

# The lock is automatically released when the script exits (even on error)
# because file descriptor 200 is closed

echo "$(date): Starting image optimization (processing images from last ${AGE_DAYS} days)" >> "$LOG_FILE"
echo "$(date): Marker system: ${USE_MARKERS:-true}" >> "$LOG_FILE"

# Function to process images by type
process_image_type() {
    local image_type="$1"
    local find_patterns="$2"
    local optimize_command="$3"
    
    echo "$(date): Optimizing $image_type images..." >> "$LOG_FILE"
    
    local type_found=0
    local type_processed=0
    local type_skipped=0
    
    # Build find command with marker exclusion
    local find_cmd="find /data/uploads -mtime -${AGE_DAYS} \\( "
    local first=true
    for pattern in $find_patterns; do
        if [ "$first" = true ]; then
            find_cmd="$find_cmd -iname \"$pattern\""
            first=false
        else
            find_cmd="$find_cmd -o -iname \"$pattern\""
        fi
    done
    find_cmd="$find_cmd \\) -type f"
    
    # Process images
    eval "$find_cmd" | while read -r image; do
        ((type_found++))
        
        if should_optimize_image "$image"; then
            if /bin/nice -n 10 /usr/bin/ionice -c2 -n7 $optimize_command "$image" 2>&1; then
                create_optimization_marker "$image"
                ((type_processed++))
                echo "$(date): Optimized: $image" >> "$LOG_FILE"
            else
                echo "$(date): Failed to optimize: $image" >> "$LOG_FILE"
            fi
        else
            ((type_skipped++))
        fi
        
        # Update global counters (using temp file for subshell communication)
        echo "$type_found $type_processed $type_skipped" > "/tmp/optimize_stats_$$_${image_type}"
    done
    
    # Read back statistics
    if [ -f "/tmp/optimize_stats_$$_${image_type}" ]; then
        read type_found type_processed type_skipped < "/tmp/optimize_stats_$$_${image_type}"
        rm -f "/tmp/optimize_stats_$$_${image_type}"
        
        TOTAL_FOUND=$((TOTAL_FOUND + type_found))
        TOTAL_PROCESSED=$((TOTAL_PROCESSED + type_processed))
        TOTAL_SKIPPED=$((TOTAL_SKIPPED + type_skipped))
        
        echo "$(date): $image_type stats - Found: $type_found, Processed: $type_processed, Skipped: $type_skipped" >> "$LOG_FILE"
    fi
}

# Process each image type
process_image_type "JPEG" "*.jpg *.jpeg" "jpegoptim --max=82 --all-progressive --strip-all --preserve"
process_image_type "PNG" "*.png" "optipng -o7 -preserve"
process_image_type "GIF" "*.gif" "gifsicle --batch --optimize=3"

# Run cleanup if enabled
if [[ "${IMAGE_OPTIMIZATION_CLEANUP_ORPHANS:-true}" == "true" ]]; then
    echo "$(date): Running marker cleanup..." >> "$LOG_FILE"
    cleanup_orphaned_markers
fi

# Calculate and log statistics
STATS=$(calculate_optimization_stats "$START_TIME" "$TOTAL_PROCESSED" "$TOTAL_SKIPPED")
echo "$(date): $STATS" >> "$LOG_FILE"
echo "$(date): Image optimization completed" >> "$LOG_FILE"