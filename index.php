<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome - Gamified Education</title>
    <style>
        :root{
          --p1: #f7b9b6;
          --p2: #f9cfcd;
          --p3: #fbefee;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(122deg, var(--p1) 0%, var(--p2) 50%, var(--p3) 100%);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .element {
          background: linear-gradient(122deg, var(--p1) 0%, var(--p2) 50%, var(--p3) 100%);
        }
        .hero {
            text-align: center;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            padding-bottom: 200px;
        }
        h1 { color: #2575fc; font-size: 48px; margin-bottom: 10px; }
        p { font-size: 20px; color: #555; }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 10px;
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }
        .btn:hover { transform: scale(1.05); }
        .btn-logout { background: #ff4b5c; background-image: none; }
    </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="hero">
    <h1>Welcome to Gamified Education 🎓</h1>
    <p>Learn, Play, and Earn Rewards!</p>
    
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php
                $dash = "dashboards/student_dashboard.php";
                if ($_SESSION['role_id'] == 1) $dash = "admin/dashboard.php";
                if ($_SESSION['role_id'] == 3) $dash = "dashboards/teacher_dashboard.php";
                if ($_SESSION['role_id'] == 4) $dash = "parent/dashboard.php";
            ?>
            <a href="<?php echo $dash; ?>" class="btn">Go to Dashboard</a>
            <a href="auth/logout.php" class="btn btn-logout">Logout</a>
        <?php else: ?>
            <a href="auth/login.php" class="btn">Login</a>
            <a href="auth/signup.php" class="btn">Register</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
