<?php
session_start();
require_once "../config/db.php";

// --- Authentication Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 4) {
    header("Location: ../auth/login.php");
    exit;
}

$parent_id = $_SESSION['user_id'];

if (!isset($_GET['child_id'])) {
    header("Location: children.php");
    exit;
}

$child_id = intval($_GET['child_id']);

// --- Verify Parent-Child Link ---
$stmt = $conn->prepare("SELECT 1 FROM parent_children WHERE parent_id = :pid AND child_id = :cid");
$stmt->execute([':pid' => $parent_id, ':cid' => $child_id]);
if (!$stmt->fetch()) {
    die("Access Denied: You are not linked to this child.");
}

// --- Fetch Child Details ---
$stmt = $conn->prepare("
    SELECT u.full_name, u.username, st.standard_name, u.created_at
    FROM users u
    LEFT JOIN standards st ON u.standard_id = st.standard_id
    WHERE u.user_id = :cid
");
$stmt->execute([':cid' => $child_id]);
$child = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$child) {
    die("Child not found.");
}

// --- Fetch Subject Performance for Report Card ---
$stmt = $conn->prepare("
    SELECT 
        s.subject_name, 
        COUNT(*) as games_played,
        AVG(ss.score) as avg_score,
        MAX(ss.score) as max_score
    FROM student_scores ss
    JOIN games g ON ss.game_id = g.game_id
    JOIN subjects s ON g.subject_id = s.subject_id
    WHERE ss.student_id = :cid
    GROUP BY s.subject_name
");
$stmt->execute([':cid' => $child_id]);
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Helper function to calculate Grade
function calculateGrade($score) {
    // Assuming max score per game is roughly normalized to 100 or using raw score logic
    // Adjust logic based on your game scoring system. 
    // Here assuming score is out of 100 or normalized.
    // If game scores are like 10, 20, multiply accordingly.
    // Let's assume the stored score is raw points. 
    // For this example, let's assume > 80 is A, etc.
    
    if ($score >= 90) return 'A+';
    if ($score >= 80) return 'A';
    if ($score >= 70) return 'B+';
    if ($score >= 60) return 'B';
    if ($score >= 50) return 'C';
    if ($score >= 40) return 'D';
    return 'F';
}

$total_avg = 0;
if (count($subjects) > 0) {
    $sum_avg = 0;
    foreach ($subjects as $sub) {
        $sum_avg += $sub['avg_score'];
    }
    $total_avg = $sum_avg / count($subjects);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Report Card - <?php echo htmlspecialchars($child['full_name']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; background: #f4f6fb; color: #333; padding: 40px; }
        .report-container { max-width: 800px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: 4px solid transparent; background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F); background-origin: border-box; background-clip: padding-box, border-box; }
        .header { text-align: center; border-bottom: 2px solid #2575fc; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; color: #2575fc; font-size: 32px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 5px 0 0; color: #777; }
        
        .student-info { display: flex; justify-content: space-between; margin-bottom: 30px; background: #f9f9f9; padding: 20px; border-radius: 10px; }
        .info-group h3 { margin: 0 0 5px; font-size: 14px; color: #777; text-transform: uppercase; }
        .info-group p { margin: 0; font-size: 18px; font-weight: 600; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f4f6fb; color: #555; font-weight: 600; text-transform: uppercase; font-size: 13px; }
        td { font-size: 15px; }
        .grade-badge { padding: 5px 10px; border-radius: 5px; font-weight: bold; font-size: 14px; display: inline-block; min-width: 30px; text-align: center; }
        .grade-A { background: #d4edda; color: #155724; }
        .grade-B { background: #fff3cd; color: #856404; }
        .grade-C { background: #d1ecf1; color: #0c5460; }
        .grade-D { background: #f8d7da; color: #721c24; }
        .grade-F { background: #f8d7da; color: #721c24; }

        .footer { text-align: center; margin-top: 40px; font-size: 13px; color: #999; }
        .print-btn { display: block; width: fit-content; margin: 20px auto 0; background: #2575fc; color: white; padding: 10px 25px; border-radius: 25px; text-decoration: none; font-weight: 500; transition: transform 0.2s; cursor: pointer; border: none; }
        .print-btn:hover { transform: translateY(-2px); }
        
        @media print {
            body { background: white; padding: 0; }
            .report-container { box-shadow: none; border: none; }
            .print-btn, .back-btn { display: none; }
        }
    </style>
</head>
<body>

<div class="report-container">
    <div class="header">
        <h1>Student Report Card</h1>
        <p>Gamified Education Platform</p>
    </div>

    <div class="student-info">
        <div class="info-group">
            <h3>Student Name</h3>
            <p><?php echo htmlspecialchars($child['full_name']); ?></p>
        </div>
        <div class="info-group">
            <h3>Grade / Standard</h3>
            <p><?php echo htmlspecialchars($child['standard_name'] ?? 'N/A'); ?></p>
        </div>
        <div class="info-group">
            <h3>Date Generated</h3>
            <p><?php echo date('M d, Y'); ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Games Played</th>
                <th>Avg. Score</th>
                <th>Max Score</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($subjects) > 0): ?>
                <?php foreach ($subjects as $sub): ?>
                    <?php $grade = calculateGrade($sub['avg_score']); ?>
                    <tr>
                        <td><?php echo htmlspecialchars($sub['subject_name']); ?></td>
                        <td><?php echo $sub['games_played']; ?></td>
                        <td><?php echo round($sub['avg_score'], 1); ?></td>
                        <td><?php echo $sub['max_score']; ?></td>
                        <td><span class="grade-badge grade-<?php echo substr($grade, 0, 1); ?>"><?php echo $grade; ?></span></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align: center;">No performance data available yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="text-align: right; margin-top: 20px;">
        <strong>Overall Performance: </strong> 
        <span style="font-size: 18px; color: #2575fc; font-weight: bold;"><?php echo calculateGrade($total_avg); ?></span>
    </div>

    <div class="footer">
        <p>This report is computer generated based on game performance.</p>
    </div>

    <button onclick="window.print()" class="print-btn"><i class="fa-solid fa-print"></i> Print Report</button>
    <a href="children.php" class="print-btn" style="background: #777; text-align: center; display: inline-block; margin-left: 10px;">Back</a>
</div>

</body>
</html>