<?php
session_start();
require_once "../config/db.php";

// --- Authentication Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) { header("Location: ../auth/login.php"); exit; }

$student_id = $_SESSION['user_id'];

// --- 1. Fetch Summary Stats ---
$stmt = $conn->prepare("
    SELECT 
        COUNT(*) as games_completed, 
        AVG(score) as avg_score, 
        SUM(duration) as total_duration 
    FROM student_scores 
    WHERE student_id = ?
");
$stmt->execute([$student_id]);
$summary_stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch perfect scores separately
$stmt = $conn->prepare("
    SELECT COUNT(*) 
    FROM student_scores ss
    JOIN games g ON ss.game_id = g.game_id
    WHERE ss.student_id = ? AND ss.score >= g.max_score
");
$stmt->execute([$student_id]);
$summary_stats['perfect_scores'] = $stmt->fetchColumn();

// Format time spent
$time_spent_minutes = $summary_stats['total_duration'] ? round($summary_stats['total_duration'] / 60) : 0;

// --- 2. Fetch Subject Progress ---
$all_subjects = $conn->query("SELECT * FROM subjects ORDER BY subject_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$total_games_map = $conn->query("SELECT subject_id, COUNT(*) as total FROM games GROUP BY subject_id")->fetchAll(PDO::FETCH_KEY_PAIR);

$completed_games_stmt = $conn->prepare("
    SELECT g.subject_id, COUNT(DISTINCT g.game_id) as completed 
    FROM student_scores ss 
    JOIN games g ON ss.game_id = g.game_id 
    WHERE ss.student_id = ? 
    GROUP BY g.subject_id
");
$completed_games_stmt->execute([$student_id]);
$completed_map = $completed_games_stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// --- 3. Combine Data for Display ---
$subject_progress = [];
foreach ($all_subjects as $subject) {
    $sid = $subject['subject_id'];
    $completed = $completed_map[$sid] ?? 0;
    $total = $total_games_map[$sid] ?? 0;
    $percentage = ($total > 0) ? ($completed / $total) * 100 : 0;

    $subject_progress[] = [
        'name' => $subject['subject_name'],
        'icon' => $subject['icon'] ?? 'fa-book',
        'completed' => $completed,
        'total' => $total,
        'percentage' => round($percentage)
    ];
}

$has_progress = ($summary_stats['games_completed'] > 0);

?>
<!DOCTYPE html>
<html>
<head>
    <title>My Progress</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        :root { --primary: #6a11cb; --secondary: #2575fc; --text-dark: #333; --text-light: #777; --bg-light: #f4f6fb; --card-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 28px; margin-bottom: 5px; }
        .page-header p { color: var(--text-light); }

        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .summary-card {
            background: white; padding: 25px; border-radius: 15px; box-shadow: var(--card-shadow);
            text-align: center;
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box; background-clip: padding-box, border-box;
        }
        .summary-icon { font-size: 24px; color: var(--secondary); margin-bottom: 10px; }
        .summary-value { font-size: 28px; font-weight: 700; }
        .summary-label { font-size: 14px; color: var(--text-light); }

        .section-title { font-size: 20px; font-weight: 600; margin-bottom: 20px; }

        .subject-progress-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; }
        .subject-card {
            background: white; padding: 20px; border-radius: 15px; box-shadow: var(--card-shadow);
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box; background-clip: padding-box, border-box;
        }
        .subject-header { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .subject-icon { font-size: 20px; color: var(--secondary); width: 40px; height: 40px; background: #eef2ff; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .subject-name { font-weight: 600; font-size: 16px; }
        
        .progress-meta { display: flex; justify-content: space-between; font-size: 13px; color: var(--text-light); margin-bottom: 8px; }
        .progress-track { background: #f0f0f0; height: 10px; border-radius: 10px; overflow: hidden; }
        .progress-fill {
            height: 100%; background: var(--secondary); border-radius: 10px;
            transition: width 0.8s cubic-bezier(0.25, 0.1, 0.25, 1);
        }

        .empty-state {
            text-align: center; padding: 60px 20px; background: white; border-radius: 15px;
            box-shadow: var(--card-shadow);
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box; background-clip: padding-box, border-box;
        }
        .empty-state i { font-size: 50px; color: #ccc; margin-bottom: 20px; }
        .empty-state h2 { font-size: 22px; margin-bottom: 10px; }
        .empty-state p { color: var(--text-light); margin-bottom: 25px; }
        .empty-state a { background: var(--secondary); color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>
<?php include_once __DIR__ . '/../includes/student_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>My Progress</h1>
        <p>A detailed overview of your learning journey and achievements.</p>
    </div>

    <?php if ($has_progress): ?>
        <!-- Summary Cards -->
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon"><i class="fa-solid fa-gamepad"></i></div>
                <div class="summary-value"><?php echo $summary_stats['games_completed']; ?></div>
                <div class="summary-label">Games Completed</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="fa-solid fa-bullseye"></i></div>
                <div class="summary-value"><?php echo round($summary_stats['avg_score'] ?? 0, 1); ?></div>
                <div class="summary-label">Average Score</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="fa-solid fa-star"></i></div>
                <div class="summary-value"><?php echo $summary_stats['perfect_scores']; ?></div>
                <div class="summary-label">Perfect Scores</div>
            </div>
            <div class="summary-card">
                <div class="summary-icon"><i class="fa-solid fa-clock"></i></div>
                <div class="summary-value"><?php echo $time_spent_minutes; ?></div>
                <div class="summary-label">Minutes Played</div>
            </div>
        </div>

        <!-- Subject Progress -->
        <div class="section-title">Subject Progress</div>
        <div class="subject-progress-grid">
            <?php foreach ($subject_progress as $subject): ?>
                <?php if ($subject['total'] > 0): ?>
                <div class="subject-card">
                    <div class="subject-header">
                        <div class="subject-icon"><i class="fa-solid <?php echo $subject['icon']; ?>"></i></div>
                        <div class="subject-name"><?php echo htmlspecialchars($subject['name']); ?></div>
                    </div>
                    <div class="progress-meta">
                        <span>Completed: <?php echo $subject['completed']; ?> / <?php echo $subject['total']; ?></span>
                        <span><?php echo $subject['percentage']; ?>%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill" style="width: <?php echo $subject['percentage']; ?>%;"></div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="empty-state">
            <i class="fa-solid fa-chart-simple"></i>
            <h2>No Progress Yet</h2>
            <p>You haven't played any games. Start a game to see your progress here!</p>
            <a href="explore.php">Explore Games</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>