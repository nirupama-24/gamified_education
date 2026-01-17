<?php
session_start();
require_once "../config/db.php";

// --- Authentication Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../auth/login.php");
    exit;
}

$parent_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// --- POST Request Handling ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle Linking a Child
    if (isset($_POST['link_child'])) {
        $child_username = trim($_POST['child_username']);
        if (!empty($child_username)) {
            $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = :username AND role_id = 2");
            $stmt->execute([':username' => $child_username]);
            $child = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$child) {
                $message = "Student with that username not found.";
                $message_type = 'error';
            } else {
                $child_id = $child['user_id'];
                $stmt = $conn->prepare("SELECT parent_id FROM parent_children WHERE child_id = :cid");
                $stmt->execute([':cid' => $child_id]);
                $existing_link = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existing_link) {
                    $message = ($existing_link['parent_id'] == $parent_id) ? "This child is already linked to your account." : "This child is already linked to another parent.";
                    $message_type = 'error';
                } else {
                    $stmt = $conn->prepare("INSERT INTO parent_children (parent_id, child_id) VALUES (:pid, :cid)");
                    $stmt->execute([':pid' => $parent_id, ':cid' => $child_id]);
                    $message = "Child successfully linked!";
                    $message_type = 'success';
                }
            }
        }
    }

    // Handle Unlinking a Child
    if (isset($_POST['unlink_child'])) {
        $child_to_unlink = $_POST['child_id'];
        $stmt = $conn->prepare("DELETE FROM parent_children WHERE parent_id = :pid AND child_id = :cid");
        $stmt->execute([':pid' => $parent_id, ':cid' => $child_to_unlink]);
        $message = "Child successfully unlinked.";
        $message_type = 'success';
    }
}

// --- Data Fetching ---
$stmt = $conn->prepare("SELECT child_id FROM parent_children WHERE parent_id = :pid");
$stmt->execute([':pid' => $parent_id]);
$child_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

$children_count = count($child_ids);
$summary = ['total_points' => 0, 'games_completed' => 0, 'total_badges' => 0];
$children_details = [];

if ($children_count > 0) {
    $placeholders = implode(',', array_fill(0, $children_count, '?'));

    // Summary Card Data
    $stmt = $conn->prepare("SELECT SUM(total_points) FROM leaderboard WHERE student_id IN ($placeholders)");
    $stmt->execute($child_ids);
    $summary['total_points'] = $stmt->fetchColumn() ?: 0;

    $stmt = $conn->prepare("SELECT COUNT(*) FROM student_scores WHERE student_id IN ($placeholders)");
    $stmt->execute($child_ids);
    $summary['games_completed'] = $stmt->fetchColumn() ?: 0;

    $stmt = $conn->prepare("SELECT COUNT(*) FROM student_badges WHERE user_id IN ($placeholders)");
    $stmt->execute($child_ids);
    $summary['total_badges'] = $stmt->fetchColumn() ?: 0;

    // Detailed Child Data
    $sql = "
        SELECT 
            u.user_id, u.full_name, u.username, st.standard_name,
            COALESCE(l.total_points, 0) as total_points,
            (SELECT COUNT(*) FROM student_scores WHERE student_id = u.user_id) as games_played,
            (SELECT COUNT(*) FROM student_badges WHERE user_id = u.user_id) as badges_earned
        FROM users u
        JOIN parent_children pc ON u.user_id = pc.child_id
        LEFT JOIN standards st ON u.standard_id = st.standard_id
        LEFT JOIN leaderboard l ON u.user_id = l.student_id
        WHERE pc.parent_id = ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$parent_id]);
    $children_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Children</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root { --primary: #6a11cb; --secondary: #2575fc; --text-dark: #333; --text-light: #777; --bg-light: #f4f6fb; --card-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
        .summary-card { background: white; padding: 25px; border-radius: 15px; box-shadow: var(--card-shadow); text-align: center; border: 4px solid transparent; background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F); background-origin: border-box; background-clip: padding-box, border-box; }
        .summary-val { font-size: 28px; font-weight: 700; color: var(--secondary); margin-bottom: 5px; }
        .summary-label { font-size: 14px; color: var(--text-light); }
        .main-content { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: start; }
        .card { background: white; border-radius: 15px; box-shadow: var(--card-shadow); border: 4px solid transparent; background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F); background-origin: border-box; background-clip: padding-box, border-box; }
        .card-header { padding: 20px; border-bottom: 1px solid #f0f0f0; }
        .card-header h2 { margin: 0; font-size: 20px; }
        .card-body { padding: 20px; }
        .form-group { display: flex; gap: 10px; margin-top: 15px; }
        .form-group input { flex-grow: 1; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; outline-color: var(--secondary); }
        .form-group button { background: var(--secondary); color: white; border: none; padding: 12px 20px; border-radius: 8px; font-size: 16px; cursor: pointer; }
        .message { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .child-card { margin-bottom: 20px; }
        .child-card-header { display: flex; align-items: center; gap: 15px; padding: 15px; }
        .child-avatar { width: 50px; height: 50px; background: #eee; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 20px; font-weight: bold; color: #555; flex-shrink: 0; }
        .child-info h3 { margin: 0; font-size: 16px; }
        .child-info p { margin: 0; color: var(--text-light); font-size: 13px; }
        .unlink-btn { margin-left: auto; background: none; border: none; color: #e74c3c; cursor: pointer; font-size: 14px; }
        .child-card-body { padding: 15px; border-top: 1px solid #f0f0f0; }
        .child-stats { display: flex; justify-content: space-around; text-align: center; margin-bottom: 15px; }
        .stat-item .val { font-weight: 700; font-size: 16px; }
        .stat-item .label { font-size: 11px; color: var(--text-light); }
        .progress-track { background: #f0f0f0; height: 8px; border-radius: 8px; overflow: hidden; margin-bottom: 15px; }
        .progress-fill { height: 100%; background: var(--secondary); border-radius: 8px; }
        .child-actions { display: flex; gap: 20px; margin-top: 20px; }
        .child-actions .action-btn { 
            flex: 1; 
            text-align: center; 
            padding: 15px; 
            font-size: 16px; 
            font-weight: 600; 
            border-radius: 12px; 
            text-decoration: none; 
            color: white; 
            position: relative; 
            z-index: 1; 
            transition: transform 0.2s;
            background-clip: padding-box;
            border: 4px solid transparent; 
        }
        .child-actions .action-btn:hover { transform: translateY(-3px); }
        .child-actions .action-btn::before { content: ''; position: absolute; top: -4px; right: -4px; bottom: -4px; left: -4px; z-index: -1; border-radius: 16px; background: linear-gradient(45deg, #EADDB7, #F4918F); }
        .btn-progress { background-color: #3498db; }
        .btn-report { background-color: #9b59b6; }
        @media (max-width: 900px) { .main-content { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/parent_navbar.php'; ?>

<div class="container">
    <!-- Summary Cards -->
    <div class="summary-grid">
        <div class="summary-card"><div class="summary-val"><?php echo $children_count; ?></div><div class="summary-label">Children</div></div>
        <div class="summary-card"><div class="summary-val"><?php echo number_format($summary['total_points']); ?></div><div class="summary-label">Total Points</div></div>
        <div class="summary-card"><div class="summary-val"><?php echo $summary['games_completed']; ?></div><div class="summary-label">Games Completed</div></div>
        <div class="summary-card"><div class="summary-val"><?php echo $summary['total_badges']; ?></div><div class="summary-label">Total Badges</div></div>
    </div>

    <div class="main-content">
        <div class="children-section">
            <div class="card">
                <div class="card-header"><h2>My Children</h2></div>
                <div class="card-body">
                    <?php if ($children_count > 0): ?>
                        <?php foreach ($children_details as $child): ?>
                            <?php
                                $level = floor($child['total_points'] / 100) + 1;
                                $progress_percent = $child['total_points'] % 100;
                            ?>
                            <div class="child-card">
                                <div class="child-card-header">
                                    <div class="child-avatar"><?php echo strtoupper(substr($child['full_name'], 0, 1)); ?></div>
                                    <div class="child-info">
                                        <h3><?php echo htmlspecialchars($child['full_name']); ?></h3>
                                        <p>@<?php echo htmlspecialchars($child['username']); ?></p>
                                    </div>
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to unlink this child?');">
                                        <input type="hidden" name="child_id" value="<?php echo $child['user_id']; ?>">
                                        <button type="submit" name="unlink_child" class="unlink-btn" title="Unlink Child"><i class="fa-solid fa-link-slash"></i></button>
                                    </form>
                                </div>
                                <div class="child-card-body">
                                    <div class="child-stats">
                                        <div class="stat-item"><div class="val"><?php echo $child['total_points']; ?></div><div class="label">Points</div></div>
                                        <div class="stat-item"><div class="val"><?php echo $child['games_played']; ?></div><div class="label">Games</div></div>
                                        <div class="stat-item"><div class="val"><?php echo $child['badges_earned']; ?></div><div class="label">Badges</div></div>
                                    </div>
                                    <div class="progress-track" title="Level <?php echo $level; ?> Progress">
                                        <div class="progress-fill" style="width: <?php echo $progress_percent; ?>%;"></div>
                                    </div>
                                    <div class="child-actions">
                                        <a href="child_progress.php?child_id=<?php echo $child['user_id']; ?>" class="action-btn btn-progress">View Progress</a>
                                        <a href="child_report.php?child_id=<?php echo $child['user_id']; ?>" class="action-btn btn-report">View Reports</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No children linked yet. Use the form to add your child.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="link-section">
            <div class="card">
                <div class="card-header"><h2><i class="fa-solid fa-plus-circle"></i> Link Child Account</h2></div>
                <div class="card-body">
                    <p>Enter your child's username to add them to your dashboard.</p>
                    <?php if ($message): ?>
                        <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <input type="text" name="child_username" placeholder="Child's Username" required>
                            <button type="submit" name="link_child">Link</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>