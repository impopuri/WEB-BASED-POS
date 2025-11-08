<?php
require_once 'db/config.php';

$conn = getDBConnection();

$success = false;
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_users') {
        try {
            // Start transaction
            $conn->begin_transaction();
            
            // Delete default users
            $delete_query = "DELETE FROM users WHERE username IN ('admin', 'cashier')";
            if ($conn->query($delete_query)) {
                $deleted = $conn->affected_rows;
                
                // Create new user: Robin
                $username = 'Robin';
                $password = 'etivacsilog123';
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = 'admin'; // Set as admin, change to 'cashier' if needed
                
                $insert_query = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($insert_query);
                $stmt->bind_param("sss", $username, $hashed_password, $role);
                
                if ($stmt->execute()) {
                    $conn->commit();
                    $success = true;
                    $message = "Successfully removed default accounts and created user 'Robin'!";
                } else {
                    $conn->rollback();
                    $errors[] = "Failed to create new user: " . $conn->error;
                }
                $stmt->close();
            } else {
                $conn->rollback();
                $errors[] = "Failed to delete default users: " . $conn->error;
            }
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "Error: " . $e->getMessage();
        }
    }
}

// Get current users
$users_query = "SELECT id, username, role, created_at FROM users ORDER BY id";
$users_result = $conn->query($users_query);
$current_users = [];
while ($row = $users_result->fetch_assoc()) {
    $current_users[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Users - POS System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow-lg p-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">👤 Update User Accounts</h1>
        
        <?php if ($success): ?>
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-500 text-2xl mr-3"></i>
                    <div>
                        <p class="text-green-700 font-semibold"><?php echo htmlspecialchars($message); ?></p>
                        <p class="text-sm text-green-600 mt-1">
                            <strong>New Login Credentials:</strong><br>
                            Username: <strong>Robin</strong><br>
                            Password: <strong>etivacsilog123</strong>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <?php foreach ($errors as $error): ?>
                    <p class="text-red-700"><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Current Users -->
        <div class="mb-6">
            <h2 class="text-xl font-bold mb-3 text-gray-800">Current Users:</h2>
            <?php if (empty($current_users)): ?>
                <p class="text-gray-500">No users found in database.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-4 py-2 text-left">ID</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Username</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Role</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($current_users as $user): ?>
                                <tr>
                                    <td class="border border-gray-300 px-4 py-2"><?php echo $user['id']; ?></td>
                                    <td class="border border-gray-300 px-4 py-2 font-semibold"><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td class="border border-gray-300 px-4 py-2">
                                        <span class="px-2 py-1 rounded text-xs <?php echo $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'; ?>">
                                            <?php echo htmlspecialchars($user['role']); ?>
                                        </span>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-sm text-gray-600">
                                        <?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Update Form -->
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded mb-6">
            <h2 class="text-lg font-bold mb-3 text-gray-800">⚠️ Update User Accounts</h2>
            <p class="text-sm text-gray-700 mb-4">
                This will:
            </p>
            <ul class="list-disc list-inside text-sm text-gray-700 mb-4 space-y-1">
                <li>Delete default accounts: <strong>admin</strong> and <strong>cashier</strong></li>
                <li>Create new user: <strong>Robin</strong> with password <strong>etivacsilog123</strong></li>
                <li>Set role as <strong>admin</strong></li>
            </ul>
            <p class="text-sm text-red-600 font-semibold mb-4">
                ⚠️ Warning: You will not be able to login with old credentials after this!
            </p>
            
            <form method="POST" action="" onsubmit="return confirm('Are you sure? This will delete default accounts and create new user. You will need to login with new credentials.');">
                <input type="hidden" name="action" value="update_users">
                <button type="submit" class="w-full px-6 py-3 bg-yellow-500 text-gray-900 rounded-lg hover:bg-yellow-600 font-semibold shadow-md">
                    <i class="fas fa-user-edit"></i> Remove Default Accounts & Create User 'Robin'
                </button>
            </form>
        </div>
        
        <!-- New Login Info -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded mb-6">
            <h2 class="text-lg font-bold mb-2 text-gray-800">📝 New Login Credentials:</h2>
            <div class="space-y-2 text-gray-700">
                <p><strong>Username:</strong> <code class="bg-white px-2 py-1 rounded">Robin</code></p>
                <p><strong>Password:</strong> <code class="bg-white px-2 py-1 rounded">etivacsilog123</code></p>
                <p><strong>Role:</strong> <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-sm">admin</span></p>
            </div>
        </div>
        
        <!-- Links -->
        <div class="flex gap-3">
            <a href="index.php" class="flex-1 px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 font-semibold text-center">
                <i class="fas fa-home"></i> Back to POS
            </a>
            <a href="login.php" class="flex-1 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 font-semibold text-center">
                <i class="fas fa-sign-in-alt"></i> Go to Login
            </a>
        </div>
    </div>
    
    <?php if ($success): ?>
    <script>
        Swal.fire({
            title: 'Success!',
            html: '<p>Default accounts removed and new user created!</p><p class="mt-2"><strong>New Login:</strong><br>Username: <strong>Robin</strong><br>Password: <strong>etivacsilog123</strong></p>',
            icon: 'success',
            confirmButtonText: 'Go to Login'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'login.php';
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>

