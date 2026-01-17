<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="top-nav">
    <div class="nav-left">
        <a href="../dashboards/teacher_dashboard.php" class="brand">
            <i class="fa-solid fa-chalkboard-user"></i> EduGame Teacher
        </a>
        <div class="nav-links">
            <a href="/gamified_education/teacher/dashboard.php" class="nav-item <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            <a href="/gamified_education/teacher/students.php" class="nav-item <?php echo $current_page == 'students.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-users"></i> Students
            </a>
            <a href="#" onclick="alert('Classes feature coming soon!'); return false;" class="nav-item">
                <i class="fa-solid fa-layer-group"></i> Classes
            </a>
        </div>
    </div>
    
    <div class="user-profile">
        <div class="user-info">
            <span><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Teacher'); ?></span>
            <small>Teacher</small>
        </div>
        <div class="avatar">
            <?php echo strtoupper(substr($_SESSION['full_name'] ?? 'T', 0, 1)); ?>
        </div>
        <a href="../auth/logout.php" style="margin-left: 15px; color: #ff4b5c; text-decoration: none; font-size: 18px;" title="Logout">
            <i class="fa-solid fa-right-from-bracket"></i>
        </a>
    </div>
</div>

<style>
    /* Navbar specific overrides if needed, otherwise inherits from dashboard CSS */
    .top-nav { background: white; padding: 0 40px; height: 70px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
    .nav-left { display: flex; align-items: center; gap: 60px; }
    .brand { font-size: 20px; font-weight: 700; color: #2575fc; text-decoration: none; display: flex; align-items: center; gap: 10px; }
    .nav-links { display: flex; gap: 30px; height: 100%; align-items: center; }
    .nav-item { text-decoration: none; color: #555; font-weight: 500; font-size: 15px; display: flex; align-items: center; gap: 10px; height: 70px; position: relative; transition: color 0.3s ease; }
    .nav-item:hover, .nav-item.active { color: #2575fc; }
    .nav-item::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 3px; background: #2575fc; transition: width 0.3s ease; border-radius: 3px 3px 0 0; }
    .nav-item:hover::after, .nav-item.active::after { width: 100%; }
    .user-profile { display: flex; align-items: center; gap: 15px; }
    .avatar { width: 40px; height: 40px; background: linear-gradient(135deg, #8ec5fc, #e0c3fc); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: white; font-weight: bold; }
</style>