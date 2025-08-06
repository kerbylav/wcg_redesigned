# Maintenance Mode

Мастерская писателей includes a simple file-based maintenance mode that can be activated by creating a `maintenance.html` file in the application root directory.

## How It Works

When nginx detects a `maintenance.html` file in `/src/www/`, it:

1. **Blocks all requests** - Returns 503 Service Unavailable for all URLs
2. **Shows maintenance page** - Serves the `maintenance.html` content
3. **Preserves healthcheck** - The `/healthcheck` endpoint continues working for monitoring
4. **Blocks all assets** - CSS, JS, images, and other static files return 503

## Activating Maintenance Mode

### Method 1: Using Docker Exec
```bash
# Copy the example maintenance page
docker-compose exec php cp maintenance.html.example maintenance.html

# Or create a custom maintenance page
docker-compose exec php bash -c 'echo "<h1>Maintenance in progress</h1>" > maintenance.html'
```

### Method 2: Direct File Creation
```bash
# Copy the example
cp src/www/maintenance.html.example src/www/maintenance.html

# Or create custom
echo "<h1>Site under maintenance</h1>" > src/www/maintenance.html
```

## Deactivating Maintenance Mode

Simply remove the maintenance.html file:

```bash
# Via Docker
docker-compose exec php rm maintenance.html

# Or directly
rm src/www/maintenance.html
```

## Customizing the Maintenance Page

An example maintenance page is provided at `src/www/maintenance.html.example` (in the Мастерская писателей application repository). You can:

1. Copy and modify the example:
   ```bash
   cp src/www/maintenance.html.example src/www/maintenance.html
   # Edit the file as needed
   ```

2. Create your own HTML page with inline CSS (external assets won't load)

3. Include important information:
   - Estimated downtime
   - Contact information
   - Social media links for updates

## Important Notes

### No External Resources
During maintenance mode, **all static assets are blocked**. Your maintenance page must:
- Use inline CSS (no external stylesheets)
- Use inline JavaScript if needed (no external scripts)
- Use data URIs for images or no images at all

### Health Monitoring
The `/healthcheck` endpoint remains available during maintenance mode, allowing:
- Docker health checks to continue working
- External monitoring systems to detect the service is running
- Load balancers to keep the container in rotation

### Response Codes
- All blocked requests return `503 Service Unavailable`
- The healthcheck endpoint returns `200 OK`
- The maintenance page itself is served with a `503` status

## Example Maintenance Page

```html
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Технические работы - Мастерская писателей</title>
    <style>
        /* All styles must be inline */
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .maintenance-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
        }
    </style>
</head>
<body>
    <div class="maintenance-box">
        <h1>Технические работы</h1>
        <p>Мы обновляем Мастерская писателей. Сайт вернется к работе в ближайшее время.</p>
        <p>Следите за обновлениями в <a href="https://vk.com/writercenter">VK</a></p>
    </div>
</body>
</html>
```

## Migration Checklist

When performing system migrations or major updates:

1. **Create maintenance page** before starting work
2. **Verify it's active** by visiting the site
3. **Check healthcheck** still responds: `curl http://site.com/healthcheck`
4. **Perform migration** tasks
5. **Remove maintenance page** when complete
6. **Verify site is back** to normal operation

## Troubleshooting

### Maintenance page not showing
- Check file exists: `ls -la src/www/maintenance.html`
- Verify nginx reloaded: `docker-compose restart nginx`
- Check nginx logs: `docker-compose logs nginx`

### Healthcheck failing
- Ensure `/healthcheck` location is defined in nginx config
- Check nginx is running: `docker-compose ps nginx`
- Test directly: `docker-compose exec nginx curl -f http://localhost/healthcheck`

### Can't remove maintenance mode
- Check file permissions: `ls -la src/www/maintenance.html`
- Remove with sudo if needed: `sudo rm src/www/maintenance.html`
- Restart nginx after removal: `docker-compose restart nginx`