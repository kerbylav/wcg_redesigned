FROM alpine:3.18

# Build arguments for UID/GID (defaults to 1000)
ARG USER_UID=1000
ARG USER_GID=1000

# Create user with specified UID/GID
RUN addgroup -g ${USER_GID} optimizer && \
    adduser -u ${USER_UID} -G optimizer -s /bin/sh -D optimizer

# Install image optimization tools
RUN apk add --no-cache \
    bash \
    jpegoptim \
    optipng \
    pngquant \
    gifsicle \
    imagemagick \
    findutils \
    # For nice/ionice resource management
    util-linux \
    coreutils

# Create necessary directories
RUN mkdir -p /var/log/cron /scripts && \
    chown -R optimizer:optimizer /var/log/cron

# Copy optimization scripts
COPY optimize.sh /scripts/
COPY optimization-lib.sh /scripts/
COPY migrate-existing.sh /scripts/
COPY monitor-optimization.sh /scripts/
RUN chmod +x /scripts/*.sh

# Copy crontab template
COPY crontab /etc/crontabs/optimizer
RUN chmod 0644 /etc/crontabs/optimizer

# Copy entrypoint
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Copy healthcheck script
COPY healthcheck.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/healthcheck.sh

WORKDIR /data

# Note: Running as root to manage cron, but optimization script runs as optimizer user
ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]