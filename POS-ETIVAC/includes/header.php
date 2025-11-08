<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>EtivacSilog POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Dark mode styles */
        .dark-mode {
            background-color: #1a1a1a;
            color: #e5e5e5;
        }
        .dark-mode .bg-white {
            background-color: #2d2d2d !important;
            color: #e5e5e5;
        }
        .dark-mode .bg-gray-100 {
            background-color: #1a1a1a !important;
        }
        .dark-mode .bg-gray-50 {
            background-color: #2d2d2d !important;
        }
        .dark-mode .text-gray-800 {
            color: #e5e5e5 !important;
        }
        .dark-mode .text-gray-700 {
            color: #d1d1d1 !important;
        }
        .dark-mode .text-gray-600 {
            color: #b3b3b3 !important;
        }
        .dark-mode .text-gray-500 {
            color: #999 !important;
        }
        .dark-mode .border-gray-200 {
            border-color: #404040 !important;
        }
        .dark-mode .border-gray-300 {
            border-color: #404040 !important;
        }
        .dark-mode input, .dark-mode select, .dark-mode textarea {
            background-color: #2d2d2d !important;
            color: #e5e5e5 !important;
            border-color: #404040 !important;
        }
        .dark-mode table {
            color: #e5e5e5;
        }
        .dark-mode .shadow-md {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2) !important;
        }
    </style>
    <script>
        // Dark mode functionality
        (function() {
            const darkMode = localStorage.getItem('darkMode') === 'true';
            if (darkMode) {
                document.documentElement.classList.add('dark-mode');
            }
        })();
        
        function toggleDarkMode() {
            const html = document.documentElement;
            html.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', html.classList.contains('dark-mode'));
        }
    </script>
</head>
<body class="bg-gray-100 transition-colors duration-200">
    <nav class="bg-yellow-500 dark:bg-yellow-600 text-gray-900 shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <h1 class="text-xl font-bold">🍳 EtivacSilog POS</h1>
                    <span class="text-sm bg-yellow-400 dark:bg-yellow-500 px-2 py-1 rounded text-gray-900"><?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="index.php" class="hover:text-yellow-100 transition">
                        <i class="fas fa-home"></i> POS
                    </a>
                    <a href="kitchen.php" class="hover:text-yellow-100 transition">
                        <i class="fas fa-utensils"></i> Kitchen
                    </a>
                    <a href="sales.php" class="hover:text-yellow-100 transition">
                        <i class="fas fa-chart-line"></i> Sales
                    </a>
                    <a href="expenses.php" class="hover:text-yellow-100 transition">
                        <i class="fas fa-money-bill-wave"></i> Expenses
                    </a>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="dashboard.php" class="hover:text-yellow-100 transition">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="add_product.php" class="hover:text-yellow-100 transition">
                            <i class="fas fa-box"></i> Products
                        </a>
                    <?php endif; ?>
                    <button onclick="toggleDarkMode()" class="hover:text-yellow-100 transition" title="Toggle Dark Mode">
                        <i class="fas fa-moon" id="dark-mode-icon"></i>
                    </button>
                    <a href="logout.php" class="hover:text-red-200 transition">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <script>
        // Update dark mode icon
        function updateDarkModeIcon() {
            const icon = document.getElementById('dark-mode-icon');
            if (document.documentElement.classList.contains('dark-mode')) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            }
        }
        updateDarkModeIcon();
        // Update icon when toggled
        const originalToggle = toggleDarkMode;
        toggleDarkMode = function() {
            originalToggle();
            updateDarkModeIcon();
        };
    </script>
    <main class="container mx-auto px-4 py-6">

