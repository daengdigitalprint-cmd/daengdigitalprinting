#!/bin/bash

echo "🔧 Fixing MIME Type Issues for daengdigitalprinting.com"
echo "========================================================"

# 1. Check current web server configuration
echo "📋 Checking web server configuration..."

# 2. Create proper .htaccess for build folder
echo "📝 Creating proper .htaccess for build folder..."
cat > public/build/.htaccess << 'EOF'
# Force correct MIME types for build assets
<IfModule mod_mime.c>
    AddType text/css .css
    AddType application/javascript .js
    AddType image/svg+xml .svg
    AddType font/woff .woff
    AddType font/woff2 .woff2
    AddType application/font-woff .woff
    AddType application/font-woff2 .woff2
</IfModule>

# Force correct MIME types for specific files
<FilesMatch "\.(css)$">
    ForceType text/css
    Header set Content-Type "text/css"
</FilesMatch>

<FilesMatch "\.(js)$">
    ForceType application/javascript
    Header set Content-Type "application/javascript"
</FilesMatch>

# Disable HTML processing for assets
<FilesMatch "\.(css|js|png|jpg|jpeg|gif|svg|ico|woff|woff2|ttf|eot)$">
    SetHandler default-handler
</FilesMatch>

# Security headers
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options nosniff
</IfModule>
EOF

echo "✅ .htaccess created for build folder"

# 3. Update main .htaccess
echo "📝 Updating main .htaccess..."
cat > public/.htaccess << 'EOF'
# Set proper MIME types for static assets
<IfModule mod_mime.c>
    AddType text/css .css
    AddType application/javascript .js
    AddType image/svg+xml .svg
    AddType font/woff .woff
    AddType font/woff2 .woff2
    AddType application/font-woff .woff
    AddType application/font-woff2 .woff2
</IfModule>

<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Handle X-XSRF-Token Header
    RewriteCond %{HTTP:x-xsrf-token} .
    RewriteRule .* - [E=HTTP_X_XSRF_TOKEN:%{HTTP:X-XSRF-Token}]

    # IMPORTANT: Serve build assets with correct MIME types
    RewriteCond %{REQUEST_URI} ^/build/assets/.*\.(css|js|png|jpg|jpeg|gif|svg|ico|woff|woff2|ttf|eot)$ [NC]
    RewriteCond %{REQUEST_FILENAME} -f
    RewriteRule ^ - [L]

    # Serve other static assets directly
    RewriteCond %{REQUEST_URI} \.(css|js|png|jpg|jpeg|gif|svg|ico|woff|woff2|ttf|eot)$ [NC]
    RewriteCond %{REQUEST_FILENAME} -f
    RewriteRule ^ - [L]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Force correct MIME types for specific file extensions
<FilesMatch "\.(css)$">
    ForceType text/css
    Header set Content-Type "text/css"
</FilesMatch>

<FilesMatch "\.(js)$">
    ForceType application/javascript
    Header set Content-Type "application/javascript"
</FilesMatch>

# Security headers
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options nosniff
</IfModule>
EOF

echo "✅ Main .htaccess updated"

# 4. Create web.config for IIS (if using Windows server)
echo "📝 Creating web.config for IIS compatibility..."
cat > public/build/web.config << 'EOF'
<?xml version="1.0" encoding="UTF-8"?>
<configuration>
    <system.webServer>
        <staticContent>
            <mimeMap fileExtension=".css" mimeType="text/css" />
            <mimeMap fileExtension=".js" mimeType="application/javascript" />
            <mimeMap fileExtension=".svg" mimeType="image/svg+xml" />
            <mimeMap fileExtension=".woff" mimeType="font/woff" />
            <mimeMap fileExtension=".woff2" mimeType="font/woff2" />
        </staticContent>
        <httpProtocol>
            <customHeaders>
                <add name="X-Content-Type-Options" value="nosniff" />
            </customHeaders>
        </httpProtocol>
    </system.webServer>
</configuration>
EOF

echo "✅ web.config created for IIS"

# 5. Set proper permissions
echo "🔐 Setting proper permissions..."
chmod 644 public/.htaccess
chmod 644 public/build/.htaccess
chmod 644 public/build/web.config

echo "✅ Permissions set"

echo ""
echo "🎯 Next steps:"
echo "1. Upload these updated files to your server"
echo "2. Restart your web server (Apache/Nginx/IIS)"
echo "3. Clear browser cache and test again"
echo "4. Check server error logs if issues persist"
echo ""
echo "📋 Files updated:"
echo "   - public/.htaccess"
echo "   - public/build/.htaccess" 
echo "   - public/build/web.config"
