<?php
session_start();
require_once "../config/db.php";

// --- Access Control: Teachers Only (Assuming role_id 3 is for teachers) ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../auth/login.php?error=access_denied");
    exit;
}

// --- Fetch Dashboard Statistics ---
$stats = [
    'total_students' => 0,
    'games_completed' => 0,
    'assignments_created' => 0, // Placeholder
    'classes_assigned' => 0
];

try {
    // 1. Total Students (role_id = 2 for students)
    $stmt = $conn->query("SELECT COUNT(*) FROM users WHERE role_id = 2");
    $stats['total_students'] = $stmt->fetchColumn() ?: 0;

    // 2. Total Games Completed by all students
    $stmt = $conn->query("SELECT COUNT(*) FROM student_scores");
    $stats['games_completed'] = $stmt->fetchColumn() ?: 0;

    // 3. Assignments (Placeholder)
    $stats['assignments_created'] = 0;

    // 4. Classes (Unique grades assigned to students)
    $stmt = $conn->query("SELECT COUNT(DISTINCT grade) FROM users WHERE role_id = 2");
    $stats['classes_assigned'] = $stmt->fetchColumn() ?: 0;

} catch (PDOException $e) {
    // In a real app, log this error. For now, we just use default 0 values.
    error_log("Teacher Dashboard Error: " . $e->getMessage());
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
            --primary: #2575fc; --secondary: #6a11cb; --bg-light: #f4f6fb;
            --text-dark: #333; --text-light: #777; --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 28px; margin: 0 0 5px 0; color: var(--text-dark); }
        .page-header p { color: var(--text-light); margin: 0; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .stat-card {
            background: white; padding: 25px; border-radius: 15px; box-shadow: var(--card-shadow);
            display: flex; align-items: center; gap: 20px; transition: transform 0.3s ease;
            border-left: 5px solid var(--primary);
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon {
            width: 60px; height: 60px; border-radius: 50%; background: #eef2ff; color: var(--primary);
            display: flex; justify-content: center; align-items: center; font-size: 24px;
        }
        .stat-info h3 { margin: 0; font-size: 28px; font-weight: 700; color: var(--text-dark); }
        .stat-info p { margin: 0; color: var(--text-light); font-size: 14px; }
        .content-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: var(--card-shadow); }
        .card h2 { font-size: 20px; margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        .action-btn {
            display: block; width: 100%; padding: 15px; margin-bottom: 15px; background: var(--primary); color: white;
            text-align: center; text-decoration: none; border-radius: 10px; font-weight: 500;
            transition: background 0.3s; border: none; cursor: pointer; font-size: 16px;
        }
        .action-btn:hover { background: var(--secondary); }
        .action-btn.secondary { background: #eef2ff; color: var(--primary); }
        .action-btn.secondary:hover { background: #dbeafe; }
        @media (max-width: 768px) { .content-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php include_once "../includes/teacher_navbar.php"; ?>

<div class="container">
    <div class="page-header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! 👋</h1>
        <p>Here is an overview of your classroom activity.</p>
    </div>

    <!-- Top Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
            <div class="stat-info">
                <h3 class="counter" data-target="<?php echo $stats['total_students']; ?>">0</h3>
                <p>Total Students</p>
            </div>
        </div>
        <div class="stat-card" style="border-left-color: #6a11cb;">
            <div class="stat-icon" style="color: #6a11cb; background: #f3e8ff;"><i class="fa-solid fa-gamepad"></i></div>
            <div class="stat-info">
                <h3 class="counter" data-target="<?php echo $stats['games_completed']; ?>">0</h3>
                <p>Games Completed</p>
            </div>
        </div>
        <div class="stat-card" style="border-left-color: #ff4b5c;">
            <div class="stat-icon" style="color: #ff4b5c; background: #ffe5e7;"><i class="fa-solid fa-clipboard-list"></i></div>
            <div class="stat-info">
                <h3 class="counter" data-target="<?php echo $stats['assignments_created']; ?>">0</h3>
                <p>Assignments Created</p>
            </div>
        </div>
        <div class="stat-card" style="border-left-color: #f39c12;">
            <div class="stat-icon" style="color: #f39c12; background: #fff5e0;"><i class="fa-solid fa-chalkboard"></i></div>
            <div class="stat-info">
                <h3 class="counter" data-target="<?php echo $stats['classes_assigned']; ?>">0</h3>
                <p>Classes Assigned</p>
            </div>
        </div>
    </div>

    <div class="content-grid">
        <!-- Student Overview Section -->
        <div class="card">
            <h2><i class="fa-solid fa-info-circle"></i> Teacher's Overview</h2>
            <p style="line-height: 1.6; color: #555;">
                Welcome to your command center. From here, you can monitor student progress, track game performance, and manage your classroom assignments. Use the quick actions to navigate to key areas.
            </p>
            <ul style="margin-top: 20px; color: #555; line-height: 1.8;">
                <li><strong>Monitor Progress:</strong> Check how many games your students have completed.</li>
                <li><strong>Manage Students:</strong> View detailed reports for each student in your classes.</li>
                <li><strong>Engage:</strong> Create fun assignments to keep learning interactive and effective.</li>
            </ul>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <h2><i class="fa-solid fa-bolt"></i> Quick Actions</h2>
            <a href="#" onclick="alert('Analytics feature coming soon!'); return false;" class="action-btn">
                <i class="fa-solid fa-chart-pie"></i> View Analytics
            </a>
            <a href="students.php" class="action-btn secondary">
                <i class="fa-solid fa-users-gear"></i> Manage Students
            </a>
            <button onclick="alert('Assignment creation coming soon!');" class="action-btn secondary">
                <i class="fa-solid fa-plus-circle"></i> Create Assignment
            </button>
        </div>
    </div>
</div>

<script>
    // Animated Counter
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.counter');
        const speed = 200; // The lower the #, the faster the count

        counters.forEach(counter => {
            const animate = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                
                // Calculate the increment
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(animate, 10);
                } else {
                    counter.innerText = target;
                }
            }
            animate();
        });
    });
</script>

</body>
</html>
```

### 2. Student Management System

This file provides a complete student management table with live search and filtering capabilities, fetching all required data from the database.

c:\xampp\htdocs\gamified_education\teacher\students.php
```diff
--- /dev/null
+++ b/c:/xampp/htdocs/gamified_education/teacher/students.php
@@ -0,0 +1,304 @@
<?php
session_start();
require_once "../config/db.php";
require_once "../utils/level.php";

// --- Access Control: Teachers Only ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../auth/login.php?error=access_denied");
    exit;
}

// --- Fetch All Student Data ---
$students = [];
$grades = [];
$summary_stats = ['total_students' => 0, 'avg_points' => 0, 'total_games' => 0, 'total_badges' => 0];

try {
    // Main query to fetch student list with joined data
    $sql = "
        SELECT
            u.id,
            u.name,
            u.username,
            u.grade,
            COALESCE(SUM(ss.score), 0) AS total_points,
            COUNT(DISTINCT ss.score_id) AS games_completed,
            (SELECT COUNT(*) FROM student_badges sb WHERE sb.user_id = u.id) AS badges_earned
        FROM users u
        LEFT JOIN student_scores ss ON u.id = ss.student_id
        WHERE u.role_id = 2
        GROUP BY u.id, u.name, u.username, u.grade
        ORDER BY u.name ASC
    ";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch distinct grades for the filter dropdown
    $grades = $conn->query("SELECT DISTINCT grade FROM users WHERE role_id = 2 AND grade IS NOT NULL ORDER BY grade ASC")->fetchAll(PDO::FETCH_COLUMN);

    // Calculate summary stats for the top cards
    if (!empty($students)) {
        $summary_stats['total_students'] = count($students);
        $summary_stats['total_games'] = array_sum(array_column($students, 'games_completed'));
        $summary_stats['total_badges'] = array_sum(array_column($students, 'badges_earned'));
        $total_points_all = array_sum(array_column($students, 'total_points'));
        $summary_stats['avg_points'] = round($summary_stats['total_students'] > 0 ? $total_points_all / $summary_stats['total_students'] : 0);
    }

} catch (PDOException $e) {
    error_log("Student Management Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students | EduGame</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root {
            --primary: #2575fc; --secondary: #6a11cb; --bg-light: #f4f6fb;
            --text-dark: #333; --text-light: #777; --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
            --border-color: #e5e7eb;
        }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        .page-header { margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .page-header h1 { font-size: 28px; margin: 0; }
        .filter-controls { display: flex; gap: 15px; }
        .search-box, .filter-box {
            padding: 10px 15px; border: 1px solid var(--border-color); border-radius: 8px;
            font-family: inherit; font-size: 14px;
        }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card {
            background: white; padding: 20px; border-radius: 12px; display: flex;
            align-items: center; gap: 15px; box-shadow: var(--card-shadow);
        }
        .stat-icon {
            font-size: 22px; width: 50px; height: 50px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .stat-info h3 { font-size: 24px; margin: 0; }
        .stat-info p { font-size: 13px; color: var(--text-light); margin: 0; }
        
        /* Table Styles */
        .table-container { background: white; border-radius: 15px; box-shadow: var(--card-shadow); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 20px; text-align: left; border-bottom: 1px solid var(--border-color); }
        th { font-size: 12px; font-weight: 600; color: var(--text-light); text-transform: uppercase; }
        td { font-size: 14px; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8faff; }

        .student-cell { display: flex; align-items: center; gap: 12px; }
        .student-avatar {
            width: 40px; height: 40px; border-radius: 50%; background: var(--bg-light);
            display: flex; align-items: center; justify-content: center; font-weight: 600;
        }
        .student-info span { display: block; }
        .student-info .name { font-weight: 600; }
        .student-info .username { font-size: 12px; color: var(--text-light); }

        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; }
        .status-active { background: #e8f8f5; color: #1e8449; }
        .status-new { background: #fdf2e9; color: #af601a; }

        .level-badge { font-weight: 600; }
        .points-cell { font-weight: 600; color: var(--primary); }
    </style>
</head>
<body>

<?php include_once "../includes/teacher_navbar.php"; ?>

<div class="container">
    <div class="page-header">
        <h1>Student Management</h1>
        <div class="filter-controls">
            <input type="text" id="searchInput" class="search-box" placeholder="Search by name or username...">
            <select id="gradeFilter" class="filter-box">
                <option value="">All Grades</option>
                <?php foreach ($grades as $grade): ?>
                    <option value="<?php echo $grade; ?>">Grade <?php echo $grade; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: #eef2ff; color: #2575fc;"><i class="fa-solid fa-users"></i></div>
            <div class="stat-info"><h3 class="counter" data-target="<?php echo $summary_stats['total_students']; ?>">0</h3><p>Total Students</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #f3e8ff; color: #6a11cb;"><i class="fa-solid fa-star"></i></div>
            <div class="stat-info"><h3 class="counter" data-target="<?php echo $summary_stats['avg_points']; ?>">0</h3><p>Average Points</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #e8f8f5; color: #1e8449;"><i class="fa-solid fa-gamepad"></i></div>
            <div class="stat-info"><h3 class="counter" data-target="<?php echo $summary_stats['total_games']; ?>">0</h3><p>Games Completed</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #fef5e7; color: #d35400;"><i class="fa-solid fa-medal"></i></div>
            <div class="stat-info"><h3 class="counter" data-target="<?php echo $summary_stats['total_badges']; ?>">0</h3><p>Badges Earned</p></div>
        </div>
    </div>

    <!-- Student Table -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Grade</th>
                    <th>Level</th>
                    <th>Points</th>
                    <th>Games</th>
                    <th>Badges</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="studentTableBody">
                <?php if (empty($students)): ?>
                    <tr><td colspan="7" style="text-align: center; padding: 40px; color: var(--text-light);">No students found.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr data-grade="<?php echo htmlspecialchars($student['grade']); ?>">
                            <td>
                                <div class="student-cell">
                                    <div class="student-avatar"><?php echo strtoupper(substr($student['name'], 0, 1)); ?></div>
                                    <div class="student-info">
                                        <span class="name"><?php echo htmlspecialchars($student['name']); ?></span>
                                        <span class="username">@<?php echo htmlspecialchars($student['username']); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($student['grade']); ?></td>
                            <td class="level-badge"><?php echo getLevel($student['total_points']); ?></td>
                            <td class="points-cell"><?php echo number_format($student['total_points']); ?></td>
                            <td><?php echo number_format($student['games_completed']); ?></td>
                            <td><?php echo number_format($student['badges_earned']); ?></td>
                            <td>
                                <?php if ($student['games_completed'] > 0): ?>
                                    <span class="status-badge status-active">Active</span>
                                <?php else: ?>
                                    <span class="status-badge status-new">New</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Animated Counter
    const counters = document.querySelectorAll('.counter');
    const speed = 200;
    counters.forEach(counter => {
        const animate = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText.replace(/,/g, '');
            const inc = Math.max(target / speed, 1);

            if (count < target) {
                counter.innerText = Math.ceil(count + inc).toLocaleString();
                setTimeout(animate, 10);
            } else {
                counter.innerText = target.toLocaleString();
            }
        }
        animate();
    });

    // Live Search and Filter
    const searchInput = document.getElementById('searchInput');
    const gradeFilter = document.getElementById('gradeFilter');
    const tableBody = document.getElementById('studentTableBody');
    const rows = tableBody.getElementsByTagName('tr');

    function filterTable() {
        const searchText = searchInput.value.toLowerCase();
        const gradeValue = gradeFilter.value;

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const nameCell = row.cells[0].querySelector('.name');
            const usernameCell = row.cells[0].querySelector('.username');
            const gradeCell = row.cells[1];

            if (!nameCell || !gradeCell) continue;

            const nameText = nameCell.textContent.toLowerCase();
            const usernameText = usernameCell.textContent.toLowerCase();
            const gradeText = gradeCell.textContent;

            const nameMatch = nameText.includes(searchText) || usernameText.includes(searchText);
            const gradeMatch = (gradeValue === "" || gradeText === gradeValue);

            if (nameMatch && gradeMatch) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        }
    }

    searchInput.addEventListener('keyup', filterTable);
    gradeFilter.addEventListener('change', filterTable);
});
</script>

</body>
</html>
```