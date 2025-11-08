# Network Access Guide - Access POS from Other Devices

This guide will help you access the EtivacSilog POS system from other devices (phones, tablets, other computers) on the same network.

## Prerequisites
- XAMPP installed and running on your main computer
- All devices must be connected to the same Wi-Fi/network
- Windows Firewall configured (we'll cover this)

---

## Step 1: Find Your Computer's IP Address

### On Windows:
1. Press `Windows Key + R` to open Run dialog
2. Type `cmd` and press Enter
3. In the command prompt, type: `ipconfig`
4. Look for **IPv4 Address** under your active network adapter (usually "Wireless LAN adapter Wi-Fi" or "Ethernet adapter")
   - Example: `192.168.1.100` or `192.168.0.50`
5. **Write down this IP address** - you'll need it!

### Alternative Method:
1. Open **Settings** → **Network & Internet** → **Wi-Fi** (or Ethernet)
2. Click on your connected network
3. Scroll down to find **IPv4 address**

---

## Step 2: Configure XAMPP to Allow External Connections

### 2.1 Edit Apache Configuration:
1. Open **XAMPP Control Panel**
2. Click **Config** button next to Apache
3. Select **httpd.conf**
4. Press `Ctrl + F` to search for: `Listen 80`
5. Make sure it says: `Listen 80` (not `Listen 127.0.0.1:80`)
6. Search for: `<Directory "C:/xampp/htdocs">`
7. Find this section and make sure it includes:
   ```
   Require all granted
   ```
   (If you see `Require local`, change it to `Require all granted`)
8. Save the file (`Ctrl + S`)
9. Close the file

### 2.2 Edit httpd-xampp.conf (Security):
1. In XAMPP Control Panel, click **Config** → **httpd-xampp.conf**
2. Find the section that says:
   ```apache
   <LocationMatch "^/(?i:(?:xampp|security|licenses|phpmyadmin|webalizer|server-status|server-info))">
       Require local
   </LocationMatch>
   ```
3. Change `Require local` to `Require all granted`
4. Save the file
5. **Restart Apache** in XAMPP Control Panel (Stop, then Start)

---

## Step 3: Configure Windows Firewall

### Option A: Allow Through Firewall (Recommended)
1. Press `Windows Key + R`, type `wf.msc`, press Enter
2. Click **Inbound Rules** on the left
3. Click **New Rule** on the right
4. Select **Port** → Click **Next**
5. Select **TCP** → Enter port: `80` → Click **Next**
6. Select **Allow the connection** → Click **Next**
7. Check all boxes (Domain, Private, Public) → Click **Next**
8. Name it: "XAMPP Apache" → Click **Finish**

### Option B: Quick Method
1. When you first access from another device, Windows will ask to allow access
2. Click **Allow access** on the popup

---

## Step 4: Access from Other Devices

### On Another Device (Phone, Tablet, Laptop):

1. **Make sure the device is on the same Wi-Fi network**

2. **Open a web browser** (Chrome, Safari, Firefox, etc.)

3. **Type in the address bar:**
   ```
   http://YOUR_IP_ADDRESS/POS-ETIVAC
   ```
   Replace `YOUR_IP_ADDRESS` with the IP you found in Step 1
   
   **Example:**
   ```
   http://192.168.1.100/POS-ETIVAC
   ```
   or
   ```
   http://192.168.0.50/POS-ETIVAC
   ```

4. **Press Enter** - You should see the login page!

5. **Login with your credentials:**
   - Username: `admin`
   - Password: `admin123`
   (or your custom credentials)

---

## Step 5: Troubleshooting

### Can't Access? Try These:

#### Check XAMPP is Running:
- Make sure Apache is **green/running** in XAMPP Control Panel
- Make sure MySQL is **green/running** (if using database)

#### Check IP Address:
- Your IP might have changed (if using DHCP)
- Run `ipconfig` again to get current IP
- Consider setting a **static IP** (see below)

#### Check Firewall:
- Temporarily disable Windows Firewall to test
- If it works, firewall is blocking - re-enable and add rule properly

#### Check Network:
- Make sure both devices are on **same Wi-Fi network**
- Try pinging: On other device, open command prompt/terminal and type:
  ```
  ping YOUR_IP_ADDRESS
  ```
  (Replace with your actual IP)

#### Check XAMPP Port:
- If port 80 is busy, change Apache port to 8080
- Then access: `http://YOUR_IP:8080/POS-ETIVAC`

---

## Step 6: Set Static IP (Optional but Recommended)

To avoid IP address changes, set a static IP:

1. Press `Windows Key + R`, type `ncpa.cpl`, press Enter
2. Right-click your network adapter → **Properties**
3. Select **Internet Protocol Version 4 (TCP/IPv4)** → **Properties**
4. Select **Use the following IP address:**
5. Enter:
   - **IP address:** Your current IP (from Step 1)
   - **Subnet mask:** Usually `255.255.255.0`
   - **Default gateway:** Your router IP (usually `192.168.1.1` or `192.168.0.1`)
6. Click **OK** → **OK**

**Note:** Check your router's admin panel to see what IP range it uses.

---

## Step 7: Create a Shortcut/Bookmark

### On Mobile Devices:
1. After accessing the site, **bookmark it** in your browser
2. Or **add to home screen** for quick access

### On Other Computers:
1. Bookmark the URL in your browser
2. Or create a desktop shortcut

---

## Security Notes

⚠️ **Important Security Considerations:**

1. **Change Default Passwords:**
   - Change admin password from `admin123`
   - Use strong passwords

2. **Only Use on Trusted Networks:**
   - Don't use on public Wi-Fi
   - Only allow access on your local network

3. **Consider Adding Authentication:**
   - You can add `.htaccess` password protection
   - Or use router-level access control

4. **Keep XAMPP Updated:**
   - Regularly update XAMPP for security patches

---

## Quick Reference

### Access URL Format:
```
http://YOUR_IP_ADDRESS/POS-ETIVAC
```

### Default Login:
- **Username:** admin
- **Password:** admin123

### Common IP Ranges:
- `192.168.1.x` (most common)
- `192.168.0.x`
- `10.0.0.x`

### Ports Used:
- **Apache:** 80 (or 8080 if changed)
- **MySQL:** 3306 (usually not needed externally)

---

## Need Help?

If you're still having issues:

1. **Check XAMPP logs:**
   - XAMPP Control Panel → Apache → Logs

2. **Test locally first:**
   - On main computer, try: `http://localhost/POS-ETIVAC`
   - If this works, network access should work too

3. **Check router settings:**
   - Some routers block device-to-device communication
   - Enable "AP Isolation" or "Client Isolation" if needed

---

## Example Setup

**Main Computer:**
- IP: `192.168.1.100`
- XAMPP running
- Apache on port 80

**Access from Phone:**
- Open browser
- Go to: `http://192.168.1.100/POS-ETIVAC`
- Login and use!

---

**That's it! You should now be able to access your POS system from any device on your network!** 🎉

