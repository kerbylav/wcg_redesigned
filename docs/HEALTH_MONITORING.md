# Docker Health Monitoring Implementation

This document summarizes the comprehensive health monitoring implemented for all services in the Мастерская писателей Docker Compose stack.

## Overview

Each service now has proper health checks that verify not just that the container is running, but that the service is actually functional and ready to handle requests.

## Health Check Implementations

### 1. PHP-FPM Service
- **Method**: Uses FastCGI to ping the PHP-FPM status endpoint
- **Test**: `cgi-fcgi` connects to PHP-FPM on port 9000 and verifies the ping/pong response
- **Configuration**: Enabled via `pm.status_path` and `ping.path` in PHP-FPM config
- **Requirements**: Added `fcgi` package to PHP Dockerfile

### 2. PHP Worker Service
- **Method**: Custom health check script that verifies:
  - Worker process is running
  - Redis connectivity is available
- **Script**: `/usr/local/bin/worker-health-check`
- **Purpose**: Ensures background task processing is operational

### 3. Nginx Service
- **Method**: HTTP request to localhost
- **Test**: Uses `curl` to verify web server is responding
- **Note**: Curl is included in the official Nginx image

### 4. MySQL Service
- **Method**: SQL query execution
- **Test**: Executes `SELECT 1` query using MySQL credentials
- **Important**: Uses explicit 127.0.0.1 host to avoid temporary bootstrap server
- **Start Period**: 40s to allow for initialization

### 5. Redis Service
- **Method**: Redis CLI ping command
- **Test**: Verifies "PONG" response from `redis-cli ping`
- **Interval**: 10s for faster detection of issues

### 6. MailHog Service
- **Method**: HTTP API endpoint check
- **Test**: Uses `wget` to verify the API is accessible
- **Endpoint**: `/api/v2/messages`

### 7. Memcached Service
- **Method**: TCP port check
- **Test**: Uses `netcat` to verify port 11211 is open
- **Custom Image**: Created Alpine-based Dockerfile with netcat installed

## Resource Limits and Restart Policies

### Restart Policies
All services include `restart: unless-stopped` for automatic recovery in the main `docker-compose.yml`.

### Resource Limits
Resource limits have been moved to a separate production configuration file for better flexibility:
- **Development**: The main `docker-compose.yml` has no resource constraints, allowing full system resources
- **Production**: Use `docker-compose.prod.yml` to apply resource limits

To run with production resource limits:
```bash
# Copy the example file and adjust as needed
cp docker-compose.prod.yml.example docker-compose.prod.yml

# Run with both files
docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

### Recommended Production Resource Allocations:
- **PHP-FPM**: 1 CPU, 512MB memory (limit), 128MB reserved
- **PHP Worker**: 0.5 CPU, 256MB memory (limit), 64MB reserved
- **Nginx**: 0.5 CPU, 256MB memory (limit), 64MB reserved
- **MySQL**: 2 CPUs, 1GB memory (limit), 512MB reserved
- **Redis**: 0.5 CPU, 256MB memory (limit), 64MB reserved
- **MailHog**: 0.25 CPU, 128MB memory (limit), 32MB reserved
- **Memcached**: 0.25 CPU, 256MB memory (limit), 128MB reserved

Note: The production configuration uses standard docker-compose resource syntax (`mem_limit`, `cpus`, `mem_reservation`) which works without Docker Swarm mode.

## Service Dependencies

Services now use health-based dependencies with `condition: service_healthy`, ensuring:
- Services wait for their dependencies to be truly ready
- Proper startup order is maintained
- Reduced startup failures

## Testing Health Checks

To verify all health checks are working:

```bash
# View health status of all services
docker-compose ps

# Check detailed health status of a specific service
docker inspect writercenter_php_1 --format='{{json .State.Health}}'

# Watch health check logs
docker-compose logs -f

# Force a health check
docker exec writercenter_php_1 /bin/sh -c "SCRIPT_NAME=/ping SCRIPT_FILENAME=/ping REQUEST_METHOD=GET cgi-fcgi -bind -connect 127.0.0.1:9000"
```

## Benefits

1. **Automatic Recovery**: Unhealthy containers are automatically restarted
2. **Better Orchestration**: Services wait for dependencies to be healthy
3. **Early Problem Detection**: Issues are caught before they impact users
4. **Flexible Resource Management**: Development runs unconstrained, production applies limits
5. **Production Ready**: Follows Docker best practices for monitoring
6. **Separation of Concerns**: Core functionality separate from environment-specific settings

## Production Deployment Guide

### Basic Production Setup

1. **Prepare the production configuration:**
   ```bash
   # Copy and customize the production config
   cp docker-compose.prod.yml.example docker-compose.prod.yml
   
   # Edit resource limits based on your server capacity
   nano docker-compose.prod.yml
   ```

2. **Deploy with production settings:**
   ```bash
   # Start services with production limits
   docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d
   
   # View combined configuration
   docker-compose -f docker-compose.yml -f docker-compose.prod.yml config
   ```

3. **Monitor health status:**
   ```bash
   # Check all services health
   docker-compose ps
   
   # Watch real-time health checks
   watch docker-compose ps
   
   # View detailed health info
   docker inspect $(docker-compose ps -q) --format='{{.Name}}: {{.State.Health.Status}}'
   ```

### Advanced Production Considerations

1. **Multiple Environment Files:**
   ```bash
   # Create environment-specific overrides
   docker-compose.staging.yml
   docker-compose.prod.yml
   docker-compose.monitoring.yml
   
   # Combine as needed
   docker-compose -f docker-compose.yml \
                  -f docker-compose.prod.yml \
                  -f docker-compose.monitoring.yml up -d
   ```

2. **Resource Tuning:**
   - Monitor actual resource usage: `docker stats`
   - Adjust limits in `docker-compose.prod.yml` based on metrics
   - Use `mem_reservation` for guaranteed memory
   - Set `oom_score_adj` to prioritize critical services

3. **Health Check Tuning:**
   - Increase intervals in production to reduce overhead
   - Adjust timeouts based on expected load
   - Monitor health check performance impact

## Notes

- Health check intervals are balanced between quick detection and avoiding overhead
- Start periods allow services time to initialize before health checks begin
- All health checks use appropriate timeouts to prevent hanging
- The implementation follows researched best practices for each service type
- Production deployment uses standard docker-compose syntax (not swarm-specific)