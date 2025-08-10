# Uni2Work Production Deployment Guide

This guide provides comprehensive instructions for deploying the Uni2Work platform to production, including all the recommended next steps from the audit report.

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Production Environment Setup](#production-environment-setup)
3. [Monitoring and Alerting](#monitoring-and-alerting)
4. [Backup Strategies](#backup-strategies)
5. [CI/CD Pipeline](#cicd-pipeline)
6. [Performance Testing](#performance-testing)
7. [Security Testing](#security-testing)
8. [Load Testing](#load-testing)
9. [User Acceptance Testing](#user-acceptance-testing)
10. [Deployment Process](#deployment-process)
11. [Post-Deployment Verification](#post-deployment-verification)
12. [Maintenance and Monitoring](#maintenance-and-monitoring)

## Prerequisites

### System Requirements

- **Server**: Ubuntu 20.04 LTS or higher
- **PHP**: 8.2 or higher
- **MySQL**: 8.0 or higher
- **Redis**: 6.0 or higher
- **Nginx**: 1.18 or higher
- **Node.js**: 18 or higher
- **Composer**: 2.0 or higher

### Required Services

- **Web Server**: Nginx with PHP-FPM
- **Database**: MySQL with proper indexing
- **Cache**: Redis for sessions and caching
- **File Storage**: AWS S3 or similar
- **Email Service**: Mailgun, SendGrid, or similar
- **SSL Certificate**: Let's Encrypt or commercial certificate

## Production Environment Setup

### 1. Server Configuration

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y nginx mysql-server redis-server php8.2-fpm php8.2-mysql php8.2-redis php8.2-xml php8.2-mbstring php8.2-curl php8.2-gd php8.2-zip php8.2-bcmath php8.2-intl php8.2-soap php8.2-opcache

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 2. Application Directory Setup

```bash
# Create application directory
sudo mkdir -p /var/www/uni2work
sudo chown -R $USER:$USER /var/www/uni2work

# Clone repository
cd /var/www/uni2work
git clone https://github.com/your-username/uni2work.git .

# Set proper permissions
sudo chown -R www-data:www-data /var/www/uni2work
sudo chmod -R 755 /var/www/uni2work
sudo chmod -R 775 storage bootstrap/cache
```

### 3. Environment Configuration

```bash
# Copy production environment file
cp deploy/production.env .env

# Generate application key
php artisan key:generate

# Configure environment variables
nano .env
```

**Key Environment Variables to Configure:**

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_HOST=127.0.0.1
DB_DATABASE=uni2work_production
DB_USERNAME=uni2work_user
DB_PASSWORD=secure-production-password

# Cache and Session
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_USERNAME=your-mailgun-username
MAIL_PASSWORD=your-mailgun-password

# AWS S3
AWS_ACCESS_KEY_ID=your-aws-access-key
AWS_SECRET_ACCESS_KEY=your-aws-secret-key
AWS_BUCKET=uni2work-production

# Security
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=strict
```

### 4. Database Setup

```bash
# Create database and user
mysql -u root -p
```

```sql
CREATE DATABASE uni2work_production;
CREATE USER 'uni2work_user'@'localhost' IDENTIFIED BY 'secure-production-password';
GRANT ALL PRIVILEGES ON uni2work_production.* TO 'uni2work_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

```bash
# Run migrations
php artisan migrate --force

# Seed production data
php artisan db:seed --class=ProductionSeeder
```

### 5. Nginx Configuration

Create `/etc/nginx/sites-available/uni2work`:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name your-domain.com;

    ssl_certificate /etc/letsencrypt/live/your-domain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain.com/privkey.pem;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    root /var/www/uni2work/public;
    index index.php index.html index.htm;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_proxied expired no-cache no-store private must-revalidate auth;
    gzip_types text/plain text/css text/xml text/javascript application/x-javascript application/xml+rss;
}
```

```bash
# Enable site
sudo ln -s /etc/nginx/sites-available/uni2work /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

## Monitoring and Alerting

### 1. Monitoring Service Setup

The application includes a comprehensive monitoring service (`app/Services/MonitoringService.php`) that tracks:

- System health (database, cache, memory)
- Performance metrics
- Security events
- Business metrics

### 2. Health Check Endpoint

Access the health check at: `https://your-domain.com/api/system/health`

### 3. Alert Configuration

Configure alerts in `config/monitoring.php`:

```php
'alerts' => [
    'enabled' => true,
    'email' => [
        'enabled' => true,
        'recipients' => ['admin@your-domain.com'],
    ],
    'slack' => [
        'enabled' => true,
        'webhook_url' => 'your-slack-webhook-url',
    ],
],
```

### 4. External Monitoring Services

Consider integrating with:

- **Uptime Monitoring**: Pingdom, UptimeRobot
- **Error Tracking**: Sentry, Bugsnag
- **APM**: New Relic, DataDog

## Backup Strategies

### 1. Automated Database Backups

The application includes a backup command (`app/Console/Commands/BackupDatabase.php`):

```bash
# Run manual backup
php artisan backup:database

# Schedule automated backups (add to crontab)
0 2 * * * cd /var/www/uni2work && php artisan backup:database >> /var/log/uni2work/backup.log 2>&1
```

### 2. File System Backups

```bash
# Create backup script
sudo nano /usr/local/bin/backup-uni2work.sh
```

```bash
#!/bin/bash
BACKUP_DIR="/var/backups/uni2work"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup application files
tar -czf $BACKUP_DIR/app_$DATE.tar.gz /var/www/uni2work

# Backup database
mysqldump -u uni2work_user -p uni2work_production | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Upload to S3 (if configured)
aws s3 cp $BACKUP_DIR/app_$DATE.tar.gz s3://your-backup-bucket/
aws s3 cp $BACKUP_DIR/db_$DATE.sql.gz s3://your-backup-bucket/

# Cleanup old backups (keep 30 days)
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete
find $BACKUP_DIR -name "*.sql.gz" -mtime +30 -delete
```

```bash
# Make executable and schedule
sudo chmod +x /usr/local/bin/backup-uni2work.sh
sudo crontab -e
# Add: 0 3 * * * /usr/local/bin/backup-uni2work.sh
```

## CI/CD Pipeline

### 1. GitHub Actions Configuration

The project includes a comprehensive CI/CD pipeline (`.github/workflows/deploy.yml`) that:

- Runs automated tests
- Performs security scans
- Deploys to production
- Includes rollback capabilities

### 2. Required Secrets

Configure these secrets in your GitHub repository:

- `HOST`: Production server IP
- `USERNAME`: SSH username
- `SSH_KEY`: Private SSH key

### 3. Deployment Process

The pipeline automatically:

1. Runs unit and feature tests
2. Performs security audits
3. Builds production assets
4. Deploys to production server
5. Runs health checks
6. Sends deployment notifications

## Performance Testing

### 1. Running Performance Tests

```bash
# Run all performance tests
php artisan test --testsuite=Performance

# Run specific performance test
php artisan test tests/Performance/PerformanceTest.php
```

### 2. Performance Benchmarks

The performance tests validate:

- Database query performance (< 100ms for complex queries)
- API response times (< 200ms)
- Cache performance (< 1ms per operation)
- Memory usage (< 50MB increase under load)
- Concurrent user handling (10+ requests/second)

### 3. Load Testing

```bash
# Run load tests
php artisan test --testsuite=Load

# Monitor system resources during load testing
htop
iotop
```

## Security Testing

### 1. Running Security Tests

```bash
# Run all security tests
php artisan test --testsuite=Security

# Run specific security test
php artisan test tests/Security/SecurityTest.php
```

### 2. Security Validations

The security tests verify:

- SQL injection prevention
- XSS protection
- CSRF protection
- Authentication bypass prevention
- Authorization controls
- Rate limiting
- File upload security
- Input validation
- Directory traversal prevention

### 3. Security Scanning

```bash
# Run composer security audit
composer audit

# Run PHP CS Fixer
vendor/bin/php-cs-fixer fix --dry-run --diff
```

## Load Testing

### 1. Running Load Tests

```bash
# Run load tests
php artisan test --testsuite=Load
```

### 2. Load Test Scenarios

The load tests simulate:

- Normal load (100 concurrent users)
- High load (500 concurrent users)
- Database performance under load
- Memory usage under load
- Concurrent registrations
- Job search under load
- File upload under load

### 3. Performance Monitoring

Monitor these metrics during load testing:

- Response times
- Error rates
- Memory usage
- CPU usage
- Database connections
- Cache hit rates

## User Acceptance Testing

### 1. Running UAT

```bash
# Run user acceptance tests
php artisan test --testsuite=Acceptance
```

### 2. UAT Scenarios

The UAT covers:

- Complete student registration workflow
- Complete employer registration workflow
- Job application workflow
- AI job matching functionality
- Skill assessment workflow
- Notification system
- Chat functionality
- Calendar integration
- Data export functionality
- System health monitoring

### 3. Business Requirements Validation

UAT validates that all business requirements are met:

- User registration and authentication
- Profile management
- Job posting and application
- AI-powered matching
- Communication features
- Data export capabilities
- System monitoring

## Deployment Process

### 1. Automated Deployment

Use the provided deployment script:

```bash
# Make deployment script executable
chmod +x deploy/deploy.sh

# Run deployment
./deploy/deploy.sh

# Run deployment with tests
./deploy/deploy.sh --run-tests

# Run deployment with cache warming
./deploy/deploy.sh --warm-cache
```

### 2. Manual Deployment Steps

If manual deployment is needed:

```bash
# 1. Pull latest changes
git pull origin main

# 2. Install dependencies
composer install --no-dev --optimize-autoloader
npm ci --production
npm run build

# 3. Run migrations
php artisan migrate --force

# 4. Clear and cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Set permissions
sudo chown -R www-data:www-data /var/www/uni2work
sudo chmod -R 755 /var/www/uni2work
sudo chmod -R 775 storage bootstrap/cache

# 6. Restart services
sudo systemctl reload php8.2-fpm
sudo systemctl reload nginx
```

## Post-Deployment Verification

### 1. Health Checks

```bash
# Check application health
curl -I https://your-domain.com/api/system/health

# Check database connection
php artisan tinker
DB::connection()->getPdo();
exit

# Check cache connection
php artisan tinker
Cache::put('test', 'value', 1);
echo Cache::get('test');
exit
```

### 2. Performance Verification

```bash
# Run performance tests
php artisan test --testsuite=Performance

# Check response times
curl -w "@curl-format.txt" -o /dev/null -s "https://your-domain.com/api/student/dashboard"
```

### 3. Security Verification

```bash
# Run security tests
php artisan test --testsuite=Security

# Check SSL configuration
curl -I https://your-domain.com
```

## Maintenance and Monitoring

### 1. Regular Maintenance Tasks

```bash
# Daily tasks (add to crontab)
0 2 * * * cd /var/www/uni2work && php artisan backup:database
0 3 * * * cd /var/www/uni2work && php artisan queue:work --timeout=60 --tries=3

# Weekly tasks
0 4 * * 0 cd /var/www/uni2work && php artisan cache:clear
0 5 * * 0 cd /var/www/uni2work && php artisan config:cache
```

### 2. Monitoring Dashboard

Access the monitoring dashboard at: `https://your-domain.com/admin/monitoring`

### 3. Log Monitoring

```bash
# Monitor application logs
tail -f /var/www/uni2work/storage/logs/laravel.log

# Monitor nginx logs
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log

# Monitor system logs
journalctl -u nginx -f
journalctl -u php8.2-fpm -f
```

### 4. Performance Monitoring

```bash
# Monitor system resources
htop
iotop
df -h
free -h

# Monitor database performance
mysql -u root -p -e "SHOW PROCESSLIST;"
mysql -u root -p -e "SHOW STATUS LIKE 'Slow_queries';"
```

## Troubleshooting

### Common Issues

1. **Permission Errors**
   ```bash
   sudo chown -R www-data:www-data /var/www/uni2work
   sudo chmod -R 775 storage bootstrap/cache
   ```

2. **Database Connection Issues**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

3. **Cache Issues**
   ```bash
   php artisan cache:clear
   redis-cli flushall
   ```

4. **Queue Issues**
   ```bash
   php artisan queue:restart
   php artisan queue:work --timeout=60
   ```

### Emergency Procedures

1. **Rollback Deployment**
   ```bash
   cd /var/www/uni2work
   git reset --hard HEAD~1
   php artisan migrate:rollback
   sudo systemctl reload php8.2-fpm
   sudo systemctl reload nginx
   ```

2. **Enable Maintenance Mode**
   ```bash
   php artisan down --message="Scheduled maintenance" --retry=60
   ```

3. **Disable Maintenance Mode**
   ```bash
   php artisan up
   ```

## Conclusion

This production deployment guide provides a comprehensive approach to deploying and maintaining the Uni2Work platform. Follow these steps carefully to ensure a secure, performant, and reliable production environment.

For additional support or questions, refer to the application documentation or contact the development team.
