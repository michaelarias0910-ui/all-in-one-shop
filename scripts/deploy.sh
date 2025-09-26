#!/bin/bash
# Deployment script for All-in-One-Shop

echo "🚀 Starting deployment..."

# Step 1: Pull latest changes
git pull origin main

# Step 2: Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Step 3: Install Node.js dependencies (if frontend build is required)
if [ -f "package.json" ]; then
  npm install --production
fi

# Step 4: Run migrations
php scripts/migrate.php

# Step 5: Seed database
php scripts/seed.php

# Step 6: Clear cache (if using framework)
php artisan cache:clear || true

echo "✅ Deployment complete!"
