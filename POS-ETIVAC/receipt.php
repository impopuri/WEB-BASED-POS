<?php
require_once 'db/config.php';
require_once 'includes/header.php';

$order_id = intval($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    header('Location: index.php');
    exit;
}

$conn = getDBConnection();
$order_query = "SELECT o.*, u.username as cashier_name 
                FROM orders o 
                LEFT JOIN users u ON o.cashier_id = u.id 
                WHERE o.id = ?";
$order_stmt = $conn->prepare($order_query);
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    $order_stmt->close();
    $conn->close();
    header('Location: index.php');
    exit;
}

$order = $order_result->fetch_assoc();
$order_stmt->close();

// Get order items
$items_query = "SELECT * FROM order_items WHERE order_id = ? ORDER BY id";
$items_stmt = $conn->prepare($items_query);
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
$items = [];
while ($row = $items_result->fetch_assoc()) {
    $items[] = $row;
}
$items_stmt->close();
$conn->close();
?>

<div id="receipt-container" class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8">
    <!-- Receipt Header -->
    <div class="text-center mb-6 border-b pb-4">
        <h1 class="text-3xl font-bold text-gray-800">EtivacSilog</h1>
        <p class="text-sm text-gray-600 mt-1">H. Maquinay St. (Looban) Brgy 8, Carmona Cavite</p>
        <p class="text-xs text-gray-500 mt-1">Tel: +63 976 294 8420</p>
        <p class="text-xs text-gray-500">Facebook: etvcslg</p>
    </div>
    
    <!-- Receipt Info -->
    <div class="mb-4 space-y-1 text-sm">
        <div class="flex justify-between">
            <span class="font-semibold">Order #:</span>
            <span><?php echo htmlspecialchars($order['order_number']); ?></span>
        </div>
        <div class="flex justify-between">
            <span class="font-semibold">Date:</span>
            <span><?php echo date('M d, Y h:i A', strtotime($order['date'])); ?></span>
        </div>
        <?php if (!empty($order['customer_name'])): ?>
        <div class="flex justify-between">
            <span class="font-semibold">Customer:</span>
            <span><?php echo htmlspecialchars($order['customer_name']); ?></span>
        </div>
        <?php endif; ?>
        <div class="flex justify-between">
            <span class="font-semibold">Cashier:</span>
            <span><?php echo htmlspecialchars($order['cashier_name'] ?? 'N/A'); ?></span>
        </div>
        <div class="flex justify-between">
            <span class="font-semibold">Payment:</span>
            <span><?php echo htmlspecialchars($order['payment_method']); ?></span>
        </div>
    </div>
    
    <!-- Items -->
    <div class="border-t border-b py-4 my-4">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Item</th>
                    <th class="text-center py-2">Qty</th>
                    <th class="text-right py-2">Price</th>
                    <th class="text-right py-2">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr class="border-b">
                    <td class="py-2"><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td class="text-center py-2"><?php echo $item['quantity']; ?></td>
                    <td class="text-right py-2">₱<?php echo number_format($item['price'], 2); ?></td>
                    <td class="text-right py-2">₱<?php echo number_format($item['subtotal'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Totals -->
    <div class="space-y-2 text-sm mb-4">
        <div class="flex justify-between">
            <span>Subtotal:</span>
            <span>₱<?php echo number_format($order['subtotal'], 2); ?></span>
        </div>
        <?php if ($order['delivery_fee'] > 0): ?>
        <div class="flex justify-between">
            <span>Delivery Fee:</span>
            <span>₱<?php echo number_format($order['delivery_fee'], 2); ?></span>
        </div>
        <?php endif; ?>
        <div class="flex justify-between text-lg font-bold border-t pt-2">
            <span>Total:</span>
            <span>₱<?php echo number_format($order['total'], 2); ?></span>
        </div>
        <?php if ($order['payment_method'] === 'Cash'): ?>
        <div class="flex justify-between">
            <span>Received:</span>
            <span>₱<?php echo number_format($order['received'], 2); ?></span>
        </div>
        <div class="flex justify-between font-bold">
            <span>Change:</span>
            <span>₱<?php echo number_format($order['change_amount'], 2); ?></span>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Footer -->
    <div class="text-center border-t pt-4 mt-4">
        <p class="text-sm text-gray-600">Thank you for your order!</p>
        <p class="text-xs text-gray-500 mt-2"><?php echo date('Y'); ?> EtivacSilog. All rights reserved.</p>
    </div>
    
    <!-- Action Buttons -->
    <div id="receipt-buttons" class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-3">
        <button onclick="window.print()" class="px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold shadow-md hover:shadow-lg transition">
            <i class="fas fa-print"></i> Print
        </button>
        <button id="save-png-btn" onclick="saveAsPNG()" class="px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold shadow-md hover:shadow-lg transition">
            <i class="fas fa-download"></i> Save PNG
        </button>
        <button id="share-btn" onclick="shareReceipt()" class="px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-semibold shadow-md hover:shadow-lg transition">
            <i class="fas fa-share-alt"></i> Share
        </button>
        <a href="index.php" class="px-4 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-center font-semibold shadow-md hover:shadow-lg transition">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<!-- html2canvas library for PNG conversion -->
<script>
// Global flag to track loading state
window.html2canvasLoading = false;
window.html2canvasLoaded = false;

// Function to check if html2canvas is actually available
function isHtml2CanvasReady() {
    return typeof html2canvas !== 'undefined' && typeof html2canvas === 'function';
}

// Fallback loader for html2canvas with proper callbacks
function loadHtml2CanvasFallback(callback) {
    console.warn('Primary html2canvas CDN failed, trying fallback...');
    const script = document.createElement('script');
    script.src = 'https://unpkg.com/html2canvas@1.4.1/dist/html2canvas.min.js';
    script.crossOrigin = 'anonymous';
    script.onload = function() {
        console.log('html2canvas loaded from unpkg.com');
        // Wait a bit to ensure html2canvas is available
        setTimeout(function() {
            window.html2canvasLoaded = true;
            if (callback) callback();
        }, 200);
    };
    script.onerror = function() {
        console.warn('unpkg.com failed, trying jsdelivr...');
        // Try one more fallback
        const script2 = document.createElement('script');
        script2.src = 'https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js';
        script2.crossOrigin = 'anonymous';
        script2.onload = function() {
            console.log('html2canvas loaded from jsdelivr.net');
            // Wait a bit to ensure html2canvas is available
            setTimeout(function() {
                window.html2canvasLoaded = true;
                if (callback) callback();
            }, 200);
        };
        script2.onerror = function() {
            console.error('All html2canvas CDN sources failed');
            window.html2canvasLoading = false;
            if (callback) callback(false);
        };
        document.head.appendChild(script2);
    };
    document.head.appendChild(script);
}

// Load html2canvas from primary CDN
(function() {
    const script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js';
    script.crossOrigin = 'anonymous';
    script.referrerPolicy = 'no-referrer';
    script.onload = function() {
        console.log('html2canvas loaded from cdnjs.cloudflare.com');
        // Wait a bit to ensure html2canvas is available
        setTimeout(function() {
            window.html2canvasLoaded = true;
        }, 200);
    };
    script.onerror = function() {
        loadHtml2CanvasFallback();
    };
    document.head.appendChild(script);
})();
</script>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #receipt-container, #receipt-container * {
        visibility: visible;
    }
    #receipt-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    button, a {
        display: none !important;
    }
}

#receipt-container {
    background: white;
}
</style>

<script>
// Helper function to load html2canvas library
function loadHtml2CanvasLibrary() {
    return new Promise((resolve, reject) => {
        // Check if already loaded
        if (isHtml2CanvasReady()) {
            resolve();
            return;
        }
        
        // If already loaded flag is set, wait a bit and check again
        if (window.html2canvasLoaded) {
            let attempts = 0;
            const checkInterval = setInterval(() => {
                if (isHtml2CanvasReady()) {
                    clearInterval(checkInterval);
                    resolve();
                } else if (attempts++ > 10) {
                    clearInterval(checkInterval);
                    reject(new Error('html2canvas failed to initialize'));
                }
            }, 100);
            return;
        }
        
        // Check if script is already being loaded
        const existingScript = document.querySelector('script[src*="html2canvas"]');
        if (existingScript && !existingScript.onload) {
            // Wait for it to load
            existingScript.onload = () => {
                setTimeout(() => {
                    if (isHtml2CanvasReady()) {
                        resolve();
                    } else {
                        reject(new Error('html2canvas loaded but not available'));
                    }
                }, 100);
            };
            existingScript.onerror = () => {
                loadHtml2CanvasFallback((success) => {
                    if (success !== false && isHtml2CanvasReady()) {
                        resolve();
                    } else {
                        reject(new Error('Failed to load html2canvas'));
                    }
                });
            };
            return;
        }
        
        // Load from primary CDN
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js';
        script.crossOrigin = 'anonymous';
        script.referrerPolicy = 'no-referrer';
        script.onload = () => {
            setTimeout(() => {
                if (isHtml2CanvasReady()) {
                    window.html2canvasLoaded = true;
                    resolve();
                } else {
                    reject(new Error('html2canvas loaded but not available'));
                }
            }, 100);
        };
        script.onerror = () => {
            loadHtml2CanvasFallback((success) => {
                if (success !== false && isHtml2CanvasReady()) {
                    resolve();
                } else {
                    reject(new Error('Failed to load html2canvas from all CDNs'));
                }
            });
        };
        document.head.appendChild(script);
    });
}

// Save receipt as PNG
async function saveAsPNG() {
    // Check if html2canvas is loaded, wait for it if needed
    if (!isHtml2CanvasReady()) {
        // Try to wait for the library to load
        let attempts = 0;
        const maxAttempts = 15;
        
        while (!isHtml2CanvasReady() && attempts < maxAttempts) {
            await new Promise(resolve => setTimeout(resolve, 200));
            attempts++;
        }
        
        // If still not loaded, try to load it manually
        if (!isHtml2CanvasReady()) {
            console.warn('html2canvas not loaded, attempting to load...');
            try {
                await loadHtml2CanvasLibrary();
                
                // Wait a bit more after loading
                await new Promise(resolve => setTimeout(resolve, 300));
            } catch (error) {
                console.error('Failed to load html2canvas:', error);
            }
        }
        
        // Final check
        if (!isHtml2CanvasReady()) {
            Swal.fire({
                title: 'Error',
                text: 'PNG library not loaded. Please check your internet connection and refresh the page.',
                icon: 'error',
                confirmButtonText: 'Refresh Page',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.reload();
                }
            });
            return;
        }
    }
    
    const receipt = document.getElementById('receipt-container');
    if (!receipt) {
        Swal.fire({
            title: 'Error',
            text: 'Receipt container not found.',
            icon: 'error'
        });
        return;
    }
    
    // Show loading message
    Swal.fire({
        title: 'Generating PNG',
        text: 'Please wait...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Get buttons container to exclude it
    const buttonsContainer = document.getElementById('receipt-buttons');
    const buttonsHeight = buttonsContainer ? buttonsContainer.offsetHeight : 0;
    
    // Configure html2canvas options
    const options = {
        backgroundColor: '#ffffff',
        scale: 2, // Higher quality
        useCORS: true,
        logging: false,
        width: receipt.offsetWidth,
        height: receipt.scrollHeight - buttonsHeight,
        windowWidth: receipt.scrollWidth,
        windowHeight: receipt.scrollHeight - buttonsHeight,
        ignoreElements: function(element) {
            // Exclude the buttons container
            return element.id === 'receipt-buttons' || element.closest('#receipt-buttons') !== null;
        }
    };
    
    html2canvas(receipt, options).then(function(canvas) {
        // Convert canvas to blob
        canvas.toBlob(function(blob) {
            if (!blob) {
                Swal.fire({
                    title: 'Error',
                    text: 'Failed to create PNG file.',
                    icon: 'error'
                });
                return;
            }
            
            // Create download link
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'receipt_<?php echo htmlspecialchars($order['order_number']); ?>_<?php echo date('Y-m-d'); ?>.png';
            link.style.display = 'none';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            
            // Close loading
            Swal.close();
            
            // Show success message
            Swal.fire({
                title: 'Success!',
                text: 'Receipt saved as PNG',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }, 'image/png');
    }).catch(function(error) {
        console.error('Error generating PNG:', error);
        Swal.close();
        Swal.fire({
            title: 'Error',
            text: 'Failed to generate PNG: ' + error.message,
            icon: 'error'
        });
    });
}

// Share receipt
async function shareReceipt() {
    // Check if html2canvas is loaded, wait for it if needed
    if (!isHtml2CanvasReady()) {
        // Try to wait for the library to load
        let attempts = 0;
        const maxAttempts = 15;
        
        while (!isHtml2CanvasReady() && attempts < maxAttempts) {
            await new Promise(resolve => setTimeout(resolve, 200));
            attempts++;
        }
        
        // If still not loaded, try to load it manually
        if (!isHtml2CanvasReady()) {
            console.warn('html2canvas not loaded, attempting to load...');
            try {
                await loadHtml2CanvasLibrary();
                
                // Wait a bit more after loading
                await new Promise(resolve => setTimeout(resolve, 300));
            } catch (error) {
                console.error('Failed to load html2canvas:', error);
            }
        }
        
        // Final check
        if (!isHtml2CanvasReady()) {
            Swal.fire({
                title: 'Error',
                text: 'Share library not loaded. Please check your internet connection and refresh the page.',
                icon: 'error',
                confirmButtonText: 'Refresh Page',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.reload();
                }
            });
            return;
        }
    }
    
    const receipt = document.getElementById('receipt-container');
    if (!receipt) {
        Swal.fire({
            title: 'Error',
            text: 'Receipt container not found.',
            icon: 'error'
        });
        return;
    }
    
    // Show loading
    Swal.fire({
        title: 'Preparing to share...',
        text: 'Please wait...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    try {
        // Get buttons container to exclude it
        const buttonsContainer = document.getElementById('receipt-buttons');
        const buttonsHeight = buttonsContainer ? buttonsContainer.offsetHeight : 0;
        
        // Convert receipt to canvas first
        const options = {
            backgroundColor: '#ffffff',
            scale: 2,
            useCORS: true,
            logging: false,
            width: receipt.offsetWidth,
            height: receipt.scrollHeight - buttonsHeight,
            windowWidth: receipt.scrollWidth,
            windowHeight: receipt.scrollHeight - buttonsHeight,
            ignoreElements: function(element) {
                // Exclude the buttons container
                return element.id === 'receipt-buttons' || element.closest('#receipt-buttons') !== null;
            }
        };
        
        const canvas = await html2canvas(receipt, options);
        
        // Convert canvas to blob
        const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
        
        // Prepare share data
        const file = new File([blob], 'receipt_<?php echo htmlspecialchars($order['order_number']); ?>.png', { type: 'image/png' });
        
        // Check if Web Share API is supported
        if (navigator.share && navigator.canShare && navigator.canShare({ files: [file] })) {
            // Use Web Share API (mobile devices)
            await navigator.share({
                title: 'Receipt - <?php echo htmlspecialchars($order['order_number']); ?>',
                text: 'Receipt from EtivacSilog - Order #<?php echo htmlspecialchars($order['order_number']); ?>',
                files: [file]
            });
            
            Swal.close();
            Swal.fire({
                title: 'Shared!',
                text: 'Receipt shared successfully',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        } else if (navigator.share) {
            // Fallback: share without file (text only)
            await navigator.share({
                title: 'Receipt - <?php echo htmlspecialchars($order['order_number']); ?>',
                text: 'Receipt from EtivacSilog\nOrder #<?php echo htmlspecialchars($order['order_number']); ?>\nTotal: ₱<?php echo number_format($order['total'], 2); ?>\nDate: <?php echo date('M d, Y h:i A', strtotime($order['date'])); ?>'
            });
            
            Swal.close();
            Swal.fire({
                title: 'Shared!',
                text: 'Receipt information shared',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            // Fallback: download PNG and show share options
            Swal.close();
            
            // Download the PNG first
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'receipt_<?php echo htmlspecialchars($order['order_number']); ?>_<?php echo date('Y-m-d'); ?>.png';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            
            // Show share options
            Swal.fire({
                title: 'Share Receipt',
                html: `
                    <p class="mb-4">Receipt saved! You can now share it:</p>
                    <div class="space-y-2 text-left">
                        <p><strong>Option 1:</strong> The PNG file has been downloaded. You can share it from your device.</p>
                        <p><strong>Option 2:</strong> Copy the receipt details:</p>
                        <div class="bg-gray-100 p-3 rounded text-sm" id="receipt-text">
                            EtivacSilog Receipt<br>
                            Order #<?php echo htmlspecialchars($order['order_number']); ?><br>
                            Date: <?php echo date('M d, Y h:i A', strtotime($order['date'])); ?><br>
                            Total: ₱<?php echo number_format($order['total'], 2); ?>
                        </div>
                        <button onclick="copyReceiptText()" class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 mt-2">
                            Copy Text
                        </button>
                    </div>
                `,
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'OK'
            });
        }
    } catch (error) {
        console.error('Error sharing:', error);
        Swal.close();
        
        if (error.name === 'AbortError') {
            // User cancelled share
            return;
        }
        
        // Fallback: try to generate and download PNG
        try {
            // Get buttons container to exclude it
            const buttonsContainer = document.getElementById('receipt-buttons');
            const buttonsHeight = buttonsContainer ? buttonsContainer.offsetHeight : 0;
            
            const options = {
                backgroundColor: '#ffffff',
                scale: 2,
                useCORS: true,
                logging: false,
                width: receipt.offsetWidth,
                height: receipt.offsetHeight - buttonsHeight,
                ignoreElements: function(element) {
                    // Exclude the buttons container
                    return element.id === 'receipt-buttons' || element.closest('#receipt-buttons') !== null;
                }
            };
            
            html2canvas(receipt, options).then(function(canvas) {
                canvas.toBlob(function(blob) {
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = 'receipt_<?php echo htmlspecialchars($order['order_number']); ?>_<?php echo date('Y-m-d'); ?>.png';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    URL.revokeObjectURL(url);
                    
                    Swal.fire({
                        title: 'Downloaded',
                        text: 'Receipt saved as PNG. You can share it manually.',
                        icon: 'info'
                    });
                }, 'image/png');
            });
        } catch (err) {
            Swal.fire({
                title: 'Error',
                text: 'Failed to share receipt. Please try saving as PNG instead.',
                icon: 'error'
            });
        }
    }
}

// Verify buttons are visible on page load
document.addEventListener('DOMContentLoaded', function() {
    const saveBtn = document.getElementById('save-png-btn');
    const shareBtn = document.getElementById('share-btn');
    
    if (saveBtn) {
        saveBtn.style.display = 'block';
        saveBtn.style.visibility = 'visible';
        saveBtn.style.opacity = '1';
    }
    
    if (shareBtn) {
        shareBtn.style.display = 'block';
        shareBtn.style.visibility = 'visible';
        shareBtn.style.opacity = '1';
    }
    
    // Check if html2canvas is loaded after a short delay
    setTimeout(function() {
        if (!isHtml2CanvasReady()) {
            console.warn('html2canvas library not loaded yet, attempting to load...');
            loadHtml2CanvasLibrary().then(function() {
                console.log('html2canvas library loaded successfully');
            }).catch(function(error) {
                console.error('Failed to load html2canvas library:', error);
            });
        } else {
            console.log('html2canvas library is loaded');
        }
    }, 500);
});

// Also check when window is fully loaded
window.addEventListener('load', function() {
    setTimeout(function() {
        if (!isHtml2CanvasReady()) {
            console.warn('html2canvas still not loaded after page load, attempting to load...');
            loadHtml2CanvasLibrary().then(function() {
                console.log('html2canvas loaded successfully after page load');
            }).catch(function(error) {
                console.error('Failed to load html2canvas after page load:', error);
            });
        } else {
            console.log('html2canvas is ready');
        }
    }, 1000);
});

// Copy receipt text to clipboard
function copyReceiptText() {
    const receiptText = document.getElementById('receipt-text').innerText;
    
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(receiptText).then(function() {
            Swal.fire({
                title: 'Copied!',
                text: 'Receipt text copied to clipboard',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }).catch(function(err) {
            console.error('Failed to copy:', err);
            Swal.fire({
                title: 'Error',
                text: 'Failed to copy text',
                icon: 'error'
            });
        });
    } else {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = receiptText;
        textArea.style.position = 'fixed';
        textArea.style.opacity = '0';
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            Swal.fire({
                title: 'Copied!',
                text: 'Receipt text copied to clipboard',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        } catch (err) {
            Swal.fire({
                title: 'Error',
                text: 'Failed to copy text',
                icon: 'error'
            });
        }
        document.body.removeChild(textArea);
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>

