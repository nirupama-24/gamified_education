<?php
session_start();
require_once "../config/db.php";
require_once "../includes/badge_engine.php";

// --- Authentication Check ---
if (!isset($_SESSION['user_id'])) {
    die("Please <a href='../auth/login.php'>login</a> first to check badges.");
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

echo "<html><body style='font-family: sans-serif; padding: 20px;'>";
echo "<h1>🛠️ Badge System Debugger</h1>";
echo "<p>Checking badges for: <strong>$full_name</strong> (ID: $user_id)</p>";

// 1. Instantiate Engine
$engine = new BadgeEngine($conn, $user_id);

// 2. Run Check
echo "<h3>1. Running Logic Check...</h3>";
echo "<div style='background: #f0f0f0; padding: 10px; border-radius: 5px;'>";
$engine->checkAndAwardBadges();
echo "✅ Badge check complete. Any missing badges based on current stats have been awarded.";
echo "</div>";

// 3. Show Current Stats
$stats = $engine->getUserStats();
echo "<h3>2. User Stats Detected</h3>";
echo "<pre>" . print_r($stats, true) . "</pre>";

// 4. Show Earned Badges
$stmt = $conn->prepare("
    SELECT b.badge_name, sb.earned_at 
    FROM student_badges sb 
    JOIN badges b ON sb.badge_id = b.badge_id 
    WHERE sb.user_id = ?
    ORDER BY sb.earned_at DESC
");
$stmt->execute([$user_id]);
$badges = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>3. Total Badges Earned (" . count($badges) . ")</h3>";
echo "<ul>";
foreach($badges as $b) {
    echo "<li><strong>" . htmlspecialchars($b['badge_name']) . "</strong> <small style='color:#777'>(" . $b['earned_at'] . ")</small></li>";
}
echo "</ul>";

echo "<p><a href='badges.php' style='background: #2575fc; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View My Badges UI</a></p>";
echo "</body></html>";
?>