<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}

$subject_id = $_GET['subject_id'] ?? 0;
$standard = isset($_GET['standard']) ? (int)$_GET['standard'] : 0;

/* Fetch subject name */
$stmt = $conn->prepare("SELECT subject_name FROM subjects WHERE subject_id = :sid");
$stmt->execute([':sid' => $subject_id]);
$subject = $stmt->fetch(PDO::FETCH_ASSOC);

// Fallback if subject not found
if (!$subject) {
    $subject = ['subject_name' => $_GET['subject_name'] ?? 'Subject'];
}

$subject_name_lower = strtolower($subject['subject_name']);
$standard_folder = "standard" . $standard;

/* Fetch games for subject */
$stmt = $conn->prepare("
    SELECT game_id, game_title, description, difficulty_level, max_score, game_path
    FROM games
    WHERE subject_id = :sid AND standard_id = :std
");
try {
    $stmt->execute([':sid' => $subject_id, ':std' => $standard]);
    $games = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Catch 'Table not found' (42S02), 'Column not found' (42S22), or specific error codes
    if ($e->getCode() == '42S02' || $e->getCode() == '42S22' || strpos($e->getMessage(), '1932') !== false || strpos($e->getMessage(), '1054') !== false) {
        echo "<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>";
        echo "<h1>⚠️ Setup Required</h1>";
        echo "<p>The <b>games</b> table is missing, corrupted, or outdated.</p>";
        echo "<p><a href='../setup.php' style='background:#6a11cb; color:white; padding:12px 24px; text-decoration:none; border-radius:5px;'>Click to Run Repair Script</a></p>";
        echo "</div>";
        exit;
    }
    throw $e;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($subject['subject_name']); ?> Games</title>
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
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-light);
            margin: 0;
            padding: 0;
            color: var(--text-dark);
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .page-header h1 {
            font-size: 32px;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        .page-header p {
            color: var(--text-light);
            font-size: 16px;
        }

        .games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .game-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }

        .game-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            margin-bottom: 20px;
            background: #eef2ff;
            color: var(--secondary);
        }

        .game-title { font-size: 20px; font-weight: 600; margin-bottom: 10px; color: var(--text-dark); }
        .game-desc { font-size: 14px; color: var(--text-light); margin-bottom: 20px; line-height: 1.5; }

        .play-btn {
            margin-top: auto; background: #ff4b5c; color: white; padding: 10px 20px; border-radius: 8px;
            text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; transition: transform 0.2s;
        }
        .play-btn:hover { transform: scale(1.05); }
    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/student_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1><?php echo htmlspecialchars($subject['subject_name']); ?> Games</h1>
        <p>Standard <?php echo $standard; ?> - Select a game to start playing!</p>
    </div>

    <div class="games-grid">

        <!-- Dynamic Games from DB -->
        <?php foreach ($games as $game): ?>
        <div class="game-card">
            <div class="icon-wrapper"><i class="fa-solid fa-gamepad"></i></div>
            <div class="game-title"><?php echo htmlspecialchars($game['game_title']); ?></div>
            <div class="game-desc"><?php echo htmlspecialchars($game['description']); ?></div>
            <!-- Link to the actual game path -->
            <a class="play-btn" href="../<?php echo htmlspecialchars($game['game_path']); ?>">
                <i class="fa-solid fa-play"></i> Play Game
            </a>
        </div>
        <?php endforeach; ?>

        <?php if (count($games) == 0): ?>
            <div style="grid-column: 1/-1; text-align: center; color: #777;">
                <p>No games available for this subject yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <div style="margin-top: 40px; text-align: center;">
        <a href="/gamified_education/dashboards/subjects.php?standard=<?php echo $standard; ?>" style="color: #777; text-decoration: none; font-weight: 500;">
            <i class="fa-solid fa-arrow-left"></i> Back to Subjects
        </a>
    </div>
</div>

</body>
</html>
