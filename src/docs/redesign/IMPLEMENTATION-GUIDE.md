# Мастерская писателей Implementation Guide

## Introduction

This guide provides step-by-step instructions for implementing and deploying the redesigned Мастерская писателей platform. It covers local development setup, production deployment, and maintenance procedures.

---

## Prerequisites

### System Requirements

- **PHP**: 8.4 or higher
- **Node.js**: 18.x or higher
- **Composer**: 2.x
- **NPM**: 9.x or higher
- **Database**: SQLite 3.x or MySQL 8.x
- **Web Server**: Apache 2.4+ or Nginx 1.18+

### Required PHP Extensions

```bash
# Check PHP version and extensions
php -v
php -m

# Required extensions:
- BCMath
- Ctype
- cURL
- DOM
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PCRE
- PDO
- PDO_SQLITE or PDO_MYSQL
- Tokenizer
- XML
```

---

## Local Development Setup

### 1. Clone Repository

```bash
# Clone the repository
git clone [repository-url] wcg_redesigned
cd wcg_redesigned
```

### 2. Install Backend Dependencies

```bash
# Navigate to Laravel directory
cd src

# Install PHP dependencies
composer install

# If you encounter memory issues
COMPOSER_MEMORY_LIMIT=-1 composer install
```

### 3. Install Frontend Dependencies

```bash
# Still in src directory
npm install

# Or using yarn
yarn install
```

### 4. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit `.env` file with your settings:

```env
# Application
APP_NAME="Мастерская писателей"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database (SQLite)
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite

# Or MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=writercenter
DB_USERNAME=root
DB_PASSWORD=

# Cache & Session
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=database

# Mail (development)
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@writercenter.ru"
MAIL_FROM_NAME="${APP_NAME}"
```

### 5. Database Setup

```bash
# Create SQLite database
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed with sample data (optional)
php artisan db:seed
```

### 6. Build Frontend Assets

```bash
# Development build with hot reload
npm run dev

# Production build
npm run build
```

### 7. Start Development Server

```bash
# Start Laravel server
php artisan serve

# In another terminal, start Vite
npm run dev

# Access at http://localhost:8000
```

---

## Docker Development

### Using Docker Compose

```bash
# Navigate to project root
cd wcg_redesigned

# Copy docker override file
cp docker-compose.override.yml.example docker-compose.override.yml

# Start services
docker compose up -d

# Install dependencies in container
docker compose exec php composer install --working-dir=/app
docker compose exec php npm install --prefix=/app

# Run migrations
docker compose exec php php /app/artisan migrate

# Build assets
docker compose exec php npm run build --prefix=/app
```

### Docker Services

- **php**: PHP-FPM service (port 9000)
- **nginx**: Web server (port 80)
- **mysql**: Database (port 3306)
- **redis**: Cache/Queue (port 6379)
- **mailhog**: Email testing (port 8025)

---

## Production Deployment

### 1. Server Preparation

```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y \
    nginx \
    php8.4-fpm \
    php8.4-mysql \
    php8.4-mbstring \
    php8.4-xml \
    php8.4-bcmath \
    php8.4-curl \
    php8.4-gd \
    php8.4-intl \
    php8.4-zip \
    mysql-server \
    nodejs \
    npm \
    git \
    supervisor \
    certbot \
    python3-certbot-nginx
```

### 2. Clone and Setup

```bash
# Clone to web directory
cd /var/www
sudo git clone [repository-url] writercenter
sudo chown -R www-data:www-data writercenter
cd writercenter/src

# Install dependencies
sudo -u www-data composer install --no-dev --optimize-autoloader
sudo -u www-data npm ci --production
```

### 3. Environment Configuration

```bash
# Copy and edit production environment
sudo cp .env.production.example .env
sudo nano .env

# Set production values
APP_ENV=production
APP_DEBUG=false
APP_URL=https://writercenter.ru

# Generate key
sudo -u www-data php artisan key:generate
```

### 4. Database Setup

```bash
# Create MySQL database
mysql -u root -p
CREATE DATABASE writercenter CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'writercenter'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON writercenter.* TO 'writercenter'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Run migrations
sudo -u www-data php artisan migrate --force
```

### 5. Build and Optimize

```bash
# Build frontend assets
sudo -u www-data npm run build

# Optimize Laravel
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
sudo -u www-data php artisan icons:cache

# Create storage link
sudo -u www-data php artisan storage:link
```

### 6. Web Server Configuration

#### Nginx Configuration

Create `/etc/nginx/sites-available/writercenter`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name writercenter.ru www.writercenter.ru;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name writercenter.ru www.writercenter.ru;
    root /var/www/writercenter/src/public;

    ssl_certificate /etc/letsencrypt/live/writercenter.ru/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/writercenter.ru/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Cache static assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_types text/plain text/css text/xml text/javascript 
               application/json application/javascript application/xml+rss 
               application/rss+xml application/atom+xml image/svg+xml 
               text/x-js text/x-cross-domain-policy application/x-font-ttf 
               application/x-font-opentype application/vnd.ms-fontobject 
               image/x-icon;
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/writercenter /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 7. SSL Certificate

```bash
# Obtain SSL certificate
sudo certbot --nginx -d writercenter.ru -d www.writercenter.ru

# Auto-renewal
sudo certbot renew --dry-run
```

### 8. Queue Worker

Create `/etc/supervisor/conf.d/writercenter-worker.conf`:

```ini
[program:writercenter-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/writercenter/src/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/log/writercenter-worker.log
stopwaitsecs=3600
```

Start workers:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start writercenter-worker:*
```

### 9. Cron Jobs

Add to crontab:
```bash
sudo crontab -e -u www-data

# Add this line
* * * * * cd /var/www/writercenter/src && php artisan schedule:run >> /dev/null 2>&1
```

---

## Performance Optimization

### 1. PHP Optimization

Edit `/etc/php/8.4/fpm/php.ini`:

```ini
memory_limit = 256M
max_execution_time = 60
upload_max_filesize = 20M
post_max_size = 25M
max_input_vars = 5000

; OPcache settings
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
opcache.save_comments=1
opcache.fast_shutdown=1
```

### 2. MySQL Optimization

Edit `/etc/mysql/mysql.conf.d/mysqld.cnf`:

```ini
[mysqld]
# InnoDB settings
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
innodb_flush_method = O_DIRECT

# Query cache
query_cache_type = 1
query_cache_size = 128M
query_cache_limit = 2M

# Connections
max_connections = 200
```

### 3. Redis Cache

Install and configure Redis:

```bash
# Install Redis
sudo apt install redis-server

# Configure Laravel to use Redis
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# In config/database.php
'redis' => [
    'client' => 'phpredis',
    'default' => [
        'host' => '127.0.0.1',
        'password' => null,
        'port' => 6379,
        'database' => 0,
    ],
],
```

### 4. CDN Integration

Configure CDN for static assets:

```env
# In .env
ASSET_URL=https://cdn.writercenter.ru

# In config/app.php
'asset_url' => env('ASSET_URL', null),
```

---

## Monitoring & Maintenance

### 1. Application Monitoring

Install Laravel Telescope (development):

```bash
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

### 2. Error Tracking

Configure error tracking with Sentry:

```bash
composer require sentry/sentry-laravel
php artisan sentry:publish --dsn=your-dsn-here
```

### 3. Backup Strategy

Create backup script `/usr/local/bin/backup-writercenter.sh`:

```bash
#!/bin/bash
BACKUP_DIR="/backups/writercenter"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u writercenter -p writercenter | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Backup files
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/writercenter/src/storage

# Backup .env
cp /var/www/writercenter/src/.env $BACKUP_DIR/env_$DATE

# Keep only last 30 days
find $BACKUP_DIR -type f -mtime +30 -delete
```

Add to crontab:
```bash
0 2 * * * /usr/local/bin/backup-writercenter.sh
```

### 4. Update Procedure

```bash
# Put application in maintenance mode
php artisan down --message="Обновление системы" --retry=60

# Pull latest changes
git pull origin main

# Update dependencies
composer install --no-dev --optimize-autoloader
npm ci --production

# Run migrations
php artisan migrate --force

# Rebuild cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build assets
npm run build

# Bring application back online
php artisan up
```

---

## Troubleshooting

### Common Issues

#### 1. Permission Issues

```bash
# Fix permissions
sudo chown -R www-data:www-data /var/www/writercenter
sudo chmod -R 755 /var/www/writercenter
sudo chmod -R 775 /var/www/writercenter/src/storage
sudo chmod -R 775 /var/www/writercenter/src/bootstrap/cache
```

#### 2. 500 Internal Server Error

```bash
# Check logs
tail -f /var/www/writercenter/src/storage/logs/laravel.log
tail -f /var/log/nginx/error.log
tail -f /var/log/php8.4-fpm.log

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### 3. Database Connection Issues

```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check credentials in .env
# Verify MySQL is running
sudo systemctl status mysql
```

#### 4. Asset Loading Issues

```bash
# Rebuild assets
npm run build

# Create storage symlink
php artisan storage:link

# Clear browser cache
# Check ASSET_URL in .env
```

### Performance Issues

```bash
# Enable query logging
DB::enableQueryLog();
// Run operations
dd(DB::getQueryLog());

# Use Laravel Debugbar
composer require barryvdh/laravel-debugbar --dev

# Monitor with htop
htop

# Check slow queries
sudo mysqldumpslow -s t /var/log/mysql/slow-query.log
```

---

## Security Checklist

- [ ] Set `APP_DEBUG=false` in production
- [ ] Use HTTPS with valid SSL certificate
- [ ] Configure CORS properly
- [ ] Set secure session configuration
- [ ] Enable CSRF protection
- [ ] Implement rate limiting
- [ ] Regular security updates
- [ ] Secure file uploads
- [ ] SQL injection prevention
- [ ] XSS protection headers

---

## Support & Resources

### Documentation
- [Laravel Documentation](https://laravel.com/docs)
- [TailwindCSS v4 Docs](https://tailwindcss.com/docs)
- [Livewire Documentation](https://livewire.laravel.com/docs)
- [Alpine.js Documentation](https://alpinejs.dev)

### Community
- Мастерская писателей Support: support@writercenter.ru
- GitHub Issues: [repository-url]/issues
- Discord Server: [invite-link]

---

*Last Updated: January 2024*