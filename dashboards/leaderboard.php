<?php
session_start();
require_once "../config/db.php";

// --- Authentication Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) { header("Location: ../auth/login.php"); exit; }

$current_user_id = $_SESSION['user_id'];

// --- Fetch Leaderboard Data ---
// Logic: Rank by Total Points (DESC), then by Badge Count (DESC) as tie-breaker
$sql = "
    SELECT 
        u.user_id,
        u.full_name,
        u.username,
        COALESCE(l.total_points, 0) as total_points,
        (SELECT COUNT(*) FROM student_badges sb WHERE sb.user_id = u.user_id) as badges_earned
    FROM users u
    LEFT JOIN leaderboard l ON u.user_id = l.student_id
    WHERE u.role_id = 2
    ORDER BY total_points DESC, badges_earned DESC, u.full_name ASC
    LIMIT 50
";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $rankings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $rankings = [];
}

// Helper function to calculate level based on points (100 pts = 1 level)
function calculateLevel($points) {
    return floor($points / 100) + 1;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Leaderboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        :root { --primary: #6a11cb; --secondary: #2575fc; --bg-light: #f4f6fb; --text-dark: #333; }
        
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        
        .page-header { text-align: center; margin-bottom: 40px; }
        .page-header h1 { font-size: 32px; margin-bottom: 10px; color: var(--text-dark); display: flex; align-items: center; justify-content: center; gap: 15px; }
        .page-header h1 i { color: #f1c40f; }
        .page-header p { color: #777; font-size: 16px; }

        .leaderboard-card { 
            background: white; 
            border-radius: 20px; 
            padding: 0;
            box-shadow: 0 15px 30px rgba(0,0,0,0.05); 
            overflow: hidden;
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }

        .lb-header {
            display: grid;
            grid-template-columns: 60px 1fr 150px;
            padding: 20px 30px;
            background: #f9f9f9;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            color: #777;
            font-size: 14px;
            text-transform: uppercase;
        }

        .lb-row {
            display: grid;
            grid-template-columns: 60px 1fr 150px;
            padding: 20px 30px;
            align-items: center;
            border-bottom: 1px solid #f4f4f4;
            transition: background 0.2s;
        }

        .lb-row:last-child { border-bottom: none; }
        .lb-row:hover { background: #f8faff; }

        /* Highlight Logged-in User */
        .lb-row.active-user {
            background: linear-gradient(90deg, rgba(106, 17, 203, 0.05), rgba(37, 117, 252, 0.05));
            border-left: 4px solid var(--secondary);
        }

        /* Rank Styles */
        .rank { font-weight: 700; font-size: 18px; color: #555; display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; }
        .rank-1 { color: #f1c40f; font-size: 22px; }
        .rank-2 { color: #95a5a6; font-size: 20px; }
        .rank-3 { color: #cd7f32; font-size: 20px; }

        /* User Info */
        .user-cell { display: flex; align-items: center; gap: 15px; }
        .avatar {
            width: 45px; height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e0c3fc, #8ec5fc);
            color: white;
            display: flex; justify-content: center; align-items: center;
            font-weight: 700; font-size: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .info div:first-child { font-weight: 600; font-size: 16px; color: var(--text-dark); }
        .info div:last-child { font-size: 13px; color: #888; }
        .badge-count { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; background: #fff3cd; color: #856404; padding: 2px 8px; border-radius: 10px; margin-top: 4px; }

        /* Stats (Right Side) */
        .stats-cell { text-align: right; }
        .points { font-size: 18px; font-weight: 700; color: var(--secondary); }
        .level { font-size: 13px; color: #777; margin-top: 2px; }

        @media (max-width: 600px) {
            .lb-header, .lb-row { grid-template-columns: 40px 1fr 100px; padding: 15px; }
            .avatar { width: 35px; height: 35px; font-size: 14px; }
            .info div:first-child { font-size: 14px; }
            .points { font-size: 16px; }
        }
    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/student_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1><i class="fa-solid fa-trophy"></i> Leaderboard</h1>
        <p>See how you rank against other students</p>
    </div>

    <div class="leaderboard-card">
        <div class="lb-header">
            <div>Rank</div>
            <div>Student</div>
            <div style="text-align: right;">Progress</div>
        </div>

        <?php if (empty($rankings)): ?>
            <div style="padding: 40px; text-align: center; color: #777;">No students found on the leaderboard yet.</div>
        <?php else: ?>
            <?php foreach ($rankings as $index => $row): 
                $rank = $index + 1;
                $is_me = ($row['user_id'] == $current_user_id);
                $initials = strtoupper(substr($row['full_name'], 0, 1));
                $level = calculateLevel($row['total_points']);
                
                // Rank Icon Logic
                $rank_display = "#" . $rank;
                if ($rank == 1) $rank_display = '<i class="fa-solid fa-crown"></i>';
                if ($rank == 2) $rank_display = '<i class="fa-solid fa-medal"></i>';
                if ($rank == 3) $rank_display = '<i class="fa-solid fa-medal"></i>';
            ?>
            <div class="lb-row <?php echo $is_me ? 'active-user' : ''; ?>">
                <div class="rank rank-<?php echo $rank; ?>"><?php echo $rank_display; ?></div>
                
                <div class="user-cell">
                    <div class="avatar"><?php echo $initials; ?></div>
                    <div class="info">
                        <div><?php echo htmlspecialchars($row['full_name']); ?> <?php if($is_me) echo '(You)'; ?></div>
                        <div>@<?php echo htmlspecialchars($row['username']); ?></div>
                        <?php if($row['badges_earned'] > 0): ?>
                            <div class="badge-count"><i class="fa-solid fa-shield-alt"></i> <?php echo $row['badges_earned']; ?> Badges</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="stats-cell">
                    <div class="points"><?php echo number_format($row['total_points']); ?> XP</div>
                    <div class="level">Level <?php echo $level; ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>