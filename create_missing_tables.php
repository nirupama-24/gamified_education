<?php
/**
 * Create Missing Database Tables
 * This script creates all required tables for the gamified education system
 */
require_once "config/db.php";

echo "<h2>🛠️ Creating Missing Database Tables...</h2>";
echo "<style>body { font-family: Arial; padding: 20px; } .success { color: green; } .error { color: red; }</style>";

try {
    // Disable foreign key checks temporarily to avoid dependency issues
    $conn->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    // 0. Create subjects table first (dependency for games)
    echo "<h3>0. Creating 'subjects' table...</h3>";
    $conn->exec("CREATE TABLE IF NOT EXISTS subjects (
        subject_id INT AUTO_INCREMENT PRIMARY KEY,
        subject_name VARCHAR(50) NOT NULL UNIQUE,
        standard_id INT DEFAULT 1
    )");
    // Populate subjects if empty
    $subjectCount = $conn->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
    if ($subjectCount == 0) {
        $subjects = ['Mathematics', 'Science', 'English', 'Kannada', 'Hindi'];
        $stmt = $conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
        foreach ($subjects as $s) {
            $stmt->execute([$s]);
        }
        echo "<span class='success'>✅ Created 'subjects' table and populated with " . count($subjects) . " subjects.</span><br><br>";
    } else {
        echo "<span class='success'>✅ 'subjects' table exists with $subjectCount subjects.</span><br><br>";
    }

    // 0.1. Create games table (dependency for student_scores)
    echo "<h3>0.1. Creating 'games' table...</h3>";
    $conn->exec("CREATE TABLE IF NOT EXISTS games (
        game_id INT AUTO_INCREMENT PRIMARY KEY,
        game_title VARCHAR(150) NOT NULL,
        subject_id INT NOT NULL,
        standard_id INT NOT NULL DEFAULT 1,
        description TEXT,
        game_path VARCHAR(255) NOT NULL,
        difficulty_level VARCHAR(20) DEFAULT 'Easy',
        max_score INT DEFAULT 100,
        image_path VARCHAR(255) DEFAULT 'images/default_game.png',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<span class='success'>✅ Created 'games' table.</span><br><br>";

    // 1. Create leaderboard table
    echo "<h3>1. Creating 'leaderboard' table...</h3>";
    $conn->exec("CREATE TABLE IF NOT EXISTS leaderboard (
        leaderboard_id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL UNIQUE,
        total_points INT DEFAULT 0,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "<span class='success'>✅ Created 'leaderboard' table.</span><br><br>";

    // 2. Create student_scores table (if missing)
    echo "<h3>2. Creating 'student_scores' table...</h3>";
    $conn->exec("CREATE TABLE IF NOT EXISTS student_scores (
        score_id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        game_id INT NOT NULL,
        score INT DEFAULT 0,
        points INT DEFAULT 0,
        duration INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<span class='success'>✅ Created 'student_scores' table.</span><br><br>";
    
    // Re-enable foreign key checks
    $conn->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    // Now add foreign keys if they don't exist
    echo "<h3>2.1. Adding foreign key constraints...</h3>";
    try {
        // Check if foreign keys exist, if not add them
        $fkCheck = $conn->query("
            SELECT COUNT(*) 
            FROM information_schema.TABLE_CONSTRAINTS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'leaderboard' 
            AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ")->fetchColumn();
        
        if ($fkCheck == 0) {
            $conn->exec("ALTER TABLE leaderboard ADD CONSTRAINT fk_leaderboard_student FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE");
        }
        
        $fkCheck = $conn->query("
            SELECT COUNT(*) 
            FROM information_schema.TABLE_CONSTRAINTS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'student_scores' 
            AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ")->fetchColumn();
        
        if ($fkCheck == 0) {
            $conn->exec("ALTER TABLE student_scores ADD CONSTRAINT fk_scores_student FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE");
            $conn->exec("ALTER TABLE student_scores ADD CONSTRAINT fk_scores_game FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE");
        }
        echo "<span class='success'>✅ Foreign key constraints added.</span><br><br>";
    } catch (PDOException $e) {
        echo "<span class='error'>⚠️ Note: Some foreign keys may already exist: " . $e->getMessage() . "</span><br><br>";
    }

    // 3. Create badges table first (dependency for student_badges)
    echo "<h3>3. Creating 'badges' table...</h3>";
    $conn->exec("CREATE TABLE IF NOT EXISTS badges (
        badge_id INT AUTO_INCREMENT PRIMARY KEY,
        badge_name VARCHAR(100) NOT NULL,
        description TEXT,
        icon VARCHAR(50),
        points_required INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<span class='success'>✅ Created 'badges' table.</span><br><br>";

    // 4. Create student_badges table (if missing)
    echo "<h3>4. Creating 'student_badges' table...</h3>";
    $conn->exec("CREATE TABLE IF NOT EXISTS student_badges (
        badge_record_id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        badge_id INT NOT NULL,
        earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<span class='success'>✅ Created 'student_badges' table.</span><br><br>";
    
    // Add foreign keys for student_badges
    try {
        $fkCheck = $conn->query("
            SELECT COUNT(*) 
            FROM information_schema.TABLE_CONSTRAINTS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'student_badges' 
            AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ")->fetchColumn();
        
        if ($fkCheck == 0) {
            $conn->exec("ALTER TABLE student_badges ADD CONSTRAINT fk_badges_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE");
            $conn->exec("ALTER TABLE student_badges ADD CONSTRAINT fk_badges_badge FOREIGN KEY (badge_id) REFERENCES badges(badge_id) ON DELETE CASCADE");
        }
        echo "<span class='success'>✅ Foreign key constraints for student_badges added.</span><br><br>";
    } catch (PDOException $e) {
        echo "<span class='error'>⚠️ Note: Some foreign keys may already exist: " . $e->getMessage() . "</span><br><br>";
    }

    // 5. Check if badges table is empty and populate with default badges
    $badgeCount = $conn->query("SELECT COUNT(*) FROM badges")->fetchColumn();
    if ($badgeCount == 0) {
        echo "<h3>5. Populating default badges...</h3>";
        $defaultBadges = [
            ['First Steps', 'Complete your first game!', '🏅', 0],
            ['Math Whiz', 'Score 100 points in Mathematics', '🧮', 100],
            ['Science Hero', 'Score 100 points in Science', '🔬', 100],
            ['English Champ', 'Score 100 points in English', '📘', 100],
            ['Perfect Score', 'Get a perfect score in any game', '⭐', 90],
            ['High Scorer', 'Score more than 90 points', '🎯', 90],
            ['Level Up', 'Reach Level 5', '📈', 500],
            ['Champion', 'Reach Level 10', '👑', 1000]
        ];
        
        $stmt = $conn->prepare("INSERT INTO badges (badge_name, description, icon, points_required) VALUES (?, ?, ?, ?)");
        foreach ($defaultBadges as $badge) {
            $stmt->execute($badge);
        }
        echo "<span class='success'>✅ Added " . count($defaultBadges) . " default badges.</span><br><br>";
    }

    // 6. Initialize leaderboard entries for existing students
    echo "<h3>6. Initializing leaderboard for existing students...</h3>";
    $students = $conn->query("SELECT user_id FROM users WHERE role = 'student' OR role = 'admin'")->fetchAll(PDO::FETCH_COLUMN);
    $inserted = 0;
    $stmt = $conn->prepare("INSERT IGNORE INTO leaderboard (student_id, total_points) VALUES (?, 0)");
    foreach ($students as $student_id) {
        $stmt->execute([$student_id]);
        if ($stmt->rowCount() > 0) {
            $inserted++;
        }
    }
    echo "<span class='success'>✅ Initialized leaderboard for $inserted students.</span><br><br>";

    echo "<hr>";
    echo "<h3>🎉 Database Setup Complete!</h3>";
    echo "<p>All required tables have been created.</p>";
    echo "<p><a href='dashboards/student_dashboard.php'>Go to Student Dashboard</a></p>";

} catch (PDOException $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span><br>";
    echo "<p>Make sure the database connection is working and you have the necessary permissions.</p>";
}
?>
