# Quick Start Guide - EtivacSilog POS

## 🚀 How to Run the POS System

### Step 1: Install XAMPP (if not already installed)

1. Download XAMPP from: https://www.apachefriends.org/
2. Install XAMPP (default location: `C:\xampp`)
3. Open **XAMPP Control Panel**

### Step 2: Start Apache and MySQL

1. In XAMPP Control Panel, click **Start** for:
   - ✅ **Apache** (web server)
   - ✅ **MySQL** (database)

   Both should show green "Running" status.

### Step 3: Copy Files to htdocs

1. Copy the entire `POS-ETIVAC` folder to:
   ```
   C:\xampp\htdocs\pos-etivac
   ```

   **OR** if you're already in the project folder, you can:
   - Move the entire folder to `C:\xampp\htdocs\`
   - Rename it to `pos-etivac` (optional)

### Step 4: Create Database

**Option A: Using phpMyAdmin (Easiest)**

1. Open your browser
2. Go to: `http://localhost/phpmyadmin`
3. Click on **"New"** in the left sidebar
4. Database name: `etivac_pos`
5. Collation: `utf8mb4_unicode_ci`
6. Click **"Create"**
7. Click on the `etivac_pos` database
8. Click on **"Import"** tab
9. Click **"Choose File"**
10. Select: `C:\xampp\htdocs\pos-etivac\db\pos_db.sql`
11. Click **"Go"** at the bottom
12. Wait for "Import has been successfully finished" message

**Option B: Using Command Line**

1. Open Command Prompt (cmd)
2. Navigate to XAMPP MySQL bin folder:
   ```
   cd C:\xampp\mysql\bin
   ```
3. Run:
   ```
   mysql -u root -p < C:\xampp\htdocs\pos-etivac\db\pos_db.sql
   ```
   (Press Enter when asked for password, or enter your MySQL password if you set one)

### Step 5: Access the System

1. Open your web browser (Chrome, Firefox, Edge, etc.)
2. Go to:
   ```
   http://localhost/pos-etivac/login.php
   ```

   **OR** if you placed files directly in htdocs:
   ```
   http://localhost/login.php
   ```

### Step 6: Login

**Default Login Credentials:**
- **Username:** `admin`
- **Password:** `admin123`

Click **"Login"** button.

### Step 7: Start Using the POS!

You should now see the main POS interface with:
- Menu items on the left
- Order section in the middle
- Recent orders on the right

## ✅ Quick Test

1. Click on any menu item (e.g., "Tohsilog")
2. Item should appear in the order section
3. Enter customer name (optional)
4. Enter amount received
5. Click **"Pay"** button
6. View receipt

## 🔧 Troubleshooting

### "Database connection failed"
- Make sure MySQL is **Running** in XAMPP Control Panel
- Check if database `etivac_pos` exists in phpMyAdmin
- Verify `db/config.php` has correct credentials

### "Page not found" or 404 Error
- Check if files are in: `C:\xampp\htdocs\pos-etivac\`
- Verify Apache is **Running** in XAMPP Control Panel
- Try: `http://localhost/pos-etivac/` (with trailing slash)

### "Access denied" or Login not working
- Make sure database was imported correctly
- Check if `users` table has data in phpMyAdmin
- Try clearing browser cache/cookies

### Apache/MySQL won't start
- Check if port 80 (Apache) or 3306 (MySQL) is already in use
- Close other applications using these ports
- Restart XAMPP Control Panel as Administrator

## 📝 File Structure After Setup

```
C:\xampp\htdocs\pos-etivac\
├── index.php
├── login.php
├── dashboard.php
├── sales.php
├── receipt.php
├── db\
│   ├── config.php
│   └── pos_db.sql
├── includes\
│   ├── header.php
│   └── footer.php
└── assets\
    └── js\
        └── pos.js
```

## 🎯 Next Steps After Running

1. **Change default password** (recommended)
2. **Review products** - Check if all menu items are correct
3. **Setup delivery areas** - Go to Delivery menu (admin only)
4. **Test a complete order** - Create order → Pay → Print receipt
5. **Train staff** - Show them how to use the system

## 💡 Tips

- Keep XAMPP Control Panel open while using the system
- Always start Apache and MySQL before using the POS
- Regular backups: Export database from phpMyAdmin
- Bookmark the login page for quick access

---

**Need Help?** Check `README.md` for detailed documentation.

