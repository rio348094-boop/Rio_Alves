# Installation Guide

## Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- CodeIgniter 3.1+
- Composer (optional)

## Step-by-Step Installation

### 1. Clone the Repository
```bash
git clone https://github.com/rio348094-boop/car-repair-shop.git
cd car-repair-shop
```

### 2. Set Up Database
```bash
# Create database
mysql -u root -p < database/schema.sql

# (Optional) Load sample data
mysql -u root -p car_repair_shop < database/sample_data.sql
```

### 3. Configure Database Connection
Edit `application/config/database.php`:
```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'your_db_user',
    'password' => 'your_db_password',
    'database' => 'car_repair_shop',
    // ... rest of config
);
```

### 4. Configure Base URL
Edit `application/config/config.php`:
```php
$config['base_url'] = 'http://localhost/car-repair-shop/';
```

### 5. Set File Permissions
```bash
chmod 777 application/cache/
chmod 777 application/logs/
chmod 777 uploads/
```

### 6. Access the Application
Open your browser and navigate to:
```
http://localhost/car-repair-shop/
```

## Default Credentials
After importing sample data, use:
- Username: `admin`
- Password: (check sample_data.sql for hashed password)

## Troubleshooting

### Database Connection Error
- Verify MySQL credentials
- Check if database is created
- Ensure database user has proper permissions

### Blank Page
- Check CodeIgniter logs: `application/logs/`
- Verify PHP error logs
- Ensure mod_rewrite is enabled (for Apache)

### File Upload Issues
- Verify upload directory permissions
- Check PHP upload_max_filesize setting
