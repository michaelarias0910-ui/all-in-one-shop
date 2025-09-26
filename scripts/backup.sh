#!/bin/bash
# Backup script for All-in-One-Shop

DATE=$(date +"%Y%m%d_%H%M%S")
BACKUP_DIR="backups"
DB_NAME="all_in_one_shop"
DB_USER="root"
DB_PASS="password"

mkdir -p $BACKUP_DIR

echo "📦 Creating backup..."

# Database dump
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_backup_$DATE.sql

# Uploads folder
tar -czf $BACKUP_DIR/uploads_backup_$DATE.tar.gz backend/uploads/

echo "✅ Backup saved in $BACKUP_DIR/"
