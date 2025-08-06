# Monitoring and Logging

This section covers comprehensive monitoring and logging strategies for all migrated services.

## Centralized Logging

### Option 1: Simple File-based Logging

All services are configured to write logs to the `./logs` directory:

```
logs/
├── notify_l.log          # PHP cron notification logs
├── hosting.log           # Hosting notification logs
├── update_act_rating.log # Rating update logs
├── cwh.log              # Writing statistics logs
├── image-optimizer/
│   └── image-optimization.log
└── backups/
    ├── mysql-backup.log
    └── file-backup.log
```

### Option 2: Loki + Promtail (Recommended for Production)

Add to your `docker-compose.yml`:

```yaml
  loki:
    image: grafana/loki:2.9.0
    ports:
      - "127.0.0.1:3100:3100"
    volumes:
      - ./monitoring/loki:/loki
    command: -config.file=/etc/loki/local-config.yaml
    restart: unless-stopped

  promtail:
    image: grafana/promtail:2.9.0
    volumes:
      - ./logs:/var/log/writercenter:ro
      - ./monitoring/promtail/config.yml:/etc/promtail/config.yml:ro
      - /var/run/docker.sock:/var/run/docker.sock:ro
    command: -config.file=/etc/promtail/config.yml
    restart: unless-stopped
```

#### Promtail Configuration (`monitoring/promtail/config.yml`)
```yaml
server:
  http_listen_port: 9080
  grpc_listen_port: 0

positions:
  filename: /tmp/positions.yaml

clients:
  - url: http://loki:3100/loki/api/v1/push

scrape_configs:
  - job_name: writercenter
    static_configs:
      - targets:
          - localhost
        labels:
          job: writercenter
          __path__: /var/log/writercenter/**/*.log
```

## Health Checks

### Global Health Check Script

Create `monitoring/healthcheck.sh`:

```bash
#!/bin/bash
# Overall system health check

SERVICES=("php-cron" "image-optimizer" "mysql-backup")
UNHEALTHY=0

echo "=== Мастерская писателей Services Health Check ==="
echo "Timestamp: $(date)"
echo ""

for service in "${SERVICES[@]}"; do
    STATUS=$(docker-compose ps --format json | jq -r ".[] | select(.Service == \"$service\") | .Health")
    
    if [ "$STATUS" == "healthy" ]; then
        echo "✓ $service: HEALTHY"
    else
        echo "✗ $service: UNHEALTHY (Status: $STATUS)"
        UNHEALTHY=$((UNHEALTHY + 1))
    fi
done

echo ""
echo "Summary: $UNHEALTHY unhealthy services"

if [ $UNHEALTHY -gt 0 ]; then
    exit 1
fi

exit 0
```

### Individual Service Health Checks

Each service has built-in health checks:

1. **PHP Cron**: Checks if cron daemon is running and logs are recent
2. **Image Optimizer**: Verifies optimization script runs successfully
3. **Sphinx**: Uses `searchd --status` command
4. **MySQL Backup**: Checks for recent backup files

## Monitoring with Prometheus + Grafana

### Add Monitoring Stack

```yaml
  prometheus:
    image: prom/prometheus:latest
    ports:
      - "127.0.0.1:9090:9090"
    volumes:
      - ./monitoring/prometheus/prometheus.yml:/etc/prometheus/prometheus.yml:ro
      - prometheus_data:/prometheus
    command:
      - '--config.file=/etc/prometheus/prometheus.yml'
      - '--storage.tsdb.path=/prometheus'
    restart: unless-stopped

  grafana:
    image: grafana/grafana:latest
    ports:
      - "127.0.0.1:3000:3000"
    volumes:
      - grafana_data:/var/lib/grafana
      - ./monitoring/grafana/dashboards:/etc/grafana/provisioning/dashboards:ro
      - ./monitoring/grafana/datasources:/etc/grafana/provisioning/datasources:ro
    environment:
      - GF_SECURITY_ADMIN_PASSWORD=admin
      - GF_USERS_ALLOW_SIGN_UP=false
    restart: unless-stopped

  cadvisor:
    image: gcr.io/cadvisor/cadvisor:latest
    ports:
      - "127.0.0.1:8080:8080"
    volumes:
      - /:/rootfs:ro
      - /var/run:/var/run:ro
      - /sys:/sys:ro
      - /var/lib/docker/:/var/lib/docker:ro
      - /dev/disk/:/dev/disk:ro
    privileged: true
    devices:
      - /dev/kmsg
    restart: unless-stopped

volumes:
  prometheus_data:
  grafana_data:
```

### Prometheus Configuration (`monitoring/prometheus/prometheus.yml`)
```yaml
global:
  scrape_interval: 15s

scrape_configs:
  - job_name: 'cadvisor'
    static_configs:
      - targets: ['cadvisor:8080']
  
  - job_name: 'node'
    static_configs:
      - targets: ['localhost:9100']
```

## Log Rotation

### Docker Native Log Rotation

Add to each service in `docker-compose.yml`:

```yaml
    logging:
      driver: "json-file"
      options:
        max-size: "10m"
        max-file: "3"
```

### Application Log Rotation

Create `monitoring/logrotate.conf`:

```
/logs/*.log {
    daily
    rotate 7
    compress
    missingok
    notifempty
    create 0644 1000 1000
    postrotate
        # Send SIGHUP to services if needed
        docker-compose kill -s HUP php-cron 2>/dev/null || true
    endscript
}

/logs/image-optimizer/*.log {
    daily
    rotate 7
    compress
    missingok
    notifempty
}

```

Run with cron:
```bash
0 0 * * * /usr/sbin/logrotate /path/to/monitoring/logrotate.conf
```

## Alerting

### Email Alerts Script

Create `monitoring/alert.sh`:

```bash
#!/bin/bash
# Send email alerts for service failures

RECIPIENT="admin@example.com"
SUBJECT="Мастерская писателей Service Alert"

# Run health check
OUTPUT=$(/path/to/monitoring/healthcheck.sh 2>&1)
EXITCODE=$?

if [ $EXITCODE -ne 0 ]; then
    echo "$OUTPUT" | mail -s "$SUBJECT" "$RECIPIENT"
fi
```

Add to crontab:
```bash
*/5 * * * * /path/to/monitoring/alert.sh
```

### Slack/Discord Webhook Alerts

```bash
#!/bin/bash
# Send alerts to Slack/Discord

WEBHOOK_URL="https://hooks.slack.com/services/YOUR/WEBHOOK/URL"

# Run health check
OUTPUT=$(/path/to/monitoring/healthcheck.sh 2>&1)
EXITCODE=$?

if [ $EXITCODE -ne 0 ]; then
    curl -X POST -H 'Content-type: application/json' \
        --data "{\"text\":\"Мастерская писателей Alert:\n\`\`\`$OUTPUT\`\`\`\"}" \
        "$WEBHOOK_URL"
fi
```

## Metrics to Monitor

### Key Performance Indicators

1. **PHP Cron Service**
   - Job execution frequency
   - Job completion time
   - Failed job count
   - Memory usage per job

2. **Image Optimizer**
   - Images processed per run
   - Optimization time
   - Space saved
   - CPU/Memory usage

3. **Sphinx Search**
   - Index size
   - Indexing duration
   - Query response time
   - Memory usage

4. **Backup Services**
   - Backup size
   - Backup duration
   - Success/failure rate
   - Storage usage

### Custom Metrics Collection

Create `monitoring/collect-metrics.sh`:

```bash
#!/bin/bash
# Collect custom metrics

METRICS_FILE="/logs/metrics.log"

# PHP Cron metrics
NOTIFY_COUNT=$(grep -c "Starting notification processing" /logs/notify_l.log 2>/dev/null || echo 0)

# Image optimization metrics
IMAGES_OPTIMIZED=$(grep -c "optimized" /logs/image-optimizer/image-optimization.log 2>/dev/null || echo 0)

# Backup metrics
BACKUP_SIZE=$(du -sh /backups/mysql/*.gz 2>/dev/null | tail -1 | awk '{print $1}')

echo "$(date),notify_jobs=$NOTIFY_COUNT,images_optimized=$IMAGES_OPTIMIZED,backup_size=$BACKUP_SIZE" >> "$METRICS_FILE"
```

## Dashboard Examples

### Grafana Dashboard Queries

1. **Container Resource Usage**
   ```promql
   rate(container_cpu_usage_seconds_total{name=~".*php-cron.*"}[5m])
   ```

2. **Memory Usage**
   ```promql
   container_memory_usage_bytes{name=~".*optimizer.*"} / 1024 / 1024
   ```

3. **Job Execution Rate**
   ```promql
   rate(writercenter_cron_executions_total[5m])
   ```

## Best Practices

1. **Centralize Logs**: Use Loki or ELK stack for production
2. **Set Up Alerts**: Don't just collect metrics, act on them
3. **Regular Reviews**: Weekly review of logs and metrics
4. **Automate Responses**: Script common fixes for known issues
5. **Document Incidents**: Keep runbooks updated
6. **Test Monitoring**: Regularly verify alerts work