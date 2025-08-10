#!/bin/bash

# Uni2Work Production Deployment Script
# This script automates the deployment process for the Uni2Work platform

set -e  # Exit on any error

# Configuration
APP_NAME="uni2work"
APP_DIR="/var/www/${APP_NAME}"
BACKUP_DIR="/var/backups/${APP_NAME}"
LOG_FILE="/var/log/${APP_NAME}/deploy.log"
DEPLOY_USER="www-data"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Logging function
log() {
    echo -e "${GREEN}[$(date +'%Y-%m-%d %H:%M:%S')] $1${NC}" | tee -a "$LOG_FILE"
}

error() {
    echo -e "${RED}[$(date +'%Y-%m-%d %H:%M:%S')] ERROR: $1${NC}" | tee -a "$LOG_FILE"
    exit 1
}

warning() {
    echo -e "${YELLOW}[$(date +'%Y-%m-%d %H:%M:%S')] WARNING: $1${NC}" | tee -a "$LOG_FILE"
}

# Check if running as root
if [[ $EUID -eq 0 ]]; then
   error "This script should not be run as root"
fi

# Create log directory if it doesn't exist
sudo mkdir -p "$(dirname "$LOG_FILE")"
sudo touch "$LOG_FILE"
sudo chown "$DEPLOY_USER:$DEPLOY_USER" "$LOG_FILE"

log "Starting deployment of ${APP_NAME}..."

# Step 1: Pre-deployment checks
log "Performing pre-deployment checks..."

# Check if application directory exists
if [ ! -d "$APP_DIR" ]; then
    error "Application directory $APP_DIR does not exist"
fi

# Check if we're in the correct branch
cd "$APP_DIR"
CURRENT_BRANCH=$(git rev-parse --abbrev-ref HEAD)
if [ "$CURRENT_BRANCH" != "main" ]; then
    warning "Not on main branch. Current branch: $CURRENT_BRANCH"
fi

# Check for uncommitted changes
if [ -n "$(git status --porcelain)" ]; then
    warning "There are uncommitted changes in the repository"
fi

# Step 2: Create backup
log "Creating database backup..."
sudo mkdir -p "$BACKUP_DIR"
BACKUP_FILE="$BACKUP_DIR/backup_$(date +%Y%m%d_%H%M%S).sql.gz"

# Database backup
mysqldump -u"$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" | gzip > "$BACKUP_FILE"
if [ $? -eq 0 ]; then
    log "Database backup created: $BACKUP_FILE"
else
    error "Database backup failed"
fi

# Step 3: Pull latest changes
log "Pulling latest changes from repository..."
git fetch origin
git reset --hard origin/main

# Step 4: Install/update dependencies
log "Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

log "Installing Node.js dependencies..."
npm ci --production

# Step 5: Build assets
log "Building frontend assets..."
npm run build

# Step 6: Run database migrations
log "Running database migrations..."
php artisan migrate --force

# Step 7: Clear and cache configurations
log "Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Step 8: Set proper permissions
log "Setting file permissions..."
sudo chown -R "$DEPLOY_USER:$DEPLOY_USER" "$APP_DIR"
sudo chmod -R 755 "$APP_DIR"
sudo chmod -R 775 "$APP_DIR/storage"
sudo chmod -R 775 "$APP_DIR/bootstrap/cache"

# Step 9: Restart services
log "Restarting services..."
sudo systemctl reload php8.2-fpm
sudo systemctl reload nginx

# Step 10: Health check
log "Performing health check..."
sleep 5  # Wait for services to restart

HEALTH_CHECK=$(curl -s -o /dev/null -w "%{http_code}" http://localhost/health)
if [ "$HEALTH_CHECK" = "200" ]; then
    log "Health check passed"
else
    error "Health check failed. HTTP status: $HEALTH_CHECK"
fi

# Step 11: Cleanup old backups (keep last 7 days)
log "Cleaning up old backups..."
find "$BACKUP_DIR" -name "backup_*.sql.gz" -mtime +7 -delete

# Step 12: Send deployment notification
log "Sending deployment notification..."
# Add your notification logic here (Slack, email, etc.)

log "Deployment completed successfully!"
log "Application is now live at: https://your-domain.com"

# Optional: Run tests in production
if [ "$1" = "--run-tests" ]; then
    log "Running production tests..."
    php artisan test --env=production
fi

# Optional: Warm up cache
if [ "$1" = "--warm-cache" ]; then
    log "Warming up cache..."
    php artisan cache:clear
    # Add cache warming logic here
fi

log "Deployment script finished"
