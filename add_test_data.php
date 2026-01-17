<?php
require_once "config/db.php";
require_once "includes/badge_engine.php";

echo "<h2>🛠️ Adding Sample Data...</h2>";

// Default password for test users: "password123"
$password = password_hash("password123", PASSWORD_DEFAULT);

$students = [
    [
        'name' => 'Alice Wonder',
        'user' => 'alice_w',
        'email' => 'alice@test.com',
        'points' => 1500,
        'badges' => [1, 2, 5] // IDs corresponding to First Steps, Math Whiz, Perfect Score
    ],
    [
        'name' => 'Bob Builder',
        'user' => 'bob_b',
        'email' => 'bob@test.com',
        'points' => 850,
        'badges' => [1] // ID corresponding to First Steps
    ]
];

foreach ($students as $s) {
    $user_id = 0;
    
    try {
        // 1. Check if user already exists to prevent duplicates
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
        $stmt->execute([$s['user']]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Update password to ensure it matches 'password123'
            $upd = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $upd->execute([$password, $row['user_id']]);
            $user_id = $row['user_id'];
            echo "⚠️ User <b>{$s['user']}</b> already exists. Resetting data...<br>";
        } else {
            // 2. Insert User (Role ID 2 = Student)
            $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, password, role_id, standard_id, created_at) VALUES (?, ?, ?, ?, 2, 5, NOW())");
            $stmt->execute([$s['name'], $s['user'], $s['email'], $password]);
            $user_id = $conn->lastInsertId();
            echo "✅ Created student: <b>{$s['name']}</b> (Points: {$s['points']})<br>";
        }

        // --- Data Synchronization Logic (Runs for both new and existing users) ---
        if ($user_id > 0) {
            // 1. Reset leaderboard points to the test value.
            $stmt = $conn->prepare("INSERT INTO leaderboard (student_id, total_points) VALUES (?, ?) ON DUPLICATE KEY UPDATE total_points = VALUES(total_points)");
            $stmt->execute([$user_id, $s['points']]);
            echo "&nbsp;&nbsp;📊 Set points for <b>{$s['user']}</b> to {$s['points']}.<br>";

            // 2. Clear all existing badges for a clean run.
            $conn->prepare("DELETE FROM student_badges WHERE user_id = ?")->execute([$user_id]);
            echo "&nbsp;&nbsp;🧹 Cleared existing badges for <b>{$s['user']}</b>.<br>";

            // 3. Clear and insert fake game scores to make progress page work
            $conn->prepare("DELETE FROM student_scores WHERE student_id = ?")->execute([$user_id]);
            echo "&nbsp;&nbsp;🧹 Cleared existing game scores for <b>{$s['user']}</b>.<br>";

            // 4. Run the badge engine to award all qualifying badges based on the new stats.
            $engine = new BadgeEngine($conn, $user_id);
            $engine->checkAndAwardBadges();
            echo "&nbsp;&nbsp;🏆 Ran badge engine. All qualifying badges have been awarded.<br><br>";

            // 5. FORCE RESET leaderboard points to the test value again.
            // This ensures that any points added by the BadgeEngine (bonus points) do not inflate the test value beyond what you specified.
            $stmt = $conn->prepare("UPDATE leaderboard SET total_points = ? WHERE student_id = ?");
            $stmt->execute([$s['points'], $user_id]);
        }

    } catch (PDOException $e) {
        echo "❌ Error creating {$s['name']}: " . $e->getMessage() . "<br>";
    }
}

echo "<hr>";
echo "<h3>🎉 Data Setup Complete!</h3>";
echo "<p>You can now log in with:</p>";
echo "<ul>";
echo "<li><b>Username:</b> alice_w / <b>Password:</b> password123</li>";
echo "<li><b>Username:</b> bob_b / <b>Password:</b> password123</li>";
echo "</ul>";
echo "<p><a href='dashboards/leaderboard.php'>View Leaderboard</a></p>";
?>