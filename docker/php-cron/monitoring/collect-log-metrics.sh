#!/bin/sh
# Collect metrics about log files for monitoring

set -e

# Output format
OUTPUT_FORMAT="${1:-human}" # human or json

# Function to get human-readable size
human_size() {
    local size=$1
    if [ $size -gt 1073741824 ]; then
        echo "$(($size / 1073741824))G"
    elif [ $size -gt 1048576 ]; then
        echo "$(($size / 1048576))M"
    elif [ $size -gt 1024 ]; then
        echo "$(($size / 1024))K"
    else
        echo "${size}B"
    fi
}

# Collect metrics for a directory
collect_dir_metrics() {
    local dir=$1
    local label=$2
    
    if [ ! -d "$dir" ]; then
        return
    fi
    
    local total_size=0
    local file_count=0
    local largest_file=""
    local largest_size=0
    
    # Find all log files
    for file in $(find "$dir" -name "*.log" -type f 2>/dev/null); do
        if [ -f "$file" ]; then
            size=$(stat -c%s "$file" 2>/dev/null || stat -f%z "$file" 2>/dev/null || echo 0)
            total_size=$((total_size + size))
            file_count=$((file_count + 1))
            
            if [ $size -gt $largest_size ]; then
                largest_size=$size
                largest_file=$file
            fi
        fi
    done
    
    # Count rotated files
    rotated_count=$(find "$dir" -name "*.log-*" -type f 2>/dev/null | wc -l)
    
    if [ "$OUTPUT_FORMAT" = "json" ]; then
        echo "  {"
        echo "    \"directory\": \"$dir\","
        echo "    \"label\": \"$label\","
        echo "    \"total_size\": $total_size,"
        echo "    \"file_count\": $file_count,"
        echo "    \"rotated_count\": $rotated_count,"
        echo "    \"largest_file\": \"$largest_file\","
        echo "    \"largest_size\": $largest_size"
        echo "  },"
    else
        echo "=== $label ==="
        echo "Directory: $dir"
        echo "Active log files: $file_count"
        echo "Rotated files: $rotated_count"
        echo "Total size: $(human_size $total_size)"
        if [ -n "$largest_file" ]; then
            echo "Largest file: $(basename $largest_file) ($(human_size $largest_size))"
        fi
        echo
    fi
}

# Main execution
if [ "$OUTPUT_FORMAT" = "json" ]; then
    echo "{"
    echo "  \"timestamp\": \"$(date -Iseconds)\","
    echo "  \"directories\": ["
fi

collect_dir_metrics "/home/kerby/writercenter.ru/www/logs" "Application Logs"
collect_dir_metrics "/home/kerby/writercenter.ru/logs" "Service Logs"
collect_dir_metrics "/logs/sphinx" "Sphinx Logs"
collect_dir_metrics "/logs/image-optimizer" "Image Optimizer Logs"

if [ "$OUTPUT_FORMAT" = "json" ]; then
    echo "  ]"
    echo "}"
else
    # Overall disk usage
    echo "=== Overall Disk Usage ==="
    df -h /home/kerby/writercenter.ru 2>/dev/null || df -h .
fi