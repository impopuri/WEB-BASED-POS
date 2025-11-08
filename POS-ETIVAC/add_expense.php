<?php
$page_title = 'Add Expense';
require_once 'db/config.php';
require_once 'includes/header.php';

$conn = getDBConnection();

// Get expense categories (common categories)
$categories = [
    'Ingredients',
    'Utilities',
    'Rent',
    'Salaries',
    'Equipment',
    'Maintenance',
    'Supplies',
    'Transportation',
    'Marketing',
    'Other'
];

$conn->close();
?>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Add Daily Expense</h1>
            <a href="expenses.php" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 font-semibold">
                <i class="fas fa-arrow-left"></i> Back to Expenses
            </a>
        </div>

        <form id="expense-form" class="space-y-4">
            <!-- Date -->
            <div>
                <label for="expense-date" class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input type="date" id="expense-date" name="date" value="<?php echo date('Y-m-d'); ?>" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
            </div>

            <!-- Category -->
            <div>
                <label for="expense-category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select id="expense-category" name="category" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Description -->
            <div>
                <label for="expense-description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="expense-description" name="description" rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                          placeholder="Enter expense description..." required></textarea>
            </div>

            <!-- Amount -->
            <div>
                <label for="expense-amount" class="block text-sm font-medium text-gray-700 mb-1">Amount (₱)</label>
                <input type="number" id="expense-amount" name="amount" step="0.01" min="0.01" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                       placeholder="0.00" required>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold shadow-md hover:shadow-lg transition">
                    <i class="fas fa-save"></i> Save Expense
                </button>
                <button type="button" onclick="document.getElementById('expense-form').reset(); document.getElementById('expense-date').value = '<?php echo date('Y-m-d'); ?>';" 
                        class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 font-semibold">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('expense-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    Swal.fire({
        title: 'Saving Expense...',
        text: 'Please wait',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch('save_expense.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Success!',
                text: 'Expense saved successfully',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'expenses.php';
            });
        } else {
            Swal.fire('Error', data.message || 'Failed to save expense', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'An error occurred', 'error');
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>

