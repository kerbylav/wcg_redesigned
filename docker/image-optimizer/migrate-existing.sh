#!/bin/bash
# One-time migration script for existing optimized images

source /scripts/optimization-lib.sh

LOG_FILE="/var/log/cron/migration.log"
MARKER_COUNT=0
CHECK_COUNT=0

echo "$(date): Starting migration of existing images" | tee -a "$LOG_FILE"

# Function to check if image is already optimized
is_already_optimized() {
    local image="$1"
    local ext="${image##*.}"
    local temp_file="/tmp/test_optimize_$$"
    
    # Copy image for testing
    cp "$image" "$temp_file" 2>/dev/null || return 1
    
    case "${ext,,}" in
        jpg|jpeg)
            jpegoptim --max=82 --all-progressive --strip-all "$temp_file" >/dev/null 2>&1
            ;;
        png)
            optipng -o7 "$temp_file" >/dev/null 2>&1
            ;;
        gif)
            gifsicle --batch --optimize=3 "$temp_file" >/dev/null 2>&1
            ;;
    esac
    
    # Compare checksums
    local original_sum=$(md5sum "$image" | cut -d' ' -f1)
    local optimized_sum=$(md5sum "$temp_file" | cut -d' ' -f1)
    
    rm -f "$temp_file"
    
    [[ "$original_sum" == "$optimized_sum" ]]
}

# Process all images
find /data/uploads -type f \( -iname "*.jpg" -o -iname "*.jpeg" -o -iname "*.png" -o -iname "*.gif" \) | \
while read -r image; do
    ((CHECK_COUNT++))
    
    # Skip if already has marker
    if [[ -f "${image}${MARKER_EXT}" ]]; then
        continue
    fi
    
    echo -n "Checking: $image... "
    
    if is_already_optimized "$image"; then
        create_optimization_marker "$image"
        ((MARKER_COUNT++))
        echo "marked as optimized" | tee -a "$LOG_FILE"
    else
        echo "needs optimization" | tee -a "$LOG_FILE"
    fi
    
    # Progress update every 100 images
    if ((CHECK_COUNT % 100 == 0)); then
        echo "$(date): Progress - Checked: $CHECK_COUNT, Marked: $MARKER_COUNT" | tee -a "$LOG_FILE"
    fi
done

echo "$(date): Migration complete - Checked: $CHECK_COUNT, Marked: $MARKER_COUNT" | tee -a "$LOG_FILE"