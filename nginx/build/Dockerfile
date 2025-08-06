FROM nginx:latest

# Build arguments for UID/GID (defaults to 1000)
ARG USER_UID=1000
ARG USER_GID=1000

# Install passwd package for usermod/groupmod (Debian/Ubuntu)
RUN apt-get update && \
    apt-get install -y passwd && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# Change nginx user to specified UID/GID
RUN usermod -u ${USER_UID} nginx && \
    groupmod -g ${USER_GID} nginx && \
    find / -user 101 -exec chown nginx {} \; 2>/dev/null || true && \
    find / -group 101 -exec chgrp nginx {} \; 2>/dev/null || true

# Nginx will run as nginx user (now with UID 1000)

# Copy custom entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/custom-entrypoint.sh
RUN chmod +x /usr/local/bin/custom-entrypoint.sh

# Set custom entrypoint
ENTRYPOINT ["/usr/local/bin/custom-entrypoint.sh"]
CMD ["nginx", "-g", "daemon off;"]