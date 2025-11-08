# Quick Setup Guide

## Step-by-Step Installation

### 1. Install XAMPP/WAMP
- Download and install XAMPP from https://www.apachefriends.org/
- Or install WAMP from https://www.wampserver.com/

### 2. Start Services
- Open XAMPP Control Panel
- Start **Apache** and **MySQL** services

### 3. Import Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click on "New" to create a database (or skip if database exists)
3. Click on "Import" tab
4. Choose file: `db/pos_db.sql`
5. Click "Go" to import

**OR** use command line:
```sql
mysql -u root -p < db/pos_db.sql
```

### 4. Copy Files
Copy all files to:
- **XAMPP**: `C:\xampp\htdocs\pos-etivac\`
- **WAMP**: `C:\wamp64\www\pos-etivac\`
- **MAMP**: `/Applications/MAMP/htdocs/pos-etivac/`

### 5. Configure Database (if needed)
Edit `db/config.php` if your MySQL credentials are different:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password if set
define('DB_NAME', 'etivac_pos');
```

### 6. Access the System
Open your browser and go to:
```
http://localhost/pos-etivac/login.php
```

### 7. Login
- **Username**: `admin`
- **Password**: `admin123`

## First Steps After Login

1. **Change Password** (recommended)
   - Go to product management or user management (if available)
   - Update default passwords

2. **Review Products**
   - Go to "Products" menu
   - Verify all menu items are correct
   - Edit prices if needed

3. **Setup Delivery Areas**
   - Go to "Delivery" menu (admin only)
   - Add or modify delivery areas and fees

4. **Test Order**
   - Create a test order
   - Process payment
   - Print receipt

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify database name is `etivac_pos`
- Check credentials in `db/config.php`

### Page Not Found
- Ensure files are in correct directory
- Check Apache is running
- Verify URL path is correct

### Session Errors
- Check PHP session configuration
- Ensure `session_start()` is called
- Clear browser cookies

### Permission Errors
- Check file permissions
- Ensure web server has read/write access

## Default Data

### Users
- **admin** / **admin123** (Admin role)
- **cashier** / **admin123** (Cashier role)

### Products
- All EtivacSilog menu items are pre-loaded
- Prices match the menu

### Delivery Areas
- Within Barangay (₱20)
- Nearby Area (₱30)
- Far Area (₱50)
- No Delivery (₱0)

## Next Steps

1. Customize business information in receipt template
2. Add your logo (if needed)
3. Configure delivery areas for your location
4. Train staff on using the system
5. Regular backups of database

## Support

For technical support, contact your system administrator.

