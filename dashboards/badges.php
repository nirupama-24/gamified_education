<?php
session_start();
require_once "../config/db.php";
require_once "../includes/badge_engine.php"; // Include engine to calculate progress

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) { header("Location: ../auth/login.php"); exit; }

$user_id = $_SESSION['user_id'];

// --- 1. Fetch All Badges ---
$stmt = $conn->query("SELECT * FROM badges ORDER BY points_reward ASC");
$all_badges = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- 2. Fetch Earned Badges ---
$stmt = $conn->prepare("SELECT badge_id, earned_at FROM student_badges WHERE user_id = :uid");
$stmt->execute([':uid' => $user_id]);
$earned_map = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // [badge_id => earned_at]

// --- 3. Calculate Progress for Locked Badges ---
$engine = new BadgeEngine($conn, $user_id);
// Use the engine's centralized logic to get stats
$stats = $engine->getUserStats();

function getProgress($badge, $stats) {
    $type = $badge['condition_type'];
    $target = $badge['condition_value'];
    $current = 0;
    $label = "";

    switch ($type) {
        case 'games_count':
            $current = $stats['games_count'];
            $label = "games";
            break;
        case 'subject_games':
            list($req, $sub) = explode(':', $target);
            $target = $req;
            $current = $stats['subject_games'][$sub] ?? 0;
            $label = "$sub games";
            break;
        case 'points':
            $current = $stats['points'];
            $label = "points";
            break;
        case 'level':
            $current = $stats['level'];
            $label = "level";
            break;
        case 'perfect_score':
            $current = $stats['perfect_score'];
            $label = "perfect scores";
            break;
        default:
            return "Locked"; // Special conditions like time/speed are hard to show progress for
    }

    if ($current >= $target) return "Completed";
    return "$current / $target $label";
}

$total_badges = count($all_badges);
$earned_count = count($earned_map);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Badges</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root { --primary: #6a11cb; --secondary: #2575fc; --bg-light: #f4f6fb; --text-dark: #333; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        
        .page-header { text-align: center; margin-bottom: 40px; }
        .page-header h1 { font-size: 32px; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; gap: 15px; }
        .page-header h1 i { color: #f1c40f; }
        .page-header p { color: #777; font-size: 16px; }
        .stats-bar { background: white; padding: 15px 30px; border-radius: 50px; display: inline-block; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-top: 10px; font-weight: 600; color: var(--secondary); }

        .badges-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px; }
        
        .badge-card {
            background: white;
            border-radius: 20px;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }
        
        .badge-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        
        .badge-icon {
            width: 80px; height: 80px;
            margin: 0 auto 15px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px;
            background: #f9f9f9;
            color: #ccc;
            transition: all 0.3s;
        }

        .badge-name { font-weight: 700; font-size: 16px; margin-bottom: 5px; }
        .badge-desc { font-size: 12px; color: #777; margin-bottom: 15px; line-height: 1.4; height: 34px; overflow: hidden; }
        
        .badge-meta { font-size: 11px; color: #999; border-top: 1px solid #eee; padding-top: 10px; margin-top: 10px; }
        .badge-points { position: absolute; top: 15px; right: 15px; font-size: 12px; font-weight: 700; color: #f1c40f; }

        /* Unlocked State */
        /* .unlocked { border-color: #e0e0e0; } */ /* Replaced by gradient border */
        .unlocked .badge-icon { background: linear-gradient(135deg, #fff, #f0f0f0); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .unlocked .badge-name { color: var(--text-dark); }
        
        /* Locked State */
        .locked { opacity: 0.7; filter: grayscale(100%); }
        .locked .badge-icon { background: #eee; color: #bbb; }
        .locked-overlay { position: absolute; top: 10px; left: 10px; color: #999; font-size: 14px; }

    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/student_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1><i class="fa-solid fa-trophy"></i> My Badges</h1>
        <p>Unlock achievements by playing games and mastering subjects.</p>
        <div class="stats-bar">Collected <?php echo $earned_count; ?> of <?php echo $total_badges; ?> Badges</div>
    </div>

    <div class="badges-grid">
        <?php foreach ($all_badges as $badge): 
            $is_unlocked = isset($earned_map[$badge['badge_id']]);
            $color = $badge['color'];
            $icon_style = $is_unlocked ? "color: $color; border: 2px solid $color;" : "";
        ?>
        <div class="badge-card <?php echo $is_unlocked ? 'unlocked' : 'locked'; ?>">
            <?php if (!$is_unlocked): ?><div class="locked-overlay"><i class="fa-solid fa-lock"></i></div><?php endif; ?>
            
            <div class="badge-points">+<?php echo $badge['points_reward']; ?> XP</div>
            
            <div class="badge-icon" style="<?php echo $icon_style; ?>">
                <i class="fa-solid <?php echo $badge['icon']; ?>"></i>
            </div>
            
            <div class="badge-name"><?php echo htmlspecialchars($badge['badge_name']); ?></div>
            <div class="badge-desc"><?php echo htmlspecialchars($badge['description']); ?></div>
            
            <div class="badge-meta">
                <?php if ($is_unlocked): ?>
                    Earned on <?php echo date('M d, Y', strtotime($earned_map[$badge['badge_id']])); ?>
                <?php else: ?>
                    Progress: <?php echo getProgress($badge, $stats); ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>