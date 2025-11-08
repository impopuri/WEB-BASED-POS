# How to Access POS from Another Device

## Quick Steps for Other Device (Phone/Tablet/Computer):

### Step 1: Connect to Same Wi-Fi
- Make sure your phone/tablet/other computer is connected to the **SAME Wi-Fi network** as your main computer
- Check Wi-Fi settings to confirm you're on the same network

### Step 2: Open Web Browser
- Open any web browser:
  - **Phone/Tablet:** Chrome, Safari, Firefox, or any browser app
  - **Computer:** Chrome, Firefox, Edge, Safari, etc.

### Step 3: Type the URL
In the browser address bar, type:

```
http://YOUR_IP_ADDRESS/POS-ETIVAC
```

**Replace `YOUR_IP_ADDRESS` with your computer's IP address**

**Example:**
- If your computer's IP is `192.168.1.100`, type:
  ```
  http://192.168.1.100/POS-ETIVAC
  ```
- If your computer's IP is `192.168.0.50`, type:
  ```
  http://192.168.0.50/POS-ETIVAC
  ```

### Step 4: Press Enter/Go
- Press Enter (on computer) or tap Go (on phone/tablet)
- Wait a few seconds for the page to load

### Step 5: Login
- You should see the **EtivacSilog POS Login Page**
- Enter your credentials:
  - **Username:** `admin`
  - **Password:** `admin123`
- Click **Login**

### Step 6: Start Using!
- You're now logged in and can use the POS system!
- All features work the same as on the main computer

---

## How to Find Your Computer's IP Address

### On Your Main Computer:
1. Press `Windows Key + R`
2. Type `cmd` and press Enter
3. Type `ipconfig` and press Enter
4. Look for **"IPv4 Address"** (e.g., `192.168.1.100`)
5. **Write this down** or take a photo with your phone

### Or Use the Helper Page:
1. On your main computer, open browser
2. Go to: `http://localhost/POS-ETIVAC/network_info.php`
3. This page will show your IP address automatically
4. Copy the URL shown on that page

---

## Step-by-Step for Different Devices:

### 📱 On Android Phone:
1. Open **Chrome** or any browser app
2. Tap the address bar at the top
3. Type: `http://192.168.1.100/POS-ETIVAC` (use your actual IP)
4. Tap **Go** or the arrow button
5. Login with admin/admin123

### 📱 On iPhone/iPad:
1. Open **Safari** or Chrome app
2. Tap the address bar at the top
3. Type: `http://192.168.1.100/POS-ETIVAC` (use your actual IP)
4. Tap **Go**
5. Login with admin/admin123

### 💻 On Another Computer:
1. Open any web browser (Chrome, Firefox, Edge)
2. Click the address bar
3. Type: `http://192.168.1.100/POS-ETIVAC` (use your actual IP)
4. Press Enter
5. Login with admin/admin123

---

## Troubleshooting:

### "Can't connect" or "Page won't load"
- ✅ Check both devices are on **same Wi-Fi network**
- ✅ Check main computer's XAMPP Apache is **running** (green in XAMPP)
- ✅ Check IP address is correct
- ✅ Try typing IP address only first: `http://192.168.1.100` (should show XAMPP dashboard)

### "Connection timed out"
- ✅ Check Windows Firewall is allowing port 80
- ✅ Check XAMPP is running on main computer
- ✅ Make sure main computer is not in sleep mode

### "Page not found" or "404 Error"
- ✅ Make sure you typed: `/POS-ETIVAC` (with capital letters)
- ✅ Check the folder name matches exactly
- ✅ Try: `http://YOUR_IP/POS-ETIVAC/index.php`

### "This site can't be reached"
- ✅ Check IP address is correct
- ✅ Try pinging the IP from other device (if possible)
- ✅ Make sure main computer is on and not sleeping

---

## Save for Easy Access:

### On Phone/Tablet:
1. After successfully accessing the site
2. **Bookmark it:**
   - Tap the menu (three dots) → **Bookmark** or **Add to Home Screen**
3. **Add to Home Screen:**
   - Tap menu → **Add to Home Screen**
   - Now you have an app-like icon on your home screen!

### On Computer:
1. **Bookmark it:**
   - Press `Ctrl + D` (or `Cmd + D` on Mac)
   - Or click the star icon in browser
2. **Create Desktop Shortcut:**
   - Right-click on the page → Create Shortcut
   - Or drag the bookmark to desktop

---

## Quick Checklist:

Before accessing from other device, make sure:

- [ ] Main computer is ON and not sleeping
- [ ] XAMPP Apache is running (green in XAMPP Control Panel)
- [ ] Both devices are on same Wi-Fi network
- [ ] You know the main computer's IP address
- [ ] Windows Firewall allows port 80 (or temporarily disabled for testing)
- [ ] XAMPP is configured to allow external connections

---

## Example URLs:

Replace `192.168.1.100` with your actual IP:

```
http://192.168.1.100/POS-ETIVAC
http://192.168.1.100/POS-ETIVAC/index.php
http://192.168.1.100/POS-ETIVAC/login.php
```

---

## Security Reminder:

⚠️ **Important:**
- Only use on **trusted networks** (your home/office Wi-Fi)
- **Don't use on public Wi-Fi**
- Change default password from `admin123` to something secure
- Consider setting a static IP address so it doesn't change

---

## That's It!

Once you can access it, you can use the POS system from any device on your network just like you would on the main computer! 🎉

**Need help finding your IP?** Visit `http://localhost/POS-ETIVAC/network_info.php` on your main computer!

