<?php
session_start();
require_once "../config/db.php";

// --- Access Control: Teachers Only (Role ID 3) ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

$teacher_id = $_SESSION['user_id'];
$teacher_name = $_SESSION['full_name'];

// --- Fetch Statistics (Dynamic) ---
$stats = [
    'students' => 0,
    'games_completed' => 0,
    'assignments' => 0,
    'classes' => 0
];

try {
    // 1. Total Students (Role ID 2)
    // In a real scenario, we might filter by class, but for now we count all students
    $stmt = $conn->query("SELECT COUNT(*) FROM users WHERE role_id = 2");
    $stats['students'] = $stmt->fetchColumn();

    // 2. Games Completed (From student_scores table)
    $stmt = $conn->query("SELECT COUNT(*) FROM student_scores");
    $stats['games_completed'] = $stmt->fetchColumn();

    // 3. Assignments (Handle gracefully if table doesn't exist)
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM assignments WHERE teacher_id = ?");
        $stmt->execute([$teacher_id]);
        $stats['assignments'] = $stmt->fetchColumn();
    } catch (Exception $e) {
        // Table might not exist yet, default to 0
        $stats['assignments'] = 0;
    }

    // 4. Classes (Handle gracefully if table doesn't exist)
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM classes WHERE teacher_id = ?");
        $stmt->execute([$teacher_id]);
        $stats['classes'] = $stmt->fetchColumn();
    } catch (Exception $e) {
        // Table might not exist yet, default to 0
        $stats['classes'] = 0;
    }

} catch (PDOException $e) {
    // Fallback if DB connection fails entirely
    error_log("Dashboard Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard | EduGame</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        :root {
            --primary: #2575fc;
            --secondary: #6a11cb;
            --bg-light: #f4f6fb;
            --text-dark: #333;
            --text-light: #777;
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
            margin-bottom: 30px;
        }
        .page-header h1 {
            font-size: 28px;
            margin: 0 0 5px 0;
            color: var(--text-dark);
        }
        .page-header p {
            color: var(--text-light);
            margin: 0;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease;
            border-left: 5px solid var(--primary);
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #eef2ff;
            color: var(--primary);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
        }

        .stat-info h3 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
        }
        .stat-info p {
            margin: 0;
            color: var(--text-light);
            font-size: 14px;
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
        }

        .card h2 {
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .action-btn {
            display: block;
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            background: var(--primary);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .action-btn:hover {
            background: var(--secondary);
        }
        .action-btn.secondary {
            background: #eef2ff;
            color: var(--primary);
        }
        .action-btn.secondary:hover {
            background: #dbeafe;
        }

        @media (max-width: 768px) {
            .content-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<?php include_once "../includes/teacher_navbar.php"; ?>

<div class="container">
    <div class="page-header">
        <h1>Welcome, <?php echo htmlspecialchars($teacher_name); ?>! 👋</h1>
        <p>Here is an overview of your classroom activity.</p>
    </div>

    <!-- Top Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
            <div class="stat-info">
                <h3><?php echo $stats['students']; ?></h3>
                <p>Total Students</p>
            </div>
        </div>
        <div class="stat-card" style="border-left-color: #6a11cb;">
            <div class="stat-icon" style="color: #6a11cb; background: #f3e8ff;"><i class="fa-solid fa-gamepad"></i></div>
            <div class="stat-info">
                <h3><?php echo $stats['games_completed']; ?></h3>
                <p>Games Completed</p>
            </div>
        </div>
        <div class="stat-card" style="border-left-color: #ff4b5c;">
            <div class="stat-icon" style="color: #ff4b5c; background: #ffe5e7;"><i class="fa-solid fa-clipboard-list"></i></div>
            <div class="stat-info">
                <h3><?php echo $stats['assignments']; ?></h3>
                <p>Assignments</p>
            </div>
        </div>
        <div class="stat-card" style="border-left-color: #f39c12;">
            <div class="stat-icon" style="color: #f39c12; background: #fff5e0;"><i class="fa-solid fa-chalkboard"></i></div>
            <div class="stat-info">
                <h3><?php echo $stats['classes']; ?></h3>
                <p>Classes Assigned</p>
            </div>
        </div>
    </div>

    <div class="content-grid">
        <!-- Student Overview Section -->
        <div class="card">
            <h2><i class="fa-solid fa-info-circle"></i> Student Overview</h2>
            <p style="line-height: 1.6; color: #555;">
                Welcome to your teacher dashboard. From here, you can monitor student progress, track game performance, and manage your classroom assignments.
            </p>
            <ul style="margin-top: 20px; color: #555; line-height: 1.8;">
                <li><strong>Monitor Progress:</strong> Check how many games your students have completed.</li>
                <li><strong>Identify Needs:</strong> See which students might need extra help based on their scores.</li>
                <li><strong>Engage:</strong> Create fun assignments to keep learning interactive.</li>
            </ul>
            <div style="margin-top: 20px; padding: 15px; background: #eef2ff; border-radius: 10px; border-left: 4px solid #2575fc;">
                <strong>Tip:</strong> Encourage students to play the "Daily Challenge" to boost their engagement!
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <h2><i class="fa-solid fa-bolt"></i> Quick Actions</h2>
            
            <a href="../admin/analytics.php" class="action-btn">
                <i class="fa-solid fa-chart-pie"></i> View Analytics
            </a>
            
            <a href="../admin/users.php?role=student" class="action-btn secondary">
                <i class="fa-solid fa-users-gear"></i> Manage Students
            </a>

            <button onclick="checkAssignmentFeature()" class="action-btn secondary">
                <i class="fa-solid fa-plus-circle"></i> Create Assignment
            </button>
        </div>
    </div>
</div>

<script>
    function checkAssignmentFeature() {
        // Check if the file exists via a HEAD request or just try to navigate
        // For this requirement, we use a simple JS check/alert as requested
        const assignmentUrl = 'create_assignment.php';
        
        fetch(assignmentUrl, { method: 'HEAD' })
            .then(response => {
                if (response.ok) {
                    window.location.href = assignmentUrl;
                } else {
                    alert('🚀 Coming Soon! The assignment creation feature is currently under development.');
                }
            })
            .catch(() => {
                alert('🚀 Coming Soon! The assignment creation feature is currently under development.');
            });
    }
</script>

</body>
</html>
