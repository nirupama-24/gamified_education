<?php
session_start();
require_once "../config/db.php";

// --- Authentication & Role Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php?error=access_denied");
    exit;
}

// --- Fetch Analytics Data ---

// 1. User Growth (Last 30 Days)
$stmt = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m-%d') as date, COUNT(*) as count 
    FROM users 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) 
    GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d') 
    ORDER BY date ASC
");
$user_growth = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Game Activity (Last 30 Days)
$stmt = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m-%d') as date, COUNT(*) as count 
    FROM student_scores 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) 
    GROUP BY DATE_FORMAT(created_at, '%Y-%m-%d') 
    ORDER BY date ASC
");
$game_activity = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Role Distribution
$stmt = $conn->query("SELECT role_id, COUNT(*) as count FROM users GROUP BY role_id");
$roles_data = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$role_labels = ['Admin', 'Student', 'Teacher', 'Parent'];
$role_counts = [
    $roles_data[1] ?? 0,
    $roles_data[2] ?? 0,
    $roles_data[3] ?? 0,
    $roles_data[4] ?? 0
];

// 4. Top Performing Students
$stmt = $conn->query("
    SELECT u.username, l.total_points 
    FROM leaderboard l 
    JOIN users u ON l.student_id = u.user_id 
    ORDER BY l.total_points DESC 
    LIMIT 5
");
$top_students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- Process Data for Charts ---
$dates = [];
$user_counts = [];
$game_counts = [];

// Map data for easy lookup
$ug_map = [];
foreach($user_growth as $r) $ug_map[$r['date']] = $r['count'];
$ga_map = [];
foreach($game_activity as $r) $ga_map[$r['date']] = $r['count'];

// Fill last 30 days (ensure 0s where no data exists)
for($i = 29; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('M d', strtotime($d));
    $user_counts[] = $ug_map[$d] ?? 0;
    $game_counts[] = $ga_map[$d] ?? 0;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>System Analytics</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root { --primary: #6a11cb; --secondary: #2575fc; --text-dark: #333; --bg-light: #f4f6fb; --card-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .page-header { margin-bottom: 30px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }
        .card { 
            background: white; padding: 25px; border-radius: 15px; box-shadow: var(--card-shadow); 
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #F70A1C, #FBCACD);
            background-origin: border-box; background-clip: padding-box, border-box;
        }
        .card h3 { margin-top: 0; color: var(--text-dark); font-size: 18px; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .chart-wrapper { position: relative; height: 300px; width: 100%; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { font-size: 13px; color: #777; }
        .rank-badge { background: var(--secondary); color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px; }
        @media (max-width: 768px) { .grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<?php include_once __DIR__ . '/../includes/admin_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>System Analytics</h1>
        <p>Comprehensive overview of platform performance.</p>
    </div>

    <div class="grid-2">
        <div class="card">
            <h3>User Registration Growth (30 Days)</h3>
            <div class="chart-wrapper">
                <canvas id="userChart"></canvas>
            </div>
        </div>
        <div class="card">
            <h3>Game Activity (30 Days)</h3>
            <div class="chart-wrapper">
                <canvas id="gameChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <h3>User Role Distribution</h3>
            <div class="chart-wrapper" style="height: 250px; display: flex; justify-content: center;">
                <canvas id="roleChart"></canvas>
            </div>
        </div>
        <div class="card">
            <h3>Top Performing Students</h3>
            <table>
                <thead><tr><th>Rank</th><th>Student</th><th>Points</th></tr></thead>
                <tbody>
                    <?php foreach($top_students as $i => $s): ?>
                    <tr>
                        <td><span class="rank-badge">#<?php echo $i+1; ?></span></td>
                        <td><?php echo htmlspecialchars($s['username']); ?></td>
                        <td><?php echo number_format($s['total_points']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($top_students)): ?>
                    <tr><td colspan="3">No data available</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // User Growth Chart
    new Chart(document.getElementById('userChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($dates); ?>,
            datasets: [{
                label: 'New Users',
                data: <?php echo json_encode($user_counts); ?>,
                borderColor: '#6a11cb',
                backgroundColor: 'rgba(106, 17, 203, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Game Activity Chart
    new Chart(document.getElementById('gameChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($dates); ?>,
            datasets: [{
                label: 'Games Played',
                data: <?php echo json_encode($game_counts); ?>,
                backgroundColor: '#2575fc',
                borderRadius: 5
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Role Distribution Chart
    new Chart(document.getElementById('roleChart'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($role_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($role_counts); ?>,
                backgroundColor: ['#ff4b5c', '#2575fc', '#27ae60', '#f39c12']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>

</body>
</html>