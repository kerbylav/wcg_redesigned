# IP Access Restrictions

This document describes how to configure IP-based access restrictions for the Мастерская писателей application.

## Overview

Мастерская писателей supports IP-based access restrictions at the nginx level. When configured, only requests from whitelisted IP addresses will be allowed to access the site. All other requests will receive an access denied page.

## Configuration

IP restrictions are controlled through the `ALLOWED_IPS` environment variable in your `.env` file.

### Enable IP Restrictions

To restrict access to specific IP addresses, set the `ALLOWED_IPS` variable:

```env
# Single IP address
ALLOWED_IPS=192.168.1.100

# Multiple IP addresses (comma-separated)
ALLOWED_IPS=192.168.1.100,10.0.0.5,172.16.0.10

# IP addresses with CIDR blocks
ALLOWED_IPS=192.168.1.100,10.0.0.0/24,172.16.0.0/16

# Mix of individual IPs and CIDR blocks
ALLOWED_IPS=192.168.1.100,192.168.1.101,10.0.0.0/24
```

### Disable IP Restrictions

To allow access from all IP addresses (default behavior), leave the variable empty or remove it:

```env
# Allow all IPs (no restrictions)
ALLOWED_IPS=
```

## How It Works

1. When the nginx container starts, it reads the `ALLOWED_IPS` environment variable
2. The IP addresses are parsed and converted into nginx `allow` directives
3. If `ALLOWED_IPS` is set, all non-whitelisted IPs receive a `deny all` directive
4. Blocked requests receive a 403 Forbidden response with a custom access denied page
5. Real client IPs are detected using nginx's `real_ip` module, which handles:
   - Docker bridge network IPs
   - Reverse proxy headers (X-Forwarded-For)
   - Cloudflare proxy IPs (if applicable)

## Features

### Access Denied Page

When a request is blocked, users see a custom access denied page (`/access_denied.html`) that:
- Displays a user-friendly error message in Russian
- Shows the visitor's IP address
- Provides a professional, branded appearance
- Is self-contained with no external resource dependencies

### Health Check Endpoint

The `/healthcheck` endpoint is always accessible regardless of IP restrictions. This ensures that:
- Docker health checks continue to work
- Load balancers can monitor the service
- Monitoring systems remain functional

### Maintenance Mode Compatibility

IP restrictions work seamlessly with maintenance mode:
- IP restrictions are checked first
- Blocked IPs see the access denied page even during maintenance
- Allowed IPs see the maintenance page when maintenance mode is active

## Implementation Details

### nginx Configuration

The IP restrictions are implemented using nginx's `allow` and `deny` directives in the main server block. The configuration is generated dynamically at container startup.

### Real IP Detection

Мастерская писателей's nginx configuration includes comprehensive real IP detection to ensure IP restrictions work correctly even when:
- Running inside Docker containers
- Behind reverse proxies
- Behind Cloudflare or other CDNs

The configuration trusts the following IP ranges for `X-Forwarded-For` headers:
- Docker bridge networks (172.16.0.0/12)
- Private networks (10.0.0.0/8, 192.168.0.0/16)
- Cloudflare proxy IPs (automatically included)

This ensures the actual client IP is used for access control, not the proxy or Docker network IP.

### Generated Configuration Location

The IP restriction rules are written to `/etc/nginx/includes/ip-restrictions.conf` inside the nginx container.

Example generated configuration:
```nginx
# Auto-generated IP whitelist
# Generated at: Thu Jul 24 13:32:46 UTC 2025

# Processing allowed IPs...
allow 192.168.1.100;
allow 10.0.0.0/24;
deny all;
```

### Docker Integration

The implementation consists of:
1. Custom nginx Docker image with an entrypoint script
2. Environment variable passed through docker-compose
3. Dynamic configuration generation before nginx starts

## Applying Changes

After modifying the `ALLOWED_IPS` variable:

1. Save your `.env` file
2. Stop and recreate the nginx container:
   ```bash
   docker-compose down nginx
   docker-compose up -d nginx
   ```
3. The new IP restrictions will take effect immediately

**Important**: You must fully stop and recreate the nginx container for environment variable changes to take effect. Using only `docker-compose up -d` may not reload the configuration.

## Security Considerations

- IP-based restrictions provide a basic level of access control
- They should not be the only security measure
- Consider using them in combination with:
  - HTTPS/TLS encryption
  - Application-level authentication
  - VPN or SSH tunnels for sensitive environments
- Be aware that IP addresses can be spoofed in some scenarios
- For production use, consider implementing additional security layers

## Troubleshooting

### Check Current Configuration

To see the current IP restriction configuration:
```bash
docker-compose exec nginx cat /etc/nginx/includes/ip-restrictions.conf
```

### View nginx Logs

To check if IP restrictions are being applied:
```bash
docker-compose logs nginx
```

### Test Access

Test access from the nginx container itself:
```bash
# Should be blocked unless 127.0.0.1 is whitelisted
docker-compose exec nginx curl -I http://localhost/

# Health check should always work
docker-compose exec nginx curl -I http://localhost/healthcheck

# Test with X-Forwarded-For header (simulating proxy)
docker-compose exec nginx curl -I -H "X-Forwarded-For: YOUR_IP" http://localhost/
```

### Verify Real IP Detection

Check nginx access logs to confirm real IPs are being detected:
```bash
docker-compose exec nginx tail -f /var/log/nginx/*.access.log
```

The logs should show actual client IPs, not Docker network IPs like 172.x.x.x.

## Examples

### Development Environment

Allow only localhost and your development machine:
```env
ALLOWED_IPS=127.0.0.1,192.168.1.100
```

### Office Network

Allow an entire office subnet:
```env
ALLOWED_IPS=10.0.0.0/16
```

### Multiple Locations

Allow specific IPs from different locations:
```env
ALLOWED_IPS=203.0.113.10,198.51.100.25,192.0.2.15
```