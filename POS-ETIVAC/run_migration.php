<?php
require_once 'db/config.php';

$conn = getDBConnection();

$success = false;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Disable foreign key checks temporarily
        $conn->query("SET FOREIGN_KEY_CHECKS = 0");
        
        // Update the status enum to include 'pending'
        $alter_query = "ALTER TABLE `orders` MODIFY COLUMN `status` ENUM('pending', 'completed', 'void') NOT NULL DEFAULT 'pending'";
        if ($conn->query($alter_query)) {
            // Update existing orders to 'completed' if they don't have void status
            $update_query = "UPDATE `orders` SET `status` = 'completed' WHERE (`status` = 'completed' OR (`status` IS NULL AND `void_reason` IS NULL))";
            $conn->query($update_query);
            
            $success = true;
            $message = "Migration completed successfully! 'pending' status is now available.";
        } else {
            $message = "Failed to run migration: " . $conn->error;
        }
        
        // Re-enable foreign key checks
        $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migration Result</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
        <?php if ($success): ?>
            <div class="text-center">
                <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
                <h1 class="text-2xl font-bold text-green-600 mb-2">Migration Successful!</h1>
                <p class="text-gray-600 mb-6"><?php echo htmlspecialchars($message); ?></p>
                <a href="check_database.php" class="inline-block px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Check Database Status
                </a>
            </div>
        <?php else: ?>
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-6xl text-red-500 mb-4"></i>
                <h1 class="text-2xl font-bold text-red-600 mb-2">Migration Failed</h1>
                <p class="text-gray-600 mb-6"><?php echo htmlspecialchars($message); ?></p>
                <a href="check_database.php" class="inline-block px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Go Back
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if ($success): ?>
    <script>
        Swal.fire({
            title: 'Success!',
            text: 'Migration completed successfully',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = 'check_database.php';
        });
    </script>
    <?php endif; ?>
</body>
</html>

