FROM php:8.4-fpm-alpine

# Build arguments for UID/GID (defaults to 1000)
ARG USER_UID=1000
ARG USER_GID=1000

# Change www-data user to specified UID/GID
RUN apk add --no-cache shadow && \
    usermod -u ${USER_UID} www-data && \
    groupmod -g ${USER_GID} www-data

# Install all system dependencies in one layer
RUN apk add --no-cache \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    bzip2-dev \
    gmp-dev \
    icu-dev \
    libxml2-dev \
    libxslt-dev \
    postgresql-dev \
    sqlite-dev \
    gettext-dev \
    zlib-dev \
    libwebp-dev \
    oniguruma-dev \
    linux-headers \
    tidyhtml-dev \
    tidyhtml-libs \
    fcgi

# Configure GD extension
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg \
    --with-webp

# Install all PHP extensions in groups for better caching
# Group 1: Database extensions
RUN docker-php-ext-install -j$(nproc) \
    mysqli \
    pdo_mysql \
    pdo_pgsql \
    pdo_sqlite \
    pgsql

# Group 2: Image and compression extensions
RUN docker-php-ext-install -j$(nproc) \
    gd \
    zip \
    bz2 \
    exif

# Group 3: Internationalization and text processing
RUN docker-php-ext-install -j$(nproc) \
    intl \
    mbstring \
    gettext \
    bcmath \
    calendar

# Group 4: System and network extensions
RUN docker-php-ext-install -j$(nproc) \
    sockets \
    sysvmsg \
    sysvsem \
    sysvshm \
    shmop \
    pcntl \
    posix

# Group 5: XML and other extensions
RUN docker-php-ext-install -j$(nproc) \
    xsl \
    tidy \
    opcache \
    gmp

# Install PECL extensions (consolidate to reduce layers)
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS && \
    pecl install redis && \
    pecl install igbinary && \
    pecl install msgpack && \
    pecl install xdebug && \
    pecl install xmlrpc-beta && \
    docker-php-ext-enable redis igbinary msgpack xdebug xmlrpc && \
    apk del .build-deps

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set working directory
WORKDIR /app

# Copy entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Configure Xdebug 3 settings
RUN { \
        echo "xdebug.mode=debug"; \
        echo "xdebug.start_with_request=no"; \
        echo "xdebug.client_host=host.docker.internal"; \
        echo "xdebug.client_port=9003"; \
        echo "xdebug.idekey=PHPSTORM"; \
        echo "xdebug.log=/tmp/xdebug.log"; \
    } >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

# Disable Xdebug by default
RUN mv /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini.disabled

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]