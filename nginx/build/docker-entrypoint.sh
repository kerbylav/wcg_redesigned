#!/bin/sh
set -e

# Configuration
ALLOWED_IPS=${ALLOWED_IPS:-""}
NGINX_INCLUDES_DIR="/etc/nginx/includes"

# Create includes directory
mkdir -p "$NGINX_INCLUDES_DIR"

# Function to generate IP allow directives
generate_ip_restrictions() {
    local output_file="$1"
    
    {
        echo "# Auto-generated IP whitelist"
        echo "# Generated at: $(date)"
        echo ""
        
        if [ -z "$ALLOWED_IPS" ]; then
            echo "# No IP restrictions - allowing all"
            echo "# To restrict access, set ALLOWED_IPS environment variable"
        else
            echo "# Processing allowed IPs..."
            
            # Convert comma-separated IPs to individual allow directives
            echo "$ALLOWED_IPS" | tr ',' '\n' | while read -r ip; do
                # Trim whitespace
                ip=$(echo "$ip" | sed 's/^[[:space:]]*//;s/[[:space:]]*$//')
                
                if [ -n "$ip" ]; then
                    echo "allow $ip;"
                fi
            done
            
            # Deny all others
            echo "deny all;"
        fi
    } > "$output_file"
    
    echo "Generated IP restrictions file at: $output_file"
    cat "$output_file"
}

# Generate the IP restrictions file
generate_ip_restrictions "$NGINX_INCLUDES_DIR/ip-restrictions.conf"

# Extract SERVER_NAME from APP_URL if needed
if [ -n "$APP_URL" ]; then
    export SERVER_NAME=$(echo "$APP_URL" | sed 's|https://||' | sed 's|http://||' | sed 's|/.*||')
fi

# Process the nginx configuration template with envsubst
if [ -f /etc/nginx/conf.d/default.conf.template ]; then
    envsubst '$SERVER_NAME' < /etc/nginx/conf.d/default.conf.template > /etc/nginx/conf.d/default.conf
    echo "Processed nginx configuration template"
fi

# Verify nginx configuration before starting
nginx -t || {
    echo "Nginx configuration test failed!"
    exit 1
}

# Execute nginx directly (not the original entrypoint which might do envsubst again)
exec nginx -g 'daemon off;'