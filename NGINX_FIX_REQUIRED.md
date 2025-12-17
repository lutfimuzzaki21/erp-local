# FIX NGINX CONFIGURATION FOR ASSETS

## Problem
Assets (CSS/JS) tidak bisa diakses karena Nginx document root salah.

## Current Situation
- Project location: `/var/feddico/casandra_online/public_html/erp`
- Assets location: `/var/feddico/casandra_online/public_html/erp/assets/` DAN `/var/feddico/casandra_online/public_html/erp/public/assets/`
- Current document root (salah): `/var/feddico/casandra_online/public_html/erp`
- **SEHARUSNYA document root**: `/var/feddico/casandra_online/public_html/erp/public`

## Solution
Update Nginx virtual host configuration untuk domain `erp.casandraonline.com`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name erp.casandraonline.com;

    # FIX: Document root harus ke public folder
    root /var/feddico/casandra_online/public_html/erp/public;
    
    index index.php index.html;

    # Serve static files langsung (PENTING!)
    location ~ \.(css|js|jpg|jpeg|png|gif|ico|svg|woff|woff2|ttf|eot|map)$ {
        expires 1y;
        access_log off;
        add_header Cache-Control "public, immutable";
    }

    # PHP FPM untuk CodeIgniter
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock; # atau sesuai PHP version
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Deny access ke sensitive files
    location ~ /\. {
        deny all;
    }
}
```

## Restart Nginx
```bash
sudo nginx -t
sudo systemctl restart nginx
```

## Test
Setelah update, test akses:
```bash
curl -I https://erp.casandraonline.com/assets/css/app.css
```

Seharusnya return HTTP 200 OK dengan Content-Type: text/css
