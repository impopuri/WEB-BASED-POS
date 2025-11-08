<?php
require_once 'db/config.php';

$conn = getDBConnection();

$success = false;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['run'])) {
    try {
        // Check if table already exists
        $table_check = $conn->query("SHOW TABLES LIKE 'expenses'");
        if ($table_check->num_rows > 0) {
            $success = true;
            $message = "Expenses table already exists!";
        } else {
            // Create expenses table
            $create_table = "CREATE TABLE IF NOT EXISTS `expenses` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `date` date NOT NULL,
              `category` varchar(100) NOT NULL,
              `description` text NOT NULL,
              `amount` decimal(10,2) NOT NULL,
              `created_by` int(11) DEFAULT NULL,
              `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `date` (`date`),
              KEY `category` (`category`),
              KEY `created_by` (`created_by`),
              CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            if ($conn->query($create_table)) {
                $success = true;
                $message = "Expenses table created successfully!";
            } else {
                $message = "Failed to create table: " . $conn->error;
            }
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Check current status
$table_check = $conn->query("SHOW TABLES LIKE 'expenses'");
$table_exists = $table_check->num_rows > 0;

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses Migration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold mb-6">💰 Expenses Table Migration</h1>
        
        <?php if ($table_exists): ?>
            <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">
                            <strong>✅ Expenses table exists!</strong> You can now use the expense tracking system.
                        </p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400 text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            <strong>⚠️ Expenses table not found!</strong> Click the button below to create it.
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                <p class="text-sm text-blue-700"><?php echo htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>
        
        <div class="space-y-4">
            <div class="border rounded-lg p-4 bg-gray-50">
                <h2 class="font-bold mb-2">What this migration does:</h2>
                <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                    <li>Creates the <code>expenses</code> table</li>
                    <li>Sets up fields for date, category, description, amount</li>
                    <li>Links expenses to users (who recorded them)</li>
                    <li>Adds proper indexes for performance</li>
                </ul>
            </div>
            
            <?php if (!$table_exists): ?>
                <form method="POST" action="run_expenses_migration.php" onsubmit="return confirm('This will create the expenses table. Continue?');">
                    <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold shadow-md">
                        <i class="fas fa-database"></i> Create Expenses Table
                    </button>
                </form>
            <?php endif; ?>
            
            <div class="flex gap-3">
                <a href="expenses.php" class="flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold text-center">
                    <i class="fas fa-money-bill-wave"></i> Go to Expenses
                </a>
                <a href="index.php" class="flex-1 px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-semibold text-center">
                    <i class="fas fa-home"></i> Back to POS
                </a>
            </div>
        </div>
    </div>
    
    <?php if ($success && $table_exists): ?>
    <script>
        Swal.fire({
            title: 'Success!',
            text: 'Expenses table is ready to use',
            icon: 'success',
            confirmButtonText: 'Go to Expenses'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'expenses.php';
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>

