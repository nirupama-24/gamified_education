<?php
session_start();
require_once "../config/db.php";
require_once "../utils/level.php";

// --- Access Control: Teachers Only ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: /gamified_education/auth/login.php?error=access_denied");
    exit;
}

// --- Fetch All Student Data ---
$students = [];
try {
    $sql = "SELECT
                u.id, u.name, u.username, u.grade, u.created_at,
                COALESCE(SUM(ss.score), 0) AS total_points,
                COUNT(DISTINCT ss.id) AS games_completed,
                (SELECT COUNT(*) FROM badges WHERE student_id = u.id) AS badges_earned
            FROM users u
            LEFT JOIN student_scores ss ON u.id = ss.student_id
            WHERE u.role = 'student'
            GROUP BY u.id
            ORDER BY u.name ASC";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Student Management Error: " . $e->getMessage());
}

// --- Calculate Top Stats ---
$total_students = count($students);
$total_games_completed = 0;
$total_points = 0;
$total_badges = 0;
foreach ($students as $student) {
    $total_games_completed += $student['games_completed'];
    $total_points += $student['total_points'];
    $total_badges += $student['badges_earned'];
}
$avg_points = $total_students > 0 ? round($total_points / $total_students) : 0;

// Get unique grades for filter dropdown
$grades = array_unique(array_column($students, 'grade'));
sort($grades);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students | GAMIFIED_EDUCATION</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root {
            --primary: #6a11cb; --secondary: #2575fc; --bg-light: #f4f6fb;
            --text-dark: #333; --text-light: #777; --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
            --border-color: #e0e0e0;
        }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; color: var(--text-dark); }
        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; box-shadow: var(--card-shadow); }
        .stat-card h4 { margin: 0 0 5px 0; color: var(--text-light); font-weight: 500; font-size: 14px; }
        .stat-card p { margin: 0; font-size: 24px; font-weight: 600; color: var(--primary); }
        .table-container { background: white; border-radius: 15px; box-shadow: var(--card-shadow); overflow: hidden; }
        .table-header { padding: 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); }
        .table-header h2 { margin: 0; font-size: 20px; }
        .table-controls { display: flex; gap: 15px; }
        .search-box, .filter-box {
            padding: 10px 15px; border: 1px solid var(--border-color); border-radius: 8px;
            font-family: inherit; font-size: 14px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 20px; text-align: left; border-bottom: 1px solid var(--border-color); }
        th { font-weight: 600; font-size: 13px; color: var(--text-light); text-transform: uppercase; }
        td { font-size: 14px; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f9faff; }
        .student-info { display: flex; align-items: center; gap: 15px; }
        .student-avatar {
            width: 40px; height: 40px; border-radius: 50%; background: var(--secondary); color: white;
            display: flex; align-items: center; justify-content: center; font-weight: 600;
        }
        .student-name span { display: block; font-weight: 600; }
        .student-name small { color: var(--text-light); }
        .status { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; }
        .status-new { background: #eef2ff; color: #2575fc; }
        .status-active { background: #e8f8f5; color: #27ae60; }
    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/teacher_navbar.php'; ?>

<div class="container">
    <!-- Top Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <h4>Total Students</h4>
            <p><?php echo $total_students; ?></p>
        </div>
        <div class="stat-card">
            <h4>Average Points</h4>
            <p><?php echo $avg_points; ?></p>
        </div>
        <div class="stat-card">
            <h4>Games Completed</h4>
            <p><?php echo $total_games_completed; ?></p>
        </div>
        <div class="stat-card">
            <h4>Badges Earned</h4>
            <p><?php echo $total_badges; ?></p>
        </div>
    </div>

    <!-- Student Table -->
    <div class="table-container">
        <div class="table-header">
            <h2>All Students</h2>
            <div class="table-controls">
                <input type="text" id="search-input" class="search-box" placeholder="Search by name or username...">
                <select id="grade-filter" class="filter-box">
                    <option value="">All Grades</option>
                    <?php foreach ($grades as $grade): ?>
                        <option value="<?php echo $grade; ?>">Grade <?php echo $grade; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Grade</th>
                    <th>Level</th>
                    <th>Points</th>
                    <th>Games Completed</th>
                    <th>Badges</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px;">No students found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr data-grade="<?php echo $student['grade']; ?>">
                            <td>
                                <div class="student-info">
                                    <div class="student-avatar"><?php echo strtoupper(substr($student['name'], 0, 1)); ?></div>
                                    <div class="student-name">
                                        <span><?php echo htmlspecialchars($student['name']); ?></span>
                                        <small>@<?php echo htmlspecialchars($student['username']); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($student['grade']); ?></td>
                            <td><?php echo getLevel($student['total_points']); ?></td>
                            <td><?php echo $student['total_points']; ?></td>
                            <td><?php echo $student['games_completed']; ?></td>
                            <td><?php echo $student['badges_earned']; ?></td>
                            <td>
                                <?php
                                $is_new = $student['games_completed'] == 0;
                                $status_class = $is_new ? 'status-new' : 'status-active';
                                $status_text = $is_new ? 'New' : 'Active';
                                ?>
                                <span class="status <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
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
    const searchInput = document.getElementById('search-input');
    const gradeFilter = document.getElementById('grade-filter');
    const tableBody = document.getElementById('student-table-body');
    const rows = tableBody.getElementsByTagName('tr');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedGrade = gradeFilter.value;

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const nameCell = row.cells[0];
            const gradeCell = row.cells[1];

            if (nameCell && gradeCell) {
                const nameText = nameCell.textContent.toLowerCase();
                const grade = row.dataset.grade;

                // Search condition
                const nameMatch = nameText.includes(searchTerm);

                // Grade filter condition
                const gradeMatch = (selectedGrade === "" || grade === selectedGrade);

                // Show or hide row
                if (nameMatch && gradeMatch) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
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