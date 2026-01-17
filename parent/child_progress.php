<?php
session_start();
require_once "../config/db.php";

// --- Authentication Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../auth/login.php");
    exit;
}

$parent_id = $_SESSION['user_id'];

if (!isset($_GET['child_id'])) {
    header("Location: children.php");
    exit;
}

$child_id = intval($_GET['child_id']);

// --- Verify Parent-Child Link ---
$stmt = $conn->prepare("SELECT 1 FROM parent_children WHERE parent_id = :pid AND child_id = :cid");
$stmt->execute([':pid' => $parent_id, ':cid' => $child_id]);
if (!$stmt->fetch()) {
    die("Access Denied: You are not linked to this child.");
}

// --- Fetch Child Details ---
$stmt = $conn->prepare("
    SELECT u.full_name, u.username, st.standard_name,
           COALESCE(l.total_points, 0) as total_points
    FROM users u
    LEFT JOIN standards st ON u.standard_id = st.standard_id
    LEFT JOIN leaderboard l ON u.user_id = l.student_id
    WHERE u.user_id = :cid
");
$stmt->execute([':cid' => $child_id]);
$child = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$child) {
    die("Child not found.");
}

// --- Fetch Total Games Played ---
$stmt = $conn->prepare("SELECT COUNT(*) FROM student_scores WHERE student_id = :cid");
$stmt->execute([':cid' => $child_id]);
$total_games_played = $stmt->fetchColumn();

// --- Fetch Progress Data for Chart ---
// Get scores over time (last 10 games)
$stmt = $conn->prepare("
    SELECT score, DATE_FORMAT(created_at, '%M %d') as date_played, game_id
    FROM student_scores 
    WHERE student_id = :cid 
    ORDER BY created_at ASC 
    LIMIT 10
");
$stmt->execute([':cid' => $child_id]);
$progress_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$chart_labels = [];
$chart_scores = [];
foreach ($progress_data as $data) {
    $chart_labels[] = $data['date_played'];
    $chart_scores[] = $data['score'];
}

// --- Fetch Subject Performance ---
$stmt = $conn->prepare("
    SELECT s.subject_name, AVG(ss.score) as avg_score
    FROM student_scores ss
    JOIN games g ON ss.game_id = g.game_id
    JOIN subjects s ON g.subject_id = s.subject_id
    WHERE ss.student_id = :cid
    GROUP BY s.subject_name
");
$stmt->execute([':cid' => $child_id]);
$subject_performance = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Child Progress - <?php echo htmlspecialchars($child['full_name']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root { --primary: #6a11cb; --secondary: #2575fc; --text-dark: #333; --text-light: #777; --bg-light: #f4f6fb; --card-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .page-header { margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .page-header h1 { font-size: 28px; margin: 0; }
        .back-btn { text-decoration: none; color: var(--text-light); font-size: 14px; display: flex; align-items: center; gap: 5px; }
        .back-btn:hover { color: var(--secondary); }
        
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 15px; box-shadow: var(--card-shadow); text-align: center; border: 4px solid transparent; background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F); background-origin: border-box; background-clip: padding-box, border-box; }
        .stat-val { font-size: 24px; font-weight: 700; color: var(--secondary); }
        .stat-label { font-size: 13px; color: var(--text-light); }

        .chart-container { background: white; padding: 30px; border-radius: 15px; box-shadow: var(--card-shadow); margin-bottom: 30px; border: 4px solid transparent; background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F); background-origin: border-box; background-clip: padding-box, border-box; }
        .chart-title { font-size: 18px; font-weight: 600; margin-bottom: 20px; }

        .subject-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .subject-card { background: white; padding: 20px; border-radius: 15px; box-shadow: var(--card-shadow); border: 4px solid transparent; background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F); background-origin: border-box; background-clip: padding-box, border-box; }
        .subject-name { font-weight: 600; margin-bottom: 10px; }
        .progress-bar { background: #f0f0f0; height: 8px; border-radius: 8px; overflow: hidden; }
        .progress-fill { height: 100%; background: var(--secondary); border-radius: 8px; }
    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/parent_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <div>
            <a href="children.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Children</a>
            <h1><?php echo htmlspecialchars($child['full_name']); ?>'s Progress</h1>
            <p style="color: var(--text-light); margin: 5px 0 0 0;"></p>
        </div>
    </div>

    <!-- Top Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-val"><?php echo $child['total_points']; ?></div>
            <div class="stat-label">Total Points</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?php echo $total_games_played; ?></div>
            <div class="stat-label">Total Games Played</div>
        </div>
        <div class="stat-card">
            <div class="stat-val"><?php echo count($subject_performance); ?></div>
            <div class="stat-label">Active Subjects</div>
        </div>
    </div>

    <!-- Performance Chart -->
    <div class="chart-container">
        <div class="chart-title">Performance Over Time (Last 10 Games)</div>
        <canvas id="progressChart"></canvas>
    </div>

    <!-- Subject Breakdown -->
    <div class="chart-title">Subject Mastery</div>
    <div class="subject-grid">
        <?php if (count($subject_performance) > 0): ?>
            <?php foreach ($subject_performance as $subj): ?>
                <?php 
                    // Assuming max score per game is roughly 20 for percentage calculation visualization
                    // In a real app, you'd calculate percentage based on max_score of games played
                    $percent = min(100, ($subj['avg_score'] / 20) * 100); 
                ?>
                <div class="subject-card">
                    <div class="subject-name"><?php echo htmlspecialchars($subj['subject_name']); ?></div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px;">
                        <span>Avg Score: <?php echo round($subj['avg_score'], 1); ?></span>
                        <span><?php echo round($percent); ?>%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo $percent; ?>%;"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: var(--text-light);">No game data available yet.</p>
        <?php endif; ?>
    </div>
</div>

<script>
    const ctx = document.getElementById('progressChart').getContext('2d');
    const progressChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Score',
                data: <?php echo json_encode($chart_scores); ?>,
                borderColor: '#2575fc',
                backgroundColor: 'rgba(37, 117, 252, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#2575fc',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5] }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>

</body>
</html>