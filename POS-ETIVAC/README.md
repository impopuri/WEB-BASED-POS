# EtivacSilog POS System

A complete, responsive Point of Sale (POS) web application for EtivacSilog food business, built with PHP and MySQL.

## Features

- ✅ **User Authentication** - Login system with admin and cashier roles
- ✅ **POS Interface** - Complete order management with categories (MEAL, SNACKS, DRINKS, EXTRAS)
- ✅ **Order Management** - Add items, adjust quantities, remove items, custom items
- ✅ **Delivery Fee System** - Configurable delivery areas and fees
- ✅ **Receipt Generation** - Printable receipts with order details
- ✅ **Void Orders** - Ability to void orders with reason tracking
- ✅ **Sales History** - View and filter sales records with export to CSV
- ✅ **Admin Dashboard** - Sales statistics, top products, payment method breakdown
- ✅ **Product Management** - Add, edit, delete products by category
- ✅ **Responsive Design** - Works on desktop and tablet devices

## Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache web server (XAMPP/WAMP/MAMP)
- Modern web browser

## Installation

### 1. Setup Database

1. Start your XAMPP/WAMP server
2. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
3. Create a new database or use existing MySQL
4. Import the database schema:
   - Go to the "Import" tab
   - Select the file `db/pos_db.sql`
   - Click "Go" to import

### 2. Configure Database Connection

Edit `db/config.php` if needed (default settings work with XAMPP):
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'etivac_pos');
```

### 3. Place Files in Web Directory

- **XAMPP**: Copy all files to `C:\xampp\htdocs\pos-etivac\`
- **WAMP**: Copy all files to `C:\wamp64\www\pos-etivac\`
- **MAMP**: Copy all files to `/Applications/MAMP/htdocs/pos-etivac/`

### 4. Access the System

Open your web browser and navigate to:
```
http://localhost/pos-etivac/login.php
```

## Default Login Credentials

- **Username**: `admin`
- **Password**: `admin123`

- **Username**: `cashier`
- **Password**: `admin123`

## Directory Structure

```
pos-etivac/
├── index.php              # Main POS interface
├── login.php              # User login page
├── logout.php             # Logout handler
├── dashboard.php          # Admin dashboard
├── add_product.php        # Product management
├── delivery.php           # Delivery fee management
├── process_order.php      # Order processing (AJAX)
├── save_order.php         # Save order to database
├── void_order.php         # Void order handler
├── receipt.php            # Receipt generation
├── sales.php              # Sales history
├── db/
│   ├── config.php         # Database configuration
│   └── pos_db.sql         # Database schema
├── includes/
│   ├── header.php         # Common header
│   └── footer.php         # Common footer
└── assets/
    └── js/
        └── pos.js         # POS JavaScript functions
```

## Menu Items Included

The system comes pre-loaded with the complete EtivacSilog menu:

### SILOG MEALS
- Tohsilog (₱69)
- Mahsilog (₱69)
- Nrocsilog (₱89)
- Taemnulsilog (₱89)
- Gnabsilog (₱99)
- Cotsilog (₱99)
- Oissilog (₱109)
- Gnolsilog (₱109)
- Kcihcsilog (₱119)
- Kropsilog (₱119)
- Cabsilog (₱119)
- Patsilog (₱129)
- Breaded Kropsilog (₱139)
- Breaded Cabsilog (₱139)
- Gabsilog (₱149)

### SNACKS
- Cheesy Pimiento (₱10)
- Fries - Plain/Cheese/Sour Cream/BBQ (₱50)
- Siomai - Fried/Steamed (₱7)
- Fishball (₱2)
- Chickenball (₱2.50)
- Squidball (₱2.50)
- Kikiam (₱2.50)

### DRINKS
- Coca-Cola 290ml (₱25)
- Royal 250ml (₱25)
- Mountain Dew 290ml (₱25)

### EXTRAS
- Garlic Rice (₱30)
- Plain Rice (₱25)
- Egg - Scrambled/Sunny Side-up (₱15)
- Cheese Sauce (₱25)
- Gravy (₱15)
- Vinegar (₱15)
- Ketchup Mayo (₱15)
- Hot Sauce (₱10)
- Chili Oil (₱20)
- Ketchup (₱10)

## Usage Guide

### For Cashiers

1. **Login** with your credentials
2. **Select items** from the menu by clicking on them
3. **Adjust quantities** using +/- buttons
4. **Add custom items** if needed
5. **Set delivery fee** if applicable
6. **Enter customer name** (optional)
7. **Select payment method** and enter amount received
8. **Click Pay** to complete the order
9. **Print receipt** after payment

### For Administrators

1. **Dashboard** - View sales statistics and reports
2. **Products** - Manage menu items (add, edit, delete)
3. **Delivery** - Manage delivery areas and fees
4. **Sales** - View sales history and export data
5. **Void Orders** - Cancel orders with reason tracking

## Features in Detail

### Order Management
- Add items to cart by clicking product buttons
- Adjust quantities with +/- buttons
- Remove items from cart
- Add custom items with custom prices
- Calculate subtotal, delivery fee, and total automatically
- Support for multiple payment methods (Cash, GCash, Maya, COD, Bank Transfer)

### Receipt System
- Generate printable receipts
- Include all order details
- Business information header
- Itemized list with quantities and prices
- Payment details and change calculation

### Sales Reports
- Filter by date range
- Filter by payment method
- Filter by cashier (admin only)
- Export to CSV
- View order details and receipts

### Admin Dashboard
- Total revenue and orders
- Average order value
- Top selling products
- Sales by payment method
- Daily sales chart (last 7 days)

## Security Notes

- Change default passwords after first login
- Keep database credentials secure
- Use HTTPS in production
- Regularly backup the database
- Keep PHP and MySQL updated

## Troubleshooting

### Database Connection Error
- Check if MySQL is running
- Verify database credentials in `db/config.php`
- Ensure database `etivac_pos` exists

### Session Issues
- Check PHP session configuration
- Ensure `session_start()` is called
- Clear browser cookies if needed

### Permission Errors
- Ensure web server has read/write permissions
- Check file permissions on directories

## Support

For issues or questions, please contact the system administrator.

## License

This system is proprietary software for EtivacSilog business use only.

---

**Version**: 1.0  
**Last Updated**: 2024

