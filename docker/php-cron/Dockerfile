# Use the php service as base image via additional_contexts
# This dynamically references the php service image regardless of project name
FROM php_base

# Switch to root to install cron
USER root

# Install cron daemon and logrotate
RUN apk add --no-cache dcron logrotate

# Create directories for cron and logrotate
RUN mkdir -p /var/log/cron /var/run /var/lib/logrotate

# Crontab will be mounted at runtime via docker-compose
# The entrypoint script will copy it to the correct location with proper permissions

# Copy system crontab (includes healthcheck) for root
COPY system-crontab /etc/crontabs/root
RUN chmod 0644 /etc/crontabs/root && chown root:root /etc/crontabs/root

# Copy logrotate configuration files
COPY logrotate/* /etc/logrotate.d/
RUN chmod 0644 /etc/logrotate.d/writercenter* && chown root:root /etc/logrotate.d/writercenter*

# Copy entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Copy health check script
COPY healthcheck.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/healthcheck.sh

# Copy monitoring scripts
COPY monitoring/*.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/monitor-logrotate.sh \
    /usr/local/bin/collect-log-metrics.sh \
    /usr/local/bin/check-permissions.sh

# Ensure proper permissions for www-data
RUN chown -R www-data:www-data /var/log/cron

# Health check
HEALTHCHECK --interval=30s --timeout=3s --start-period=90s --retries=3 \
  CMD /usr/local/bin/healthcheck.sh || exit 1

# Stay as root to run crond (cron jobs will run as www-data)
# USER www-data

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]