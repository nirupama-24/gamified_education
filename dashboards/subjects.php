<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit;
}

$selected_standard = isset($_GET['standard']) ? (int)$_GET['standard'] : 0;

// Fetch Subject IDs for linking
$subject_map = [];
try {
    $stmt = $conn->query("SELECT subject_name, subject_id FROM subjects");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $subject_map[$row['subject_name']] = $row['subject_id'];
    }
} catch (Exception $e) { }

// Static Subjects Data
$subjects = [
    ['name' => 'English', 'icon' => 'fa-book', 'color' => '#ff4b5c', 'bg' => '#ff9a9e', 'desc' => 'Grammar, literature, and vocabulary.'],
    ['name' => 'Hindi', 'icon' => 'fa-language', 'color' => '#f39c12', 'bg' => '#fddb92', 'desc' => 'Learn the national language.'],
    ['name' => 'Kannada', 'icon' => 'fa-om', 'color' => '#d35400', 'bg' => '#edbb99', 'desc' => 'Regional language studies.'],
    ['name' => 'Mathematics', 'icon' => 'fa-calculator', 'color' => '#6a11cb', 'bg' => '#e0c3fc', 'desc' => 'Numbers, algebra, and geometry.'],
    ['name' => 'Science', 'icon' => 'fa-flask', 'color' => '#2575fc', 'bg' => '#8ec5fc', 'desc' => 'Physics, chemistry,  and biology.'],
    ['name' => 'History', 'icon' => 'fa-landmark', 'color' => '#8e44ad', 'bg' => '#d2b4de', 'desc' => 'Past events and civilizations.'],
    ['name' => 'Geography', 'icon' => 'fa-mountain', 'color' => '#16a085', 'bg' => '#a3e4d7', 'desc' => 'Earth, maps, and environment.'],
    ['name' => 'General Knowledge', 'icon' => 'fa-globe', 'color' => '#27ae60', 'bg' => '#a8e6cf', 'desc' => 'World facts and trivia.']
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Choose Your Subject</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        :root {
            --primary: #6a11cb;
            --secondary: #2575fc;
            --text-dark: #333;
            --text-light: #777;
            --bg-light: #f4f6fb;
            --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
            --pastel-1: #e0c3fc;
            --pastel-2: #8ec5fc;
            --pastel-3: #9be15d;
            --pastel-4: #ff9a9e;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-light);
            margin: 0;
            padding: 0;
            color: var(--text-dark);
        }

        /* Navbar Styles (Consistent with Dashboard) */
        .top-nav {
            background: white;
            padding: 0 40px;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-left { display: flex; align-items: center; gap: 60px; }
        .brand {
            font-size: 20px; font-weight: 700; color: var(--secondary);
            text-decoration: none; display: flex; align-items: center; gap: 10px; white-space: nowrap;
        }
        .nav-links { display: flex; gap: 30px; height: 100%; align-items: center; }
        .nav-item {
            text-decoration: none; color: #555; font-weight: 500; font-size: 15px;
            display: flex; align-items: center; gap: 10px; height: 70px; position: relative;
            transition: color 0.3s ease;
        }
        .nav-item i { font-size: 16px; color: #888; transition: color 0.3s ease; }
        .nav-item:hover, .nav-item.active { color: var(--secondary); }
        .nav-item:hover i, .nav-item.active i { color: var(--secondary); }
        .nav-item::after {
            content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 3px;
            background: var(--secondary); transition: width 0.3s ease; border-radius: 3px 3px 0 0;
        }
        .nav-item:hover::after, .nav-item.active::after { width: 100%; }
        .user-profile { display: flex; align-items: center; gap: 15px; }
        .avatar {
            width: 40px; height: 40px; background: linear-gradient(135deg, var(--pastel-1), var(--pastel-2));
            border-radius: 50%; display: flex; justify-content: center; align-items: center;
            color: white; font-weight: bold;
        }
        .user-info span { display: block; font-size: 14px; font-weight: 600; }
        .user-info small { color: var(--text-light); font-size: 12px; }

        /* Subjects Page Specific Styles */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .page-header h1 {
            font-size: 32px;
            color: var(--text-dark);
            margin-bottom: 10px;
        }
        .page-header p {
            color: var(--text-light);
            font-size: 16px;
        }

        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .subject-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            position: relative;
            overflow: hidden;
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }

        .subject-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            margin-bottom: 20px;
            background: #f0f0f0; /* Fallback */
        }

        .subject-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .subject-desc {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 20px;
            line-height: 1.5;
        }

        /* Specific Colors for Subjects */
        .math-icon { background: #e0c3fc; color: #6a11cb; }
        .science-icon { background: #8ec5fc; color: #2575fc; }
        .english-icon { background: #ff9a9e; color: #ff4b5c; }
        .social-icon { background: #9be15d; color: #4caf50; }
        .art-icon { background: #fddb92; color: #f39c12; }

    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/student_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Choose Your Subject</h1>
        <p>Select a subject to start learning</p>
    </div>
    
    <div class="subjects-grid">
        <?php foreach ($subjects as $sub): ?>
        <?php 
            $sid = $subject_map[$sub['name']] ?? 0;
            if ($sub['name'] === 'English' && $selected_standard == 1) {
                $link = "/gamified_education/games/english_class1/index.php";
            } elseif ($sub['name'] === 'English' && $selected_standard == 2) {
                $link = "/gamified_education/games/english_class2/index.php";
            } elseif ($sub['name'] === 'English' && $selected_standard == 3) {
                $link = "/gamified_education/games/english_class3/index.php";
            } elseif ($sub['name'] === 'Mathematics' && $selected_standard == 1) {
                $link = "/gamified_education/games/mathematics_class1/index.php";
            } elseif ($sub['name'] === 'Mathematics' && $selected_standard == 2) {
                $link = "/gamified_education/games/mathematics_class2/index.php";
            } elseif ($sub['name'] === 'Mathematics' && $selected_standard == 3) {
                $link = "/gamified_education/games/mathematics_class3/index.php";
            } elseif ($sub['name'] === 'Science' && $selected_standard == 1) {
                $link = "/gamified_education/games/science_class1/index.php";
            } elseif ($sub['name'] === 'Science' && $selected_standard == 2) {
                $link = "/gamified_education/games/science_class2/index.php";
            } elseif ($sub['name'] === 'Hindi' && $selected_standard == 1) {
                $link = "/gamified_education/games/hindi_class1/index.php";
            } elseif ($sub['name'] === 'Hindi' && $selected_standard == 2) {
                $link = "/gamified_education/games/hindi_class2/index.php";
            } elseif ($sub['name'] === 'Kannada' && $selected_standard == 1) {
                $link = "/gamified_education/games/kannada_class1/index.php";
            } elseif ($sub['name'] === 'Kannada' && $selected_standard == 2) {
                $link = "/gamified_education/games/kannada_class2/index.php";
            } elseif ($sub['name'] === 'History' && $selected_standard == 1) {
                $link = "/gamified_education/games/history_class1/index.php";
            } elseif ($sub['name'] === 'History' && $selected_standard == 2) {
                $link = "/gamified_education/games/history_class2/index.php";
            } elseif ($sub['name'] === 'Geography' && $selected_standard == 1) {
                $link = "/gamified_education/games/geography_class1/index.php";
            } elseif ($sub['name'] === 'Geography' && $selected_standard == 2) {
                $link = "/gamified_education/games/geography_class2/index.php";
            } else {
                $link = "/gamified_education/games/games_list.php?subject_id=$sid&subject_name=" . urlencode($sub['name']) . "&standard=$selected_standard";
            }
        ?>
        <a href="<?php echo $link; ?>" class="subject-card">
            <div class="icon-wrapper" style="background: <?php echo $sub['bg']; ?>; color: <?php echo $sub['color']; ?>;">
                <i class="fa-solid <?php echo $sub['icon']; ?>"></i>
            </div>
            <div class="subject-title"><?php echo $sub['name']; ?></div>
            <div class="subject-desc"><?php echo $sub['desc']; ?></div>
        </a>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>