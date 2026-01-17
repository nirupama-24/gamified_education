<?php $active_page = basename($_SERVER['PHP_SELF']); ?>
<style>
    .top-nav { background: white; padding: 0 40px; height: 70px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
    .nav-left { display: flex; align-items: center; gap: 60px; }
    .brand { font-size: 20px; font-weight: 700; color: var(--secondary); text-decoration: none; display: flex; align-items: center; gap: 10px; white-space: nowrap; }
    .nav-links { display: flex; gap: 30px; height: 100%; align-items: center; }
    .nav-item { text-decoration: none; color: #555; font-weight: 500; font-size: 15px; display: flex; align-items: center; gap: 10px; height: 70px; position: relative; transition: color 0.3s ease; }
    .nav-item i { font-size: 16px; color: #888; transition: color 0.3s ease; }
    .nav-item:hover, .nav-item.active { color: var(--secondary); }
    .nav-item:hover i, .nav-item.active i { color: var(--secondary); }
    .nav-item::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 3px; background: var(--secondary); transition: width 0.3s ease; border-radius: 3px 3px 0 0; }
    .nav-item:hover::after, .nav-item.active::after { width: 100%; }
    .user-profile { display: flex; align-items: center; gap: 15px; }
    .avatar { width: 40px; height: 40px; background: linear-gradient(135deg, #e0c3fc, #8ec5fc); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: white; font-weight: bold; }
    .user-info span { display: block; font-size: 14px; font-weight: 600; }
    .user-info small { color: var(--text-light); font-size: 12px; }
</style>
<nav class="top-nav">
    <div class="nav-left">
        <a href="dashboard.php" class="brand">
            <i class="fa-solid fa-user-shield"></i> Parent Dashboard
        </a>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-item <?php if($active_page == 'dashboard.php') echo 'active'; ?>">
                <i class="fa-solid fa-border-all"></i> <span>Overview</span>
            </a>
            <a href="children.php" class="nav-item <?php if($active_page == 'children.php') echo 'active'; ?>">
                <i class="fa-solid fa-users"></i> <span>Manage Children</span>
            </a>
        </div>
    </div>
    <div class="user-profile">
        <div class="user-info">
            <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
            <small>Parent</small>
        </div>
        <div class="avatar">
            <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
        </div>
        <a href="../auth/logout.php" style="color: #ff4b5c; margin-left: 10px;" title="Logout"><i class="fa-solid fa-sign-out-alt"></i></a>
    </div>
</nav>