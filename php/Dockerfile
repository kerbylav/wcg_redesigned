FROM php:7.0-fpm-alpine

# Build arguments for UID/GID (defaults to 1000)
ARG USER_UID=1000
ARG USER_GID=1000

# Change www-data user to specified UID/GID
RUN apk add --no-cache shadow && \
    usermod -u ${USER_UID} www-data && \
    groupmod -g ${USER_GID} www-data

# Install system dependencies
RUN apk add --no-cache \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    # Additional dependencies for missing extensions
    bzip2-dev \
    gmp-dev \
    icu-dev \
    libxml2-dev \
    libxslt-dev \
    postgresql-dev \
    sqlite-dev \
    libmcrypt-dev \
    gettext-dev \
    recode-dev \
    zlib-dev

# Configure GD extension
RUN docker-php-ext-configure gd \
    --with-freetype-dir=/usr/include/ \
    --with-jpeg-dir=/usr/include/ \
    --with-png-dir=/usr/include/

# Install core PHP extensions (without tidy for now)
RUN docker-php-ext-install -j$(nproc) \
    mysqli \
    pdo_mysql \
    pdo_pgsql \
    pdo_sqlite \
    pgsql \
    zip \
    gd \
    bcmath \
    bz2 \
    calendar \
    exif \
    gmp \
    intl \
    mbstring \
    mcrypt \
    gettext \
    recode \
    sockets \
    sysvmsg \
    sysvsem \
    sysvshm \
    shmop \
    xmlrpc \
    xsl \
    wddx \
    pcntl \
    posix \
    opcache

# Install tidy extension separately with workaround and keep runtime libraries
RUN apk add --no-cache tidyhtml-dev tidyhtml-libs \
    && ln -s /usr/include/tidybuffio.h /usr/include/buffio.h \
    && docker-php-ext-install tidy

# Install PECL extensions
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && pecl install redis-5.3.7 \
    && pecl install igbinary-3.0.0 \
    && pecl install msgpack-2.0.3 \
    && pecl install apcu-5.1.17 \
    && pecl install apcu_bc-1.0.5 \
    && pecl install xdebug-2.5.5 \
    && docker-php-ext-enable redis igbinary msgpack apcu xdebug \
    && apk del .build-deps

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install fcgi for health checks
RUN apk add --no-cache fcgi

# Create necessary directories with proper permissions
RUN mkdir -p /app/logs \
    && mkdir -p /app/tmp/uploads \
    && chown -R www-data:www-data /app/logs \
    && chown -R www-data:www-data /app/tmp \
    && chmod 755 /app/logs \
    && chmod 755 /app/tmp

# Set working directory
WORKDIR /app

# Copy entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Configure Xdebug 2 settings (for PHP 7.0 we use Xdebug 2.5.5)
RUN echo "xdebug.remote_enable=1" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.remote_autostart=0" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.remote_host=host.docker.internal" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.remote_port=9000" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.idekey=PHPSTORM" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.remote_log=/tmp/xdebug.log" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

# Disable Xdebug by default
RUN mv /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini.disabled

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]