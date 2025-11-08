# Windows Firewall Setup - Detailed Guide

## Method 1: Using Windows Firewall with Advanced Security (wf.msc)

### Step-by-Step:

1. **Open Windows Firewall:**
   - Press `Windows Key + R`
   - Type: `wf.msc`
   - Press Enter
   - You should see "Windows Defender Firewall with Advanced Security"

2. **Create New Rule:**
   - Look at the **left panel** - you'll see "Inbound Rules"
   - Click on **"Inbound Rules"** (in the left sidebar)
   - Look at the **right panel** - you'll see "Actions" section
   - Click **"New Rule..."** (it's in the right panel under "Actions")

3. **Rule Type:**
   - Select **"Port"** (first option)
   - Click **"Next"**

4. **Protocol and Ports:**
   - Select **"TCP"**
   - Select **"Specific local ports"**
   - Type: `80`
   - Click **"Next"**

5. **Action:**
   - Select **"Allow the connection"**
   - Click **"Next"**

6. **Profile:**
   - Check **ALL THREE boxes:**
     - ✅ Domain
     - ✅ Private
     - ✅ Public
   - Click **"Next"**

7. **Name:**
   - Name: `XAMPP Apache Port 80`
   - Description: `Allow Apache web server access from network`
   - Click **"Finish"**

---

## Method 2: Using Windows Settings (Easier Alternative)

### For Windows 10/11:

1. **Open Windows Settings:**
   - Press `Windows Key + I`
   - Or click Start Menu → Settings

2. **Go to Firewall:**
   - Click **"Privacy & Security"** (or search "Firewall")
   - Click **"Windows Security"**
   - Click **"Firewall & network protection"**

3. **Advanced Settings:**
   - Scroll down and click **"Advanced settings"**
   - This opens the same window as Method 1
   - Follow steps 2-7 from Method 1 above

---

## Method 3: Quick Allow Through Windows Defender (Simplest)

### Windows 10/11:

1. **Open Windows Security:**
   - Press `Windows Key + I`
   - Go to **"Privacy & Security"** → **"Windows Security"**
   - Click **"Firewall & network protection"**

2. **Allow an App:**
   - Click **"Allow an app through firewall"** (or "Allow an app or feature through Windows Defender Firewall")
   - Click **"Change settings"** button (top right)
   - Click **"Allow another app..."** button

3. **Add Apache:**
   - Click **"Browse..."**
   - Navigate to: `C:\xampp\apache\bin\`
   - Select **"httpd.exe"**
   - Click **"Add"**
   - Make sure both **Private** and **Public** are checked
   - Click **"OK"**

---

## Method 4: Temporarily Disable Firewall (For Testing Only)

⚠️ **Only use this to test if firewall is the problem!**

1. **Open Windows Security:**
   - Press `Windows Key + I`
   - Go to **"Privacy & Security"** → **"Windows Security"**
   - Click **"Firewall & network protection"**

2. **Disable Temporarily:**
   - Click on your active network (Domain network, Private network, or Public network)
   - Toggle **"Windows Defender Firewall"** to **OFF**
   - Test if you can access from other device
   - **IMPORTANT:** Turn it back ON after testing!

---

## Method 5: Using Command Prompt (Advanced)

1. **Open Command Prompt as Administrator:**
   - Press `Windows Key + X`
   - Select **"Windows PowerShell (Admin)"** or **"Command Prompt (Admin)"**
   - Click **"Yes"** when prompted

2. **Run Command:**
   ```
   netsh advfirewall firewall add rule name="XAMPP Apache" dir=in action=allow protocol=TCP localport=80
   ```

3. **Press Enter** - Rule is created!

---

## Visual Guide - What You Should See:

### In wf.msc (Windows Firewall with Advanced Security):

**Left Panel:**
- Windows Defender Firewall with Advanced Security
  - Inbound Rules ← **Click this first!**
  - Outbound Rules
  - Connection Security Rules
  - Monitoring

**Right Panel (after clicking Inbound Rules):**
- Actions
  - New Rule... ← **Click this!**
  - Filter by Profile
  - Filter by State
  - etc.

---

## Troubleshooting:

### "I don't see 'New Rule' button"
- Make sure you clicked **"Inbound Rules"** in the LEFT panel first
- The "New Rule" button appears in the RIGHT panel under "Actions"

### "I can't find wf.msc"
- Try: `Windows Key + S` → search "firewall" → "Windows Defender Firewall with Advanced Security"
- Or: Control Panel → System and Security → Windows Defender Firewall → Advanced settings

### "The rule doesn't work"
- Make sure you selected **"Allow the connection"** (not Block)
- Make sure you checked all three profiles (Domain, Private, Public)
- Try Method 3 (Allow app through firewall) instead

### "Still can't access from other device"
- Try temporarily disabling firewall (Method 4) to test
- If it works with firewall off, the rule wasn't created correctly
- Check if antivirus software is also blocking (some have their own firewall)

---

## Verify Rule Was Created:

1. In `wf.msc`, click **"Inbound Rules"**
2. Look for a rule named **"XAMPP Apache Port 80"** (or whatever you named it)
3. It should show:
   - **Enabled:** Yes
   - **Action:** Allow
   - **Protocol:** TCP
   - **Local Port:** 80

---

## Alternative: Use Different Port

If port 80 is causing issues, you can use port 8080:

1. **Change Apache Port:**
   - XAMPP Control Panel → Apache Config → httpd.conf
   - Change `Listen 80` to `Listen 8080`
   - Change `ServerName localhost:80` to `ServerName localhost:8080`
   - Save and restart Apache

2. **Add Firewall Rule for Port 8080:**
   - Follow Method 1, but use port `8080` instead of `80`

3. **Access from other device:**
   - `http://YOUR_IP:8080/POS-ETIVAC`

---

## Quick Test:

After creating the rule, test if it works:

1. On another device, try accessing: `http://YOUR_IP/POS-ETIVAC`
2. If you see the login page → Success! ✅
3. If you get "Connection refused" or timeout → Firewall might still be blocking

---

**Need more help?** Try Method 3 (Allow app through firewall) - it's usually the easiest!

