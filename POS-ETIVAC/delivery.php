<?php
$page_title = 'Delivery Management';
require_once 'db/config.php';
require_once 'includes/header.php';

// Check if admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

?>

<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Delivery Fee Information</h1>
    
    <!-- Delivery Fee Structure -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">Delivery Fee Formula</h2>
        <div class="bg-blue-50 p-4 rounded-lg">
            <div class="space-y-3">
                <p class="text-lg font-semibold text-blue-800">Distance-Based Pricing</p>
                <div class="bg-white p-3 rounded border border-blue-200">
                    <p class="font-mono text-sm text-gray-800 mb-2">
                        <strong>Formula:</strong> 1st km = ₱15, Additional km = ₱10
                    </p>
                    <p class="font-mono text-sm text-gray-800">
                        <strong>Calculation:</strong> If distance ≤ 1 km: Fee = ₱15.00<br>
                        If distance > 1 km: Fee = ₱15.00 + ((distance - 1) × ₱10.00)
                    </p>
                </div>
                <div class="mt-4 pt-4 border-t border-blue-200">
                    <p class="font-semibold text-gray-800 mb-2">Examples:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                        <div>0.5 km = ₱15.00</div>
                        <div>1.0 km = ₱15.00</div>
                        <div>2.0 km = ₱25.00 (₱15 + ₱10)</div>
                        <div>3.5 km = ₱40.00 (₱15 + ₱25)</div>
                        <div>5.0 km = ₱55.00 (₱15 + ₱40)</div>
                        <div>10.0 km = ₱105.00 (₱15 + ₱90)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Usage Information -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">How to Use</h2>
        <div class="space-y-2 text-gray-700">
            <p><strong>1.</strong> Enter the delivery location in the "Location" field</p>
            <p><strong>2.</strong> Enter the distance in kilometers in the "km" field</p>
            <p><strong>3.</strong> The delivery fee will be automatically calculated based on the formula</p>
            <p class="mt-4 text-sm text-gray-600">
                <strong>Note:</strong> The delivery fee is automatically calculated in the POS interface. This formula cannot be customized.
            </p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

