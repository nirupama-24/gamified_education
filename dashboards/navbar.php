<style>
    /* Basic Navbar Styles */
    .navbar {
        overflow: hidden;
        font-family: Arial, sans-serif;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    .navbar a {
        float: left;
        display: block;
        color: #333;
        text-align: center;
        padding: 14px 20px;
        text-decoration: none;
        font-size: 16px;
    }

    .navbar a:hover {
        background-color: #1a5bca;
        color: white;
    }

    .navbar-right {
        float: right;
    }

    /* Navbar Buttons (Matching Home Page) */
    .nav-btn {
        background: linear-gradient(90deg, #6a11cb, #2575fc) !important;
        border-radius: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        transition: transform 0.2s;
        margin: 5px 10px !important;
        padding: 10px 25px !important;
        color: white !important;
    }
    .nav-btn:hover { transform: scale(1.05); }
</style>

<div class="navbar">
    <!-- Brand / Home Link -->
    <a href="/gamified_education/dashboards/student_dashboard.php" style="font-weight:bold;">Gamified Edu 🎓</a>

    <div class="navbar-right">
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Show User Name and Logout if logged in -->
            <a href="#" style="cursor:default;">👤 <?php echo htmlspecialchars($_SESSION['full_name']); ?></a>
            <a href="/gamified_education/auth/logout.php" style="background:#ff4b5c;">Logout</a>
        <?php else: ?>
            <!-- Show Login if not logged in -->
            <a href="/gamified_education/auth/login.php" class="nav-btn">Login</a>
            <a href="/gamified_education/auth/signup.php" class="nav-btn">Register</a>
        <?php endif; ?>
    </div>
</div>