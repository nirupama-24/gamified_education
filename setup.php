<?php
// c:\xampp\htdocs\gamified_education\setup_games.php
require_once "config/db.php";

echo "<h2>🛠️ Fixing 'games' Table...</h2>";

try {
    // 0. Ensure 'subjects' table exists (dependency)
    $conn->exec("CREATE TABLE IF NOT EXISTS subjects (
        subject_id INT AUTO_INCREMENT PRIMARY KEY,
        subject_name VARCHAR(50) NOT NULL UNIQUE,
        standard_id INT DEFAULT 1
    )");
    // Populate subjects if empty
    if ($conn->query("SELECT COUNT(*) FROM subjects")->fetchColumn() == 0) {
        $subjects = ['Mathematics', 'Science', 'English', 'Kannada', 'Hindi'];
        $ins = $conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
        foreach ($subjects as $s) $ins->execute([$s]);
    }

    // Disable foreign key checks to allow dropping referenced tables
    $conn->exec("SET FOREIGN_KEY_CHECKS = 0");

    // 1. Attempt to drop the table if it exists (fixes the "doesn't exist in engine" corruption)
    // Note: If this fails with the same 1932 error, you may need to manually delete 
    // the 'games.frm' and 'games.ibd' files in c:\xampp\mysql\data\gamified_education\
    $conn->exec("DROP TABLE IF EXISTS games");
    echo "🗑️ Dropped existing 'games' table (if any).<br>";

    // 2. Create the table
    $sql = "CREATE TABLE games (
        game_id INT AUTO_INCREMENT PRIMARY KEY,
        game_title VARCHAR(100) NOT NULL,
        subject_id INT NOT NULL,
        standard_id INT DEFAULT 1,
        description TEXT,
        game_path VARCHAR(255) NOT NULL,
        difficulty_level VARCHAR(20) DEFAULT 'Easy',
        max_score INT DEFAULT 100,
        image_path VARCHAR(255) DEFAULT 'images/default_game.png',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "✅ Created 'games' table.<br>";

    // 2.1 Create 'student_scores' table
    $conn->exec("DROP TABLE IF EXISTS student_scores");
    $sqlScores = "CREATE TABLE student_scores (
        score_id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        game_id INT NOT NULL,
        score INT DEFAULT 0,
        points INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sqlScores);
    echo "✅ Created 'student_scores' table.<br>";

    // 2.2 Create 'leaderboard' table
    $conn->exec("DROP TABLE IF EXISTS leaderboard");
    $sqlLeaderboard = "CREATE TABLE leaderboard (
        leaderboard_id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL UNIQUE,
        total_points INT DEFAULT 0,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $conn->exec($sqlLeaderboard);
    echo "✅ Created 'leaderboard' table.<br>";

    // 2.3 Create 'student_badges' table
    $conn->exec("DROP TABLE IF EXISTS student_badges");
    $sqlBadges = "CREATE TABLE student_badges (
        badge_record_id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        badge_id INT NOT NULL,
        earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sqlBadges);
    echo "✅ Created 'student_badges' table.<br>";

    // Re-enable foreign key checks
    $conn->exec("SET FOREIGN_KEY_CHECKS = 1");

    // Fetch Subject IDs to map names correctly
    $stmt = $conn->query("SELECT subject_name, subject_id FROM subjects");
    $subjectMap = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    // Normalize map keys to lowercase
    $subjectMap = array_change_key_case($subjectMap, CASE_LOWER);

    // 3. Insert Data found in project context
    $games = [
        [
            'title' => 'Fruit Count Pop',
            'subject' => 'Mathematics',
            'path' => 'games/mathematics_class1/fruit_count_pop/index.php',
            'desc' => 'Count the fruits and pop the correct number bubble!'
        ],
        [
            'title' => 'Big or Small',
            'subject' => 'Mathematics',
            'path' => 'games/mathematics_class1/big_or_small/index.php',
            'desc' => 'Compare two numbers and find which one is bigger.'
        ],
        [
            'title' => 'Picture Word Match (Kannada)',
            'subject' => 'Kannada',
            'path' => 'games/kannada_class1/picture_word_match/index.php',
            'desc' => 'Match the picture with the correct Kannada word.'
        ],
        [
            'title' => 'Good Habits Hero',
            'subject' => 'Science',
            'path' => 'games/science_class1/good_habits_hero/index.php',
            'desc' => 'Sort good habits from bad habits.'
        ],
        [
            'title' => 'Shabd Saarthi',
            'subject' => 'Hindi',
            'path' => 'games/hindi_class1/shabd_saarthi/index.php',
            'desc' => 'Construct Hindi words to help the character cross the bridge.'
        ],
        [
            'title' => 'Story Engine Lab',
            'subject' => 'English',
            'path' => 'games/english_class1/story_engine_lab/index.php',
            'desc' => 'Create your own stories by mixing characters and settings.'
        ],
        [
            'title' => 'Picture Word Match (English)',
            'subject' => 'English',
            'path' => 'games/english_class1/picture_word_match/index.php',
            'desc' => 'Match the picture with the correct English word.'
        ],
        [
            'title' => 'Multiplication Grid',
            'subject' => 'Mathematics',
            'standard' => 3,
            'path' => 'games/mathematics_class3/multiplication_grid/index.php',
            'desc' => 'Count the blocks and master multiplication!'
        ],
        [
            'title' => 'Understanding Parentheses',
            'subject' => 'Mathematics',
            'standard' => 3,
            'path' => 'games/mathematics_class3/understanding_parentheses/index.php',
            'desc' => 'See how brackets change the order of operations!'
        ]
    ];

    $stmt = $conn->prepare("INSERT INTO games (game_title, subject_id, standard_id, game_path, description) VALUES (:title, :sid, :std, :path, :desc)");

    foreach ($games as $game) {
        $subjName = strtolower($game['subject']);
        $sid = $subjectMap[$subjName] ?? 0;
        $std = $game['standard'] ?? 1;
        
        $stmt->execute([
            ':title' => $game['title'],
            ':sid' => $sid,
            ':std' => $std,
            ':path' => $game['path'],
            ':desc' => $game['desc']
        ]);
        echo "🎮 Added game: <b>{$game['title']}</b> (Subject ID: $sid)<br>";
    }

    echo "<hr><h3>🎉 Repair Complete!</h3>";
    echo "<p>✅ Database tables created.</p>";
    echo "<p>👉 <b>Next Step:</b> <a href='add_test_data.php'>Run add_test_data.php</a> to populate sample users and scores.</p>";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
    echo "<br><br><b>Troubleshooting:</b> If you see Error 1932 above, go to <code>C:\\xampp\\mysql\\data\\gamified_education\\</code> and manually delete <code>games.frm</code> and <code>games.ibd</code>, then restart MySQL and run this script again.";
}
?>
