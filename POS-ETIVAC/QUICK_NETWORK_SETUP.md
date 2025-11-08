# Quick Network Setup - 5 Minutes

## Fast Setup Steps:

### 1. Find Your IP Address:
```
Windows Key + R → type "cmd" → type "ipconfig"
Look for "IPv4 Address" (e.g., 192.168.1.100)
```

### 2. Configure XAMPP:
1. XAMPP Control Panel → Apache **Config** → **httpd.conf**
2. Search: `Listen 80` (make sure it's just `Listen 80`, not `127.0.0.1:80`)
3. Search: `<Directory "C:/xampp/htdocs">`
4. Make sure it says: `Require all granted`
5. Save and **Restart Apache**

### 3. Allow Firewall (Choose Easiest Method):

**Method A - Through Windows Settings (Easiest):**
1. Windows Key + I → Privacy & Security → Windows Security
2. Firewall & network protection → Allow an app through firewall
3. Change settings → Allow another app → Browse
4. Go to: `C:\xampp\apache\bin\` → Select `httpd.exe` → Add → OK

**Method B - Through Firewall Advanced (wf.msc):**
1. Windows Key + R → type "wf.msc" → Enter
2. Click "Inbound Rules" (left panel)
3. Click "New Rule..." (right panel under Actions)
4. Port → TCP → Port 80 → Allow → Check all boxes → Finish

**Method C - Command Prompt (Fast):**
1. Windows Key + X → Windows PowerShell (Admin)
2. Run: `netsh advfirewall firewall add rule name="XAMPP Apache" dir=in action=allow protocol=TCP localport=80`

**See FIREWALL_SETUP_GUIDE.md for detailed instructions with screenshots!**

### 4. Access from Other Device:
```
Open browser on phone/tablet/other computer
Type: http://YOUR_IP_ADDRESS/POS-ETIVAC
Example: http://192.168.1.100/POS-ETIVAC
```

### 5. Login:
```
Username: admin
Password: admin123
```

**Done!** ✅

---

## Troubleshooting:

**Can't access?**
- Check both devices on same Wi-Fi
- Check XAMPP Apache is running (green)
- Try disabling firewall temporarily to test
- Check IP address hasn't changed (run `ipconfig` again)

**Still not working?**
- See detailed guide: `NETWORK_ACCESS_GUIDE.md`

