<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    http_response_code(403);
    echo "Unauthorized";
    exit;
}

$student_id = $_SESSION['user_id'];
$game_id = $_POST['game_id'] ?? 0;
$score = $_POST['score'] ?? 0;
$duration = $_POST['duration'] ?? 0;

if (empty($game_id) || empty($student_id)) {
    http_response_code(400);
    echo "Missing required game data.";
    exit;
}

try {
    $conn->beginTransaction();

    // 1. Store the game score
    $stmt = $conn->prepare("
        INSERT INTO student_scores (student_id, game_id, score, duration, created_at)
        VALUES (:student, :game, :score, :duration, NOW())
    ");
    $stmt->execute([
        ':student' => $student_id,
        ':game' => $game_id,
        ':score' => $score,
        ':duration' => $duration
    ]);

    // 2. Update the main leaderboard with the new points
    $stmt = $conn->prepare("
        INSERT INTO leaderboard (student_id, total_points)
        VALUES (:sid, :score)
        ON DUPLICATE KEY UPDATE total_points = total_points + :score
    ");
    $stmt->execute([
        ':sid' => $student_id,
        ':score' => $score
    ]);

    // 3. Run the badge engine to check for new achievements
    require_once "../../includes/badge_engine.php";
    $badgeEngine = new BadgeEngine($conn, $student_id);
    $badgeEngine->checkAndAwardBadges();

    $conn->commit();
    
    http_response_code(200);
    echo "Score submitted successfully.";

} catch (Exception $e) {
    $conn->rollBack();
    http_response_code(500);
    // For a production environment, you would log this error instead of echoing it.
    echo "Error processing score: " . $e->getMessage();
}
?>