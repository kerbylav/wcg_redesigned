#!/bin/sh
set -e

# Check if XDEBUG_ENABLED environment variable is set to true
if [ "${XDEBUG_ENABLED}" = "true" ] || [ "${XDEBUG_ENABLED}" = "1" ]; then
    # Enable Xdebug by moving the configuration file to the correct location
    if [ -f /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini.disabled ]; then
        mv /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini.disabled /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini
        echo "Xdebug enabled"
    fi
else
    # Disable Xdebug by moving the configuration file away
    if [ -f /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini ]; then
        mv /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini.disabled
        echo "Xdebug disabled"
    fi
fi

# Execute the original command
exec "$@"