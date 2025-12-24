#!/bin/bash
# Storage Setup Script for Live/Production Server
# Run this on the live server after pulling code

echo "Setting up storage directories and permissions..."

# Create necessary directories
mkdir -p storage/logos/app
mkdir -p storage/logos/clients
mkdir -p storage/avatars
mkdir -p storage/files
mkdir -p storage/temp
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/testing
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p storage/app/public
mkdir -p bootstrap/cache
mkdir -p public/uploads

# Set proper permissions (775 for directories, 664 for files)
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Remove old symlink if exists
rm -f public/storage

# Create storage symlink
ln -s ../storage/app/public public/storage

# Create logos symlink
ln -s ../../logos public/storage/logos

# Create avatars symlink
ln -s ../../avatars public/storage/avatars

echo "✓ Storage directories created"
echo "✓ Permissions set"
echo "✓ Symlinks created"
echo ""
echo "Storage setup complete!"
