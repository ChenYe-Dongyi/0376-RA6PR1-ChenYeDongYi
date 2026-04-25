# Native PHP / MySQL Project Environment Plan
## ✅ Project Stack: No Frameworks, Pure Native Languages

---

## 📁 Directory Structure (Already Implemented)
```
TimeFlow/
├── .htaccess              # Apache configuration
├── index.php              # Root entry point
├── README.md
├── PROJECT_PLAN.md
├── ENVIRONMENT_PLAN.md    # This file
├── 📂 public/            # Web root (publicly accessible)
│   ├── index.php          # Front controller
│   ├── login.php
│   ├── dashboard.php
│   ├── 📂 api/            # Public API endpoints
│   │   ├── auth.php
│   │   └── time.php
│   └── 📂 css/
│       └── style.css
├── 📂 src/                # Server-side source code (NOT web accessible)
│   ├── 📂 config/
│   │   ├── config.php     # App configuration
│   │   └── database.php   # Database connection
│   ├── 📂 models/         # Data models
│   │   ├── User.php
│   │   ├── TimeEntry.php
│   │   └── BreakTime.php
│   └── 📂 api/            # Private API logic
│       ├── auth.php
│       └── time.php
├── 📂 sql/                # Database files
│   ├── schema.sql         # Database schema
│   └── seed.sql           # Initial test data
└── 📂 data/               # Secure storage
```

---

## 🔧 Environment Requirements

### ✅ Software Versions
| Component | Minimum Version |
|-----------|-----------------|
| PHP       | 8.1+            |
| MySQL     | 8.0+            |
| Apache    | 2.4+            |
| Web Browser | Modern (ES6+) |

### ✅ Required PHP Extensions
- mysqli OR PDO MySQL
- session
- json
- mbstring
- filter
- hash
- openssl (for password hashing)

---

## ⚙️ Development Environment Setup

### 1. Apache Configuration
Enable mod_rewrite must be enabled:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

Set document root to `/public` directory, not project root:
```apache
<VirtualHost *:80>
    DocumentRoot "/home/isard/Documents/Projects/TimeFlow/public"
    ServerName localhost
    <Directory "/home/isard/Documents/Projects/TimeFlow/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 2. Database Setup
```bash
# Login to MySQL
mysql -u root -p
```
```sql
CREATE DATABASE time_tracker;
CREATE USER 'time_user'@'localhost' IDENTIFIED BY 'secure_password_123';
GRANT ALL PRIVILEGES ON time_tracker.* TO 'time_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Import schema:
```bash
mysql -u time_user -p time_tracker < sql/schema.sql
mysql -u time_user -p time_tracker < sql/seed.sql
```

### 3. Configuration
Copy database configuration in `/src/config/database.php`:
```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'time_tracker');
define('DB_USER', 'time_user');
define('DB_PASS', 'secure_password_123');
define('DB_CHARSET', 'utf8mb4');
?>
```

---

## 🔒 Security Rules

### ✅ File System Security
- **Never expose `/src` directory** to web: only `/public` should be accessible
- Set proper file permissions:
  ```bash
  find . -type f -exec chmod 644 {} \;
  find . -type d -exec chmod 755 {} \;
  chmod 600 src/config/database.php
  ```

### ✅ PHP Security Settings
In `php.ini`:
```ini
display_errors = Off
log_errors = On
error_log = /var/log/php/error.log
allow_url_fopen = Off
session.cookie_httponly = On
session.cookie_secure = On (production)
session.use_strict_mode = On
```

### ✅ Input Validation
- Always use prepared statements for ALL database queries
- Validate and sanitize ALL user inputs
- Escape all outputs with `htmlspecialchars()`
- Use `password_hash()` / `password_verify()` for passwords
- Implement CSRF protection for forms

---

## 🚀 Development Workflow

### Local Development Server (Quick Start)
For quick testing without full Apache setup:
```bash
cd public
php -S localhost:8000
```

### Database Management
- Use native `mysql` cli or phpMyAdmin (optional)
- Backup database before schema changes
- Always test migrations on development first

---

## ✅ Environment Checklist

- [ ] Apache/nginx web server installed and running
- [ ] PHP 8.1+ installed with required extensions
- [ ] MySQL 8.0+ installed and running
- [ ] Database created with proper user permissions
- [ ] Schema imported correctly
- [ ] Database credentials configured
- [ ] File permissions set correctly
- [ ] mod_rewrite enabled
- [ ] Document root points to /public directory
- [ ] `.htaccess` working properly
- [ ] PHP error logging configured
- [ ] Test user can login successfully
- [ ] API endpoints responding correctly

---

## 📊 Environment Best Practices

1. **Separation of Concerns**
   - Frontend: HTML, CSS, JS only in `/public`
   - Backend logic only in `/src`
   - No business logic never output html
   - Database models handle all data operations

2. **No External Dependencies
   - No Composer NOT required
   - No frontend frameworks NOT used
   - Pure native functions only
   - Vanilla JavaScript for frontend

3. **Code Standards**
   - Use prepared statements for every query
   - Consistent indentation 4 spaces
   - Proper error handling
   - No global variables

---

## 🚨 Production Environment Notes

- Change all default passwords
- Enable HTTPS with valid SSL certificate
- Disable all error display to users
- Setup proper log rotation
- Configure firewall rules for MySQL port
- Regular database backups schedule
- PHP production php.ini hardened settings

---

## 🧪 Testing Environment
Run test commands:
```bash
# Check PHP configuration
php -v
php -m

# Test database connection
php src/config/database.php

# Check Apache config test
curl -I http://localhost/