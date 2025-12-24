# GROW CRM Setup Issues and Solutions

## Current Issues

### 1. PHP Version Issue ❌
- **Current Version**: PHP 8.4.11
- **Required Version**: PHP 8.2 or 8.3
- **Action**: Downgrade to PHP 8.3 using Homebrew

```bash
# Install PHP 8.3
brew install php@8.3

# Switch to PHP 8.3
brew unlink php@8.4
brew link php@8.3 --force --overwrite

# Verify version
php -v
```

### 2. Missing PHP Extensions ❌
Required extensions that may not be installed:
- BCMath
- Ctype
- Fileinfo  
- JSON
- Mbstring
- OpenSSL
- Tokenizer
- XML
- GD Library >= v2.0

```bash
# After switching to PHP 8.3, check extensions:
php -m

# If extensions are missing, reinstall PHP 8.3 with all extensions:
brew reinstall php@8.3
```

### 3. Config Error ✅ FIXED
- Fixed `BASE_DIR` constant error in `config/dompdf.php`

### 4. Missing JavaScript Assets ❌ CRITICAL
The application is missing all compiled JavaScript files:
- `public/vendor/js/vendor.header.js`
- `public/vendor/js/vendor.footer.js`
- `public/js/core/boot.js`
- `public/js/core/ajax.js`
- And many more...

**This is why you're getting "Uncaught SyntaxError: Unexpected token '<'" errors** - the browser is receiving 404 HTML error pages instead of JavaScript files.

## Solutions

### Option 1: Re-extract from Original Package (RECOMMENDED)
Since GROW CRM is a commercial product from CodeCanyon, you need to:

1. Download the original package from your CodeCanyon account
2. Extract the COMPLETE package
3. Copy the entire `public` directory from the extracted package to your project
4. Ensure all asset files are present

### Option 2: Check if Assets Are in a Different Location
Some versions of GROW CRM keep assets in a separate folder. Check:
- Look for a `template` folder in your download
- Look for a `public_html` or `htdocs` folder
- The assets might need to be copied from the source package

### After Fixing PHP and Assets:

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Set proper permissions
chmod -R 775 storage bootstrap/cache
chmod -R 775 public

# Run the setup wizard
# Navigate to: http://127.0.0.1:8000/setup
```

## Verification Steps

1. **Check PHP Version**:
   ```bash
   php -v  # Should show 8.2.x or 8.3.x
   ```

2. **Check PHP Extensions**:
   ```bash
   php -m | grep -E "(BCMath|Ctype|Fileinfo|JSON|Mbstring|OpenSSL|PDO|Tokenizer|XML|GD)"
   ```

3. **Check JavaScript Files Exist**:
   ```bash
   ls -la public/vendor/js/
   ls -la public/js/core/
   ```

4. **Start Development Server**:
   ```bash
   php artisan serve
   ```

5. **Open Setup Wizard**:
   Open browser to: http://127.0.0.1:8000/setup

## Notes

- Your database is already connected and migrated ✅
- APP_KEY is already set ✅
- Storage permissions need to be 775 (will set automatically)
- The main blocker is missing JavaScript assets - you MUST copy them from the original download

## Purchase Code
When you reach the setup wizard, enter your Envato/CodeCanyon purchase code to complete installation.
