<?php
session_start();
require_once "../config/db.php";

/* Protect page: only students allowed */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}

$student_id = $_SESSION['user_id'];

/* Fetch total points from leaderboard */
$total_points = 0;
try {
    $stmt = $conn->prepare("
        SELECT total_points 
        FROM leaderboard 
        WHERE student_id = :student_id
    ");
    $stmt->execute([':student_id' => $student_id]);
    $pointsRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_points = $pointsRow ? $pointsRow['total_points'] : 0;
    
    // If no leaderboard entry exists, create one
    if (!$pointsRow) {
        try {
            $insertStmt = $conn->prepare("INSERT INTO leaderboard (student_id, total_points) VALUES (:student_id, 0)");
            $insertStmt->execute([':student_id' => $student_id]);
        } catch (PDOException $e) {
            // Table might not exist, will be handled by create_missing_tables.php
            error_log("Leaderboard entry creation failed: " . $e->getMessage());
        }
    }
} catch (PDOException $e) {
    // Leaderboard table doesn't exist yet
    error_log("Leaderboard table missing: " . $e->getMessage());
    $total_points = 0;
}

/* --- NEW LOGIC FOR DASHBOARD STATS --- */

/* 1. Games Completed */
$games_completed = 0;
try {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM student_scores WHERE student_id = :uid");
    $stmt->execute([':uid' => $student_id]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($res) $games_completed = $res['count'];
} catch (PDOException $e) {
    // Table might not exist, default to 0
}

/* 2. Badges Earned */
$badges_earned = 0;
try {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM badges WHERE points_required <= :points");
    $stmt->execute([':points' => $total_points]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($res) $badges_earned = $res['count'];
} catch (PDOException $e) {
    // Table might not exist, default to 0
}

/* 3. Level Calculation (1 Level per 100 points) */
$current_level = floor($total_points / 100) + 1;
$progress_percent = $total_points % 100;
$points_to_next = 100 - $progress_percent;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        :root {
            --primary: #6a11cb;
            --secondary: #2575fc;
            --text-dark: #333;
            --text-light: #777;
            --bg-light: #f4f6fb;
            --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
            --pastel-1: #e0c3fc;
            --pastel-2: #8ec5fc;
            --pastel-3: #9be15d; /* Soft Green */
            --pastel-4: #ff9a9e; /* Soft Red */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-light);
            margin: 0;
            padding: 0;
            color: var(--text-dark);
        }

        /* --- Main Layout --- */
        .dashboard-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 3fr 1fr; /* Main Content vs Side Panel */
            gap: 30px;
        }

        /* --- Welcome Section --- */
        .welcome-section {
            margin-bottom: 30px;
        }
        .welcome-section h1 {
            font-size: 28px;
            margin: 0 0 5px 0;
        }
        .welcome-section p {
            color: var(--text-light);
            margin: 0;
        }

        /* --- Stats Cards --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            text-align: center;
            transition: transform 0.3s;
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            margin: 0 auto 15px auto;
        }
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
        }
        .stat-label {
            font-size: 13px;
            color: var(--text-light);
            margin-top: 5px;
        }

        /* --- Level Progress Section --- */
        .level-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            border: 5px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
        }
        .progress-container {
            background: #f0f0f0;
            border-radius: 20px;
            height: 12px;
            width: 100%;
            overflow: hidden;
            margin-bottom: 15px;
        }
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--pastel-2), var(--secondary));
            border-radius: 20px;
            transition: width 0.5s ease;
        }
        .level-meta {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: var(--text-light);
        }

        /* --- Quick Actions Panel (Right Side) --- */
        .quick-actions {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            height: fit-content;
            border: 5px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }
        .action-btn {
            display: flex;
            align-items: center;
            gap: 15px;
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            background: #f8f9fa;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            text-align: left;
            transition: background-color 0.2s;
            text-decoration: none;
            color: var(--text-dark);
            font-size: 14px;
            font-weight: 500;
            box-sizing: border-box;
        }
        .action-btn:hover {
            background: #eef2f7;
        }
        .action-btn i {
            color: var(--secondary);
            font-size: 18px;
            width: 25px;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .nav-links {
                display: none; /* Hide links on mobile for simplicity */
            }
        }
    </style>
</head>

<body>

<!-- Top Navigation Bar -->
<?php include_once __DIR__ . '/../includes/student_navbar.php'; ?>

<div class="dashboard-container">
    
    <!-- Main Content Area -->
    <div class="main-content">
        
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! 👋</h1>
            <p>Ready to learn something new today?</p>
        </div>

        <!-- Statistic Cards -->
        <div class="stats-grid">
            <!-- Total Points -->
            <div class="stat-card">
                <div class="stat-icon" style="background: #e0c3fc; color: #6a11cb;">
                    <i class="fa-solid fa-star"></i>
                </div>
                <div class="stat-value"><?php echo $total_points; ?></div>
                <div class="stat-label">Total Points</div>
            </div>

            <!-- Current Level -->
            <div class="stat-card">
                <div class="stat-icon" style="background: #8ec5fc; color: #2575fc;">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div class="stat-value"><?php echo $current_level; ?></div>
                <div class="stat-label">Current Level</div>
            </div>

            <!-- Badges Earned -->
            <div class="stat-card">
                <div class="stat-icon" style="background: #9be15d; color: #4caf50;">
                    <i class="fa-solid fa-medal"></i>
                </div>
                <div class="stat-value"><?php echo $badges_earned; ?></div>
                <div class="stat-label">Badges Earned</div>
            </div>

            <!-- Games Completed -->
            <div class="stat-card">
                <div class="stat-icon" style="background: #ff9a9e; color: #ff4b5c;">
                    <i class="fa-solid fa-gamepad"></i>
                </div>
                <div class="stat-value"><?php echo $games_completed; ?></div>
                <div class="stat-label">Games Completed</div>
            </div>
        </div>

        <!-- Level Progress Section -->
        <div class="level-section">
            <div class="section-header">
                <div class="section-title">Level Progress</div>
                <div style="color: var(--secondary); font-weight: bold;"><?php echo $progress_percent; ?> / 100 XP</div>
            </div>
            <div class="progress-container">
                <div class="progress-bar" style="width: <?php echo $progress_percent; ?>%;"></div>
            </div>
            <div class="level-meta">
                <span>🔥 Current Streak: 3 Days</span>
                <span>Next Milestone: <?php echo $points_to_next; ?> XP to Level <?php echo $current_level + 1; ?></span>
            </div>
        </div>

    </div>

    <!-- Quick Actions Panel (Right) -->
    <div class="side-panel">
        <div class="quick-actions">
            <div class="section-title" style="margin-bottom: 20px;">Quick Actions</div>
            
            <a href="explore.php" class="action-btn">
                <i class="fa-solid fa-compass"></i> Explore
            </a>
            <a href="leaderboard.php" class="action-btn">
                <i class="fa-solid fa-trophy"></i> View Leaderboard
            </a>
            <a href="badges.php" class="action-btn">
                <i class="fa-solid fa-certificate"></i> My Badges
            </a>
            <a href="#" class="action-btn">
                <i class="fa-solid fa-chart-pie"></i> Learning Analytics
            </a>
        </div>
    </div>

</div>

</body>
</html>
