<?php
session_start();
require_once "../config/db.php";

// --- Authentication Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../auth/login.php");
    exit;
}

$parent_id = $_SESSION['user_id'];

// --- Data Fetching ---

// 1. Get all linked children IDs
$stmt = $conn->prepare("SELECT child_id FROM parent_children WHERE parent_id = :pid");
$stmt->execute([':pid' => $parent_id]);
$child_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

$children_count = count($child_ids);
$summary = [
    'games_played' => 0,
    'badges_earned' => 0,
    'avg_progress' => 0
];
$children_details = [];

if ($children_count > 0) {
    $child_placeholders = implode(',', array_fill(0, $children_count, '?'));

    // 2. Fetch Summary Card Data
    // Total Games Played
    $stmt = $conn->prepare("SELECT COUNT(*) FROM student_scores WHERE student_id IN ($child_placeholders)");
    $stmt->execute($child_ids);
    $summary['games_played'] = $stmt->fetchColumn();

    // Total Badges Earned
    $stmt = $conn->prepare("SELECT COUNT(*) FROM student_badges WHERE user_id IN ($child_placeholders)");
    $stmt->execute($child_ids);
    $summary['badges_earned'] = $stmt->fetchColumn();

    // 3. Fetch Individual Child Progress
    $sql = "
        SELECT 
            u.user_id,
            u.full_name,
            st.standard_name,
            (SELECT COUNT(*) FROM student_scores WHERE student_id = u.user_id) as games_played,
            (SELECT COALESCE(AVG(score), 0) FROM student_scores WHERE student_id = u.user_id) as avg_score,
            (SELECT COUNT(*) FROM student_badges WHERE user_id = u.user_id) as badges_earned,
            (SELECT MAX(created_at) FROM student_scores WHERE student_id = u.user_id) as last_activity
        FROM users u
        LEFT JOIN standards st ON u.standard_id = st.standard_id
        WHERE u.user_id IN ($child_placeholders)
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute($child_ids);
    $children_details = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate average progress
    $total_games_available = $conn->query("SELECT COUNT(*) FROM games")->fetchColumn();
    $total_progress_sum = 0;
    foreach($children_details as $child) {
        $completed_games = $conn->prepare("SELECT COUNT(DISTINCT game_id) FROM student_scores WHERE student_id = ?");
        $completed_games->execute([$child['user_id']]);
        $child_completed_count = $completed_games->fetchColumn();
        $child_progress = ($total_games_available > 0) ? ($child_completed_count / $total_games_available) * 100 : 0;
        $total_progress_sum += $child_progress;
    }
    $summary['avg_progress'] = ($children_count > 0) ? round($total_progress_sum / $children_count) : 0;
}

// Determine Analytics Link
$analytics_link = 'children.php';
if ($children_count === 1 && !empty($child_ids)) {
    $analytics_link = 'child_progress.php?child_id=' . $child_ids[0];
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Parent Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root {
            --primary: #6a11cb; --secondary: #2575fc; --text-dark: #333;
            --text-light: #777; --bg-light: #f4f6fb; --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 28px; margin-bottom: 5px; }
        .page-header p { color: var(--text-light); }
        .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
        .summary-card { background: white; padding: 25px; border-radius: 15px; box-shadow: var(--card-shadow); text-align: center; border: 4px solid transparent; background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F); background-origin: border-box; background-clip: padding-box, border-box; }
        .summary-val { font-size: 28px; font-weight: 700; color: var(--secondary); margin-bottom: 5px; }
        .summary-label { font-size: 14px; color: var(--text-light); }
        .children-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px; }
        .child-card { background: white; border-radius: 15px; box-shadow: var(--card-shadow); overflow: hidden; display: flex; flex-direction: column; border: 4px solid transparent; background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F); background-origin: border-box; background-clip: padding-box, border-box; }
        .child-header { padding: 20px; display: flex; align-items: center; gap: 15px; border-bottom: 1px solid #f0f0f0; }
        .child-avatar { width: 50px; height: 50px; background: #eee; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 20px; font-weight: bold; color: #555; flex-shrink: 0; }
        .child-info h3 { margin: 0; font-size: 18px; }
        .child-info p { margin: 0; color: var(--text-light); font-size: 14px; }
        .child-stats { display: grid; grid-template-columns: repeat(3, 1fr); padding: 20px; text-align: center; gap: 10px; }
        .stat-item .val { font-weight: 700; font-size: 18px; }
        .stat-item .label { font-size: 12px; color: var(--text-light); }
        .child-footer { background: #f9f9f9; padding: 15px 20px; text-align: center; font-size: 13px; color: var(--text-light); margin-top: auto; }
        .quick-actions { margin-top: 40px; display: flex; gap: 20px; justify-content: center; }
        .action-btn { 
            display: inline-flex; 
            align-items: center; 
            gap: 10px; 
            padding: 15px 30px; 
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
        .action-btn:hover { transform: translateY(-3px); }
        .action-btn::before { content: ''; position: absolute; top: -4px; right: -4px; bottom: -4px; left: -4px; z-index: -1; border-radius: 16px; background: linear-gradient(45deg, #EADDB7, #F4918F); }
        .btn-analytics { background-color: #3498db; }
        .btn-manage { background-color: #9b59b6; }
        @media (max-width: 768px) { .summary-grid { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/parent_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
        <p>Here's an overview of your children's learning journey.</p>
    </div>

    <!-- Summary Cards -->
    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-val"><?php echo $children_count; ?></div>
            <div class="summary-label">Children</div>
        </div>
        <div class="summary-card">
            <div class="summary-val"><?php echo round($summary['avg_progress']); ?>%</div>
            <div class="summary-label">Total Progress</div>
        </div>
        <div class="summary-card">
            <div class="summary-val"><?php echo $summary['badges_earned']; ?></div>
            <div class="summary-label">Badges Earned</div>
        </div>
        <div class="summary-card">
            <div class="summary-val"><?php echo $summary['games_played']; ?></div>
            <div class="summary-label">Games Played</div>
        </div>
    </div>

    <!-- Children's Progress Section -->
    <h2 style="margin-bottom: 20px;">Children's Progress</h2>
    <div class="children-list">
        <?php if ($children_count > 0): ?>
            <?php foreach ($children_details as $child): ?>
                <div class="child-card">
                    <div class="child-header">
                        <div class="child-avatar"><?php echo strtoupper(substr($child['full_name'], 0, 1)); ?></div>
                        <div class="child-info">
                            <h3><?php echo htmlspecialchars($child['full_name']); ?></h3>
                          
                        </div>
                    </div>
                    <div class="child-stats">
                        <div class="stat-item">
                            <div class="val"><?php echo $child['games_played']; ?></div>
                            <div class="label">Games Played</div>
                        </div>
                        <div class="stat-item">
                            <div class="val"><?php echo round($child['avg_score'], 1); ?></div>
                            <div class="label">Average Score</div>
                        </div>
                        <div class="stat-item">
                            <div class="val"><?php echo $child['badges_earned']; ?></div>
                            <div class="label">Badges Earned</div>
                        </div>
                    </div>
                    <div class="child-footer">
                        Last Activity: <?php echo $child['last_activity'] ? date('M d, Y', strtotime($child['last_activity'])) : 'No activity yet'; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>You have not linked any children yet. Go to "Manage Children" to add a child.</p>
        <?php endif; ?>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="<?php echo $analytics_link; ?>" class="action-btn"><i class="fa-solid fa-chart-pie"></i> View Analytics</a>
        <a href="children.php" class="action-btn btn-manage"><i class="fa-solid fa-users-cog"></i> Manage Children</a>
    </div>
</div>

</body>
</html>