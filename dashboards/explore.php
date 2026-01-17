<?php
session_start();
require_once "../config/db.php";

// --- Authentication Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) { header("Location: ../auth/login.php"); exit; }

// --- Fetch Standards ---
try {
    $stmt = $conn->query("SELECT * FROM standards ORDER BY standard_id ASC");
    $standards = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { $standards = []; }

// Fallback if DB is empty (Safety net)
if (empty($standards)) {
    for ($i = 1; $i <= 7; $i++) {
        $standards[] = ['standard_id' => $i, 'standard_name' => $i . ($i==1?'st':($i==2?'nd':($i==3?'rd':'th'))) . ' Standard'];
    }
}

// --- Icon Mapping Configuration ---
$standard_icons = [
    1 => 'fa-baby',
    2 => 'fa-child',
    3 => 'fa-book',
    4 => 'fa-book-reader',
    5 => 'fa-graduation-cap',
    6 => 'fa-school',
    7 => 'fa-user-graduate'
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Explore Standards</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        
        :root { 
            --primary: #6a11cb; 
            --secondary: #2575fc; 
            --bg-light: #f4f6fb; 
            --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
            --text-dark: #333;
            --text-light: #777;
        }
        
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        
        .page-header { text-align: center; margin-bottom: 50px; }
        .page-header h1 { font-size: 32px; color: var(--text-dark); margin-bottom: 10px; }
        .page-header p { color: var(--text-light); font-size: 16px; }
        
        /* Grid Layout */
        .standards-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 30px; 
            padding-bottom: 40px;
        }
        
        /* Standard Card UI (Matching Subject Cards) */
        .standard-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #EADDB7, #F4918F);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }

        .standard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(37, 117, 252, 0.15);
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
            background: #eef2ff; /* Light Blue Background */
            color: var(--secondary);
            transition: background 0.3s, color 0.3s;
        }

        .standard-card:hover .icon-wrapper {
            background: var(--secondary);
            color: white;
        }

        .card-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .card-subtitle {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 20px;
        }

        .arrow-icon {
            margin-top: auto;
            font-size: 18px;
            color: #ccc;
            transition: color 0.3s, transform 0.3s;
        }

        .standard-card:hover .arrow-icon {
            color: var(--secondary);
            transform: translateX(5px);
        }
    </style>
</head>
<body>

<?php include_once __DIR__ . '/../includes/student_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Explore Standards</h1>
        <p>Select your class to find relevant subjects and games.</p>
    </div>

    <div class="standards-grid">
        <?php foreach ($standards as $std): 
            $id = $std['standard_id'];
            $icon = $standard_icons[$id] ?? 'fa-graduation-cap'; // Default icon if ID > 7
        ?>
        <a href="subjects.php?standard=<?php echo $id; ?>" class="standard-card">
            <div class="icon-wrapper">
                <i class="fa-solid <?php echo $icon; ?>"></i>
            </div>
            <div class="card-title"><?php echo htmlspecialchars($std['standard_name']); ?></div>
            <div class="card-subtitle">Age-appropriate learning content</div>
            <div class="arrow-icon"><i class="fa-solid fa-arrow-right"></i></div>
        </a>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>