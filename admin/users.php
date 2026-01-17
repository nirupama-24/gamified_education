<?php
session_start();
require_once "../config/db.php";

// --- Authentication & Role Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php?error=access_denied");
    exit;
}

$message = '';
$message_type = '';

// --- Handle User Deletion ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $user_id_to_delete = $_POST['user_id'];
    if ($user_id_to_delete == $_SESSION['user_id']) {
        $message = "Error: You cannot delete your own account.";
        $message_type = 'error';
    } else {
        // Use a transaction to ensure data integrity
        $conn->beginTransaction();
        try {
            // Delete related data first
            $conn->prepare("DELETE FROM student_scores WHERE student_id = ?")->execute([$user_id_to_delete]);
            $conn->prepare("DELETE FROM student_badges WHERE user_id = ?")->execute([$user_id_to_delete]);
            $conn->prepare("DELETE FROM parent_children WHERE parent_id = ? OR child_id = ?")->execute([$user_id_to_delete, $user_id_to_delete]);
            
            // Finally, delete the user
            $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt->execute([$user_id_to_delete]);
            
            $conn->commit();
            $message = "User successfully deleted.";
            $message_type = 'success';
        } catch (Exception $e) {
            $conn->rollBack();
            $message = "Failed to delete user: " . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// --- Fetch Users for Table ---
$users = $conn->query("
    SELECT u.user_id, u.full_name, u.username, u.role_id, u.created_at, s.standard_name 
    FROM users u 
    LEFT JOIN standards s ON u.standard_id = s.standard_id 
    ORDER BY u.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

$role_map = [
    1 => ['name' => 'Admin', 'class' => 'role-admin'],
    2 => ['name' => 'Student', 'class' => 'role-student'],
    3 => ['name' => 'Teacher', 'class' => 'role-teacher'],
    4 => ['name' => 'Parent', 'class' => 'role-parent']
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root { --primary: #6a11cb; --secondary: #2575fc; --danger: #ff4b5c; --text-dark: #333; --text-light: #777; --bg-light: #f4f6fb; --card-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        .card { 
            background: white; border-radius: 15px; box-shadow: var(--card-shadow); 
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #F70A1C, #FBCACD);
            background-origin: border-box; background-clip: padding-box, border-box;
        }
        .card-header { padding: 20px; border-bottom: 1px solid #f0f0f0; font-size: 18px; font-weight: 600; display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #f0f0f0; }
        th { font-size: 13px; text-transform: uppercase; color: var(--text-light); background: #f9f9f9; }
        .role-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; color: white; }
        .role-admin { background: var(--danger); }
        .role-student { background: var(--secondary); }
        .role-parent { background: #f39c12; }
        .role-teacher { background: #27ae60; }
        .action-delete { background: none; border: none; color: var(--danger); cursor: pointer; font-size: 16px; transition: transform 0.2s; }
        .action-delete:hover { transform: scale(1.1); }
        .message { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .message.success { background: #d4edda; color: #155724; }
        .message.error { background: #f8d7da; color: #721c24; }
        .page-header { margin-bottom: 20px; }
    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/admin_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Manage Users</h1>
        <p style="color: var(--text-light);">View and manage all registered users.</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <span>All Users (<?php echo count($users); ?>)</span>
        </div>
        <div class="card-body">
            <table>
                <thead>
                    <tr><th>Name</th><th>Username</th><th>Role</th><th>Grade</th><th>Joined</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td>
                            <?php $role = $role_map[$user['role_id']] ?? ['name' => 'Unknown', 'class' => '']; ?>
                            <span class="role-badge <?php echo $role['class']; ?>"><?php echo $role['name']; ?></span>
                        </td>
                        <td><?php echo $user['role_id'] == 2 ? htmlspecialchars($user['standard_name'] ?? 'N/A') : 'N/A'; ?></td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                <button type="submit" name="delete_user" class="action-delete" title="Delete User"><i class="fa fa-trash-alt"></i></button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>