#!/bin/bash
# Optimization utility functions

# Configuration
MARKER_EXT="${IMAGE_OPTIMIZATION_MARKER_EXT:-.optimized}"
USE_MARKERS="${IMAGE_OPTIMIZATION_USE_MARKERS:-true}"

# Create marker file with metadata
create_optimization_marker() {
    local image_file="$1"
    local marker_file="${image_file}${MARKER_EXT}"
    
    # Skip if markers disabled
    [[ "$USE_MARKERS" != "true" ]] && return 0
    
    # Get file stats
    local original_size=$(stat -c%s "$image_file" 2>/dev/null || echo "unknown")
    local timestamp=$(date +%s)
    local checksum=$(md5sum "$image_file" | cut -d' ' -f1)
    
    # Create marker with metadata
    cat > "$marker_file" <<EOF
timestamp=$timestamp
original_size=$original_size
checksum=$checksum
optimized_by=$0
optimization_date=$(date -Iseconds)
EOF
    
    # Set permissions to match image file
    chmod --reference="$image_file" "$marker_file" 2>/dev/null || true
    chown --reference="$image_file" "$marker_file" 2>/dev/null || true
    
    return 0
}

# Check if image should be optimized
should_optimize_image() {
    local image_file="$1"
    local marker_file="${image_file}${MARKER_EXT}"
    
    # Always optimize if markers disabled
    [[ "$USE_MARKERS" != "true" ]] && return 0
    
    # Check if marker exists
    [[ ! -f "$marker_file" ]] && return 0
    
    # Validate marker isn't corrupted
    if ! grep -q "timestamp=" "$marker_file" 2>/dev/null; then
        rm -f "$marker_file"
        return 0
    fi
    
    # Image already optimized
    return 1
}

# Optimize single image with error handling
optimize_single_image() {
    local image_file="$1"
    local optimize_cmd="$2"
    
    # Check if should optimize
    if ! should_optimize_image "$image_file"; then
        echo "$(date): Skipping already optimized: $image_file" >> "$LOG_FILE"
        return 1
    fi
    
    # Create temp file for atomic operation
    local temp_file="${image_file}.tmp.$$"
    cp -p "$image_file" "$temp_file" || return 1
    
    # Run optimization on temp file
    if eval "$optimize_cmd \"$temp_file\"" 2>&1; then
        # Atomic replace
        mv -f "$temp_file" "$image_file"
        return 0
    else
        # Cleanup on failure
        rm -f "$temp_file"
        return 1
    fi
}

# Calculate optimization statistics
calculate_optimization_stats() {
    local start_time="$1"
    local processed="$2"
    local skipped="$3"
    
    local end_time=$(date +%s)
    local duration=$((end_time - start_time))
    local total=$((processed + skipped))
    local skip_rate=0
    
    if [[ $total -gt 0 ]]; then
        skip_rate=$(( (skipped * 100) / total ))
    fi
    
    cat <<EOF
Optimization Statistics:
- Duration: ${duration}s
- Total images found: $total
- Images processed: $processed
- Images skipped: $skipped
- Skip rate: ${skip_rate}%
- Time saved: ~$(( (skipped * 2) ))s
EOF
}

# Cleanup orphaned markers
cleanup_orphaned_markers() {
    local count=0
    find /data/uploads -name "*${MARKER_EXT}" -type f | \
    while read marker; do
        local image_file="${marker%${MARKER_EXT}}"
        if [[ ! -f "$image_file" ]]; then
            rm -f "$marker"
            ((count++))
            echo "$(date): Removed orphaned marker: $marker" >> "$LOG_FILE"
        fi
    done
    echo "$(date): Cleaned up $count orphaned markers" >> "$LOG_FILE"
}