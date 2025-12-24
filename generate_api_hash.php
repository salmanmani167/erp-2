#!/usr/bin/env php
<?php

/**
 * Generate a secure hash for the Leads API
 * 
 * Usage: php generate_api_hash.php
 */

echo "\n";
echo "========================================\n";
echo "  Leads API - Hash Generator\n";
echo "========================================\n";
echo "\n";

// Generate a secure random hash
$hash = bin2hex(random_bytes(32));

echo "Your secure API hash:\n";
echo "\n";
echo "  \033[1;32m{$hash}\033[0m\n";
echo "\n";
echo "========================================\n";
echo "\n";
echo "Add this to your .env file:\n";
echo "\n";
echo "  API_LEADS_HASH={$hash}\n";
echo "\n";
echo "========================================\n";
echo "\n";
echo "After adding to .env, run:\n";
echo "  php artisan config:clear\n";
echo "  php artisan cache:clear\n";
echo "\n";
echo "⚠️  Keep this hash secure and private!\n";
echo "\n";
