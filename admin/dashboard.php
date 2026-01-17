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
            // Delete related data first (adjust based on your schema with foreign keys)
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

// --- Fetch Dashboard Statistics ---
$stats = ['total_users' => 0, 'students' => 0, 'parents' => 0, 'admins' => 0, 'games_completed' => 0, 'badges_earned' => 0];
$role_counts = $conn->query("SELECT role_id, COUNT(*) as count FROM users GROUP BY role_id")->fetchAll(PDO::FETCH_KEY_PAIR);
$stats['admins'] = $role_counts[1] ?? 0;
$stats['students'] = $role_counts[2] ?? 0;
$stats['parents'] = $role_counts[4] ?? 0;
$stats['total_users'] = array_sum($role_counts);
$stats['games_completed'] = $conn->query("SELECT COUNT(*) FROM student_scores")->fetchColumn();
$stats['badges_earned'] = $conn->query("SELECT COUNT(*) FROM student_badges")->fetchColumn();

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
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root { --primary: #6a11cb; --secondary: #2575fc; --danger: #ff4b5c; --text-dark: #333; --text-light: #777; --bg-light: #f4f6fb; --card-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { 
            background: white; padding: 25px; border-radius: 15px; box-shadow: var(--card-shadow); display: flex; align-items: center; gap: 20px; 
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #F70A1C, #FBCACD);
            background-origin: border-box; background-clip: padding-box, border-box;
        }
        .stat-icon { font-size: 24px; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; }
        .stat-info .value { font-size: 24px; font-weight: 700; }
        .stat-info .label { font-size: 14px; color: var(--text-light); }
        .main-layout { display: grid; grid-template-columns: 1fr 350px; gap: 30px; align-items: start; }
        .card { 
            background: white; border-radius: 15px; box-shadow: var(--card-shadow); 
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #F70A1C, #FBCACD);
            background-origin: border-box; background-clip: padding-box, border-box;
        }
        .card-header { padding: 20px; border-bottom: 1px solid #f0f0f0; font-size: 18px; font-weight: 600; }
        .card-body { padding: 20px; }
        .action-btn { display: flex; align-items: center; gap: 15px; width: 100%; padding: 15px; margin-bottom: 15px; background: #f8f9fa; border: none; border-radius: 12px; cursor: pointer; text-decoration: none; color: var(--text-dark); font-size: 14px; font-weight: 500; box-sizing: border-box; transition: background-color 0.2s; }
        .action-btn:hover { background: #eef2f7; }
        .action-btn i { font-size: 18px; width: 25px; text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #f0f0f0; }
        th { font-size: 13px; text-transform: uppercase; color: var(--text-light); }
        .role-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; color: white; }
        .role-admin { background: var(--danger); }
        .role-student { background: var(--secondary); }
        .role-parent { background: #f39c12; }
        .role-teacher { background: #27ae60; }
        .action-delete { background: none; border: none; color: var(--danger); cursor: pointer; font-size: 16px; }
        .message { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .message.success { background: #d4edda; color: #155724; }
        .message.error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/admin_navbar.php'; ?>

<div class="container">
    <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- Stat Cards -->
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-icon" style="background: #2575fc;"><i class="fa fa-users"></i></div><div class="stat-info"><div class="value"><?php echo $stats['total_users']; ?></div><div class="label">Total Users</div></div></div>
        <div class="stat-card"><div class="stat-icon" style="background: #3498db;"><i class="fa fa-user-graduate"></i></div><div class="stat-info"><div class="value"><?php echo $stats['students']; ?></div><div class="label">Students</div></div></div>
        <div class="stat-card"><div class="stat-icon" style="background: #f39c12;"><i class="fa fa-user-shield"></i></div><div class="stat-info"><div class="value"><?php echo $stats['parents']; ?></div><div class="label">Parents</div></div></div>
        <div class="stat-card"><div class="stat-icon" style="background: #e74c3c;"><i class="fa fa-user-secret"></i></div><div class="stat-info"><div class="value"><?php echo $stats['admins']; ?></div><div class="label">Admins</div></div></div>
        <div class="stat-card"><div class="stat-icon" style="background: #27ae60;"><i class="fa fa-gamepad"></i></div><div class="stat-info"><div class="value"><?php echo $stats['games_completed']; ?></div><div class="label">Games Completed</div></div></div>
        <div class="stat-card"><div class="stat-icon" style="background: #9b59b6;"><i class="fa fa-medal"></i></div><div class="stat-info"><div class="value"><?php echo $stats['badges_earned']; ?></div><div class="label">Badges Earned</div></div></div>
    </div>

    <div class="main-layout">
        <!-- User Management Table -->
        <div class="user-management card">
            <div class="card-header">User Management</div>
            <div class="card-body" style="padding: 0;">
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
                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user and all their data? This action cannot be undone.');" style="display:inline;">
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

        <!-- Quick Actions -->
        <div class="quick-actions-panel">
            <div class="card">
                <div class="card-header">Quick Actions</div>
                <div class="card-body">
                    <a href="analytics.php" class="action-btn"><i class="fa fa-chart-pie" style="color: #2575fc;"></i> View System Analytics</a>
                    <a href="users.php" class="action-btn"><i class="fa fa-users-cog" style="color: #27ae60;"></i> Manage All Users</a>
                    <a href="settings.php" class="action-btn"><i class="fa fa-tools" style="color: #f39c12;"></i> System Settings</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>