<?php
// Get server IP address
$server_ip = $_SERVER['SERVER_ADDR'] ?? 'Not available';
$server_name = $_SERVER['SERVER_NAME'] ?? 'localhost';
$remote_addr = $_SERVER['REMOTE_ADDR'] ?? 'Not available';

// Try to get local network IP
$local_ip = 'Not detected';
if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    // Windows - try to get IP
    $output = shell_exec('ipconfig');
    if (preg_match('/IPv4 Address[^:]*:[\s]*([0-9.]+)/i', $output, $matches)) {
        $local_ip = $matches[1];
    }
} else {
    // Linux/Mac
    $local_ip = shell_exec("hostname -I | awk '{print $1}'");
    $local_ip = trim($local_ip);
}

// Get all possible IPs
$all_ips = [];
if (isset($_SERVER['SERVER_ADDR'])) {
    $all_ips[] = $_SERVER['SERVER_ADDR'];
}
if ($local_ip !== 'Not detected' && $local_ip !== '') {
    $all_ips[] = $local_ip;
}
$all_ips = array_unique($all_ips);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Network Information - POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-lg p-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">🌐 Network Access Information</h1>
        
        <div class="space-y-6">
            <!-- Your IP Addresses -->
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
                <h2 class="text-xl font-bold mb-3 text-gray-800">Your Computer's IP Address(es):</h2>
                <?php if (!empty($all_ips)): ?>
                    <?php foreach ($all_ips as $ip): ?>
                        <div class="mb-2">
                            <code class="text-2xl font-bold text-yellow-700 bg-white px-4 py-2 rounded border-2 border-yellow-300">
                                <?php echo htmlspecialchars($ip); ?>
                            </code>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-600">Could not detect IP address automatically.</p>
                    <p class="text-sm text-gray-500 mt-2">
                        <strong>Manual method:</strong> Press Windows Key + R, type "cmd", then type "ipconfig"
                    </p>
                <?php endif; ?>
            </div>
            
            <!-- Access URLs -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                <h2 class="text-xl font-bold mb-3 text-gray-800">Access URLs for Other Devices:</h2>
                <?php if (!empty($all_ips)): ?>
                    <?php foreach ($all_ips as $ip): ?>
                        <div class="mb-3">
                            <p class="text-sm text-gray-600 mb-1">Copy this URL to access from other devices:</p>
                            <div class="flex items-center gap-2">
                                <code class="flex-1 text-lg font-mono bg-white px-4 py-2 rounded border-2 border-blue-300 text-blue-700" id="url-<?php echo $ip; ?>">
                                    http://<?php echo htmlspecialchars($ip); ?>/POS-ETIVAC
                                </code>
                                <button onclick="copyToClipboard('url-<?php echo $ip; ?>')" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-600">Replace YOUR_IP with your computer's IP address:</p>
                    <code class="block text-lg font-mono bg-white px-4 py-2 rounded border-2 border-blue-300 text-blue-700 mt-2">
                        http://YOUR_IP/POS-ETIVAC
                    </code>
                <?php endif; ?>
            </div>
            
            <!-- Quick Setup Checklist -->
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                <h2 class="text-xl font-bold mb-3 text-gray-800">Quick Setup Checklist:</h2>
                <ul class="space-y-2 text-gray-700">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mr-2 mt-1"></i>
                        <span>XAMPP Apache is running (green in XAMPP Control Panel)</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mr-2 mt-1"></i>
                        <span>Both devices are on the same Wi-Fi network</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mr-2 mt-1"></i>
                        <span>Windows Firewall allows port 80 (or temporarily disabled for testing)</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mr-2 mt-1"></i>
                        <span>XAMPP httpd.conf has "Require all granted" (not "Require local")</span>
                    </li>
                </ul>
            </div>
            
            <!-- Instructions -->
            <div class="bg-gray-50 border rounded-lg p-4">
                <h2 class="text-lg font-bold mb-2 text-gray-800">Step-by-Step Instructions:</h2>
                <ol class="list-decimal list-inside space-y-2 text-gray-700">
                    <li>Make sure XAMPP Apache is running</li>
                    <li>Configure XAMPP (see detailed guide below)</li>
                    <li>On your phone/tablet, open a web browser</li>
                    <li>Type the URL shown above (replace with your IP if needed)</li>
                    <li>Login with: <strong>admin</strong> / <strong>admin123</strong></li>
                </ol>
            </div>
            
            <!-- What to Do on Other Device -->
            <div class="bg-purple-50 border-l-4 border-purple-500 p-4 rounded">
                <h2 class="text-xl font-bold mb-3 text-gray-800">📱 What to Do on Other Device:</h2>
                <div class="space-y-3 text-gray-700">
                    <div>
                        <strong>1. Connect to Same Wi-Fi</strong>
                        <p class="text-sm text-gray-600 ml-4">Make sure phone/tablet is on the same network</p>
                    </div>
                    <div>
                        <strong>2. Open Browser</strong>
                        <p class="text-sm text-gray-600 ml-4">Chrome, Safari, Firefox - any browser works</p>
                    </div>
                    <div>
                        <strong>3. Type URL:</strong>
                        <code class="block text-sm bg-white px-3 py-2 rounded border mt-1 ml-4">
                            http://<?php echo !empty($all_ips) ? htmlspecialchars($all_ips[0]) : 'YOUR_IP'; ?>/POS-ETIVAC
                        </code>
                    </div>
                    <div>
                        <strong>4. Login:</strong>
                        <p class="text-sm text-gray-600 ml-4">Username: <strong>admin</strong> | Password: <strong>admin123</strong></p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="ACCESS_FROM_OTHER_DEVICE.md" target="_blank" class="text-purple-600 hover:text-purple-800 underline">
                        📖 See detailed guide for other device →
                    </a>
                </div>
            </div>
            
            <!-- Links to Guides -->
            <div class="flex flex-wrap gap-3 mt-6">
                <a href="FIREWALL_SETUP_GUIDE.md" target="_blank" class="flex-1 min-w-[200px] px-4 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 font-semibold text-center">
                    <i class="fas fa-shield-alt"></i> Firewall Setup Guide
                </a>
                <a href="NETWORK_ACCESS_GUIDE.md" target="_blank" class="flex-1 min-w-[200px] px-4 py-3 bg-yellow-500 text-gray-900 rounded-lg hover:bg-yellow-600 font-semibold text-center">
                    <i class="fas fa-book"></i> Full Detailed Guide
                </a>
                <a href="QUICK_NETWORK_SETUP.md" target="_blank" class="flex-1 min-w-[200px] px-4 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 font-semibold text-center">
                    <i class="fas fa-bolt"></i> Quick Setup
                </a>
                <a href="index.php" class="px-4 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 font-semibold">
                    <i class="fas fa-home"></i> Back to POS
                </a>
            </div>
        </div>
    </div>
    
    <script>
        function copyToClipboard(elementId) {
            const element = document.getElementById(elementId);
            const text = element.textContent.trim();
            
            navigator.clipboard.writeText(text).then(function() {
                // Show success message
                const button = event.target.closest('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> Copied!';
                button.classList.add('bg-green-600');
                button.classList.remove('bg-blue-600');
                
                setTimeout(function() {
                    button.innerHTML = originalHTML;
                    button.classList.remove('bg-green-600');
                    button.classList.add('bg-blue-600');
                }, 2000);
            }).catch(function(err) {
                alert('Failed to copy. Please copy manually: ' + text);
            });
        }
    </script>
</body>
</html>

