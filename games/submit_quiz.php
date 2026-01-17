<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}

$student_id = $_SESSION['user_id'];
$game_id = $_POST['game_id'] ?? 0;
$answers = $_POST['answers'] ?? [];

// Correct answers (matching quiz.php)
$correct_answers = [1 => 1, 2 => 2, 3 => 1];
$score = 0;
$points_per_question = 10;

foreach ($correct_answers as $qno => $correct) {
    if (isset($answers[$qno]) && $answers[$qno] == $correct) {
        $score += $points_per_question;
    }
}

// Store score
try {
    $conn->beginTransaction();

    $stmt = $conn->prepare("INSERT INTO student_scores (student_id, game_id, score, created_at) VALUES (:student, :game, :score, NOW())");
    $stmt->execute([':student' => $student_id, ':game' => $game_id, ':score' => $score]);

    // Update Leaderboard
    $stmt = $conn->prepare("INSERT INTO leaderboard (student_id, total_points) VALUES (:sid, :score) ON DUPLICATE KEY UPDATE total_points = total_points + :score");
    $stmt->execute([':sid' => $student_id, ':score' => $score]);

    // Badge Engine
    require_once "../includes/badge_engine.php";
    $badgeEngine = new BadgeEngine($conn, $student_id);
    $badgeEngine->checkAndAwardBadges();

    $conn->commit();
} catch (Exception $e) {
    $conn->rollBack();
    die("Error saving score: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6fb; text-align: center; padding-top: 50px; }
        .card { background: white; padding: 40px; border-radius: 15px; max-width: 400px; margin: auto; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        h1 { color: #2575fc; }
        .score { font-size: 48px; font-weight: bold; color: #6a11cb; margin: 20px 0; }
        a { display: inline-block; margin-top: 20px; text-decoration: none; color: white; background: #2575fc; padding: 10px 20px; border-radius: 25px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🎉 Quiz Completed!</h1>
        <div class="score"><?php echo $score; ?> Pts</div>
        <p>Great job! Keep learning.</p>
        <a href="../dashboards/student_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>