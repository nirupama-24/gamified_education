<?php
session_start();
require_once "../config/db.php";

// --- Authentication & Role Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php?error=access_denied");
    exit;
}

$message = '';
$message_type = '';

// --- Handle Settings Update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    $settings_to_update = [
        // 1. User & Role Management
        'allow_parent_registration' => isset($_POST['allow_parent_registration']) ? '1' : '0',
        'allow_student_registration' => isset($_POST['allow_student_registration']) ? '1' : '0',
        'allow_multi_child_link' => isset($_POST['allow_multi_child_link']) ? '1' : '0',
        'min_password_length' => intval($_POST['min_password_length']),
        'session_timeout' => intval($_POST['session_timeout']),
        
        // 2. Game & Learning
        'questions_per_game' => intval($_POST['questions_per_game']),
        'game_time_limit' => intval($_POST['game_time_limit']),
        'daily_attempts_limit' => intval($_POST['daily_attempts_limit']),
        'min_score_completion' => intval($_POST['min_score_completion']),

        // 3. Progress & Levels
        'points_per_level' => intval($_POST['points_per_level']),
        'max_level' => intval($_POST['max_level']),
        'progress_model' => $_POST['progress_model'],

        // 4-6. Badges, Parents, Analytics
        'enable_badges' => isset($_POST['enable_badges']) ? '1' : '0',
        'parent_view_mode' => $_POST['parent_view_mode'],
        'parent_link_approval' => isset($_POST['parent_link_approval']) ? '1' : '0',
        'enable_analytics' => isset($_POST['enable_analytics']) ? '1' : '0',
        'data_retention_days' => intval($_POST['data_retention_days']),

        // 7-10. Content, Security, Notifications, System
        'site_name' => trim($_POST['site_name']),
        'theme_color' => trim($_POST['theme_color']),
        'contact_email' => trim($_POST['contact_email']),
        'enable_email_notifications' => isset($_POST['enable_email_notifications']) ? '1' : '0',
        'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0',
        'allow_registration' => isset($_POST['allow_registration']) ? '1' : '0', // Global Master Switch
        'enable_captcha' => isset($_POST['enable_captcha']) ? '1' : '0',
        'max_login_attempts' => intval($_POST['max_login_attempts']),
        'auto_backup' => isset($_POST['auto_backup']) ? '1' : '0'
    ];

    try {
        $conn->beginTransaction();
        $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = :value");
        
        foreach ($settings_to_update as $key => $value) {
            $stmt->execute([':key' => $key, ':value' => $value]);
        }
        
        $conn->commit();
        $message = "System settings updated successfully.";
        $message_type = 'success';
    } catch (Exception $e) {
        $conn->rollBack();
        $message = "Error updating settings: " . $e->getMessage();
        $message_type = 'error';
    }
}

// --- Fetch Current Settings ---
$current_settings = [
    'site_name' => 'Gamified Education',
    'contact_email' => 'admin@example.com',
    'maintenance_mode' => '0',
    'allow_registration' => '1',
    // Defaults for new settings
    'allow_parent_registration' => '1',
    'allow_student_registration' => '1',
    'allow_multi_child_link' => '1',
    'min_password_length' => '8',
    'session_timeout' => '30',
    'questions_per_game' => '10',
    'game_time_limit' => '300',
    'daily_attempts_limit' => '5',
    'min_score_completion' => '60',
    'points_per_level' => '100',
    'max_level' => '50',
    'progress_model' => 'score',
    'enable_badges' => '1',
    'parent_view_mode' => 'detailed',
    'parent_link_approval' => '0',
    'enable_analytics' => '1',
    'data_retention_days' => '365',
    'theme_color' => '#6a11cb',
    'enable_animations' => '1',
    'enable_captcha' => '0',
    'max_login_attempts' => '5',
    'enable_email_notifications' => '1',
    'auto_backup' => '0'
];

try {
    // Check if table exists first to avoid fatal errors if SQL hasn't been run
    $checkTable = $conn->query("SHOW TABLES LIKE 'system_settings'");
    if ($checkTable->rowCount() > 0) {
        $stmt = $conn->query("SELECT * FROM system_settings");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $current_settings[$row['setting_key']] = $row['setting_value'];
        }
    }
} catch (PDOException $e) {
    // Silent fail or log error
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        :root { --primary: #6a11cb; --secondary: #2575fc; --text-dark: #333; --bg-light: #f4f6fb; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-light); margin: 0; padding: 0; color: var(--text-dark); }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .card { 
            background: white; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); padding: 0; overflow: hidden; 
            border: 4px solid transparent;
            background-image: linear-gradient(white, white), linear-gradient(45deg, #F70A1C, #FBCACD);
            background-origin: border-box; background-clip: padding-box, border-box;
        }
        .page-header { margin-bottom: 30px; }
        
        /* Tabs Layout */
        .settings-layout { display: flex; min-height: 600px; }
        .settings-sidebar { width: 250px; background: #f8f9fa; border-right: 1px solid #eee; padding: 20px 0; }
        .tab-btn { display: block; width: 100%; padding: 15px 25px; border: none; background: none; text-align: left; font-family: inherit; font-size: 14px; color: #555; cursor: pointer; transition: all 0.2s; border-left: 3px solid transparent; }
        .tab-btn:hover { background: #e9ecef; color: var(--secondary); }
        .tab-btn.active { background: #eef2ff; color: var(--secondary); border-left-color: var(--secondary); font-weight: 600; }
        .tab-btn i { width: 25px; text-align: center; margin-right: 10px; }
        
        .settings-content { flex: 1; padding: 30px; }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

        .section-title { font-size: 18px; font-weight: 600; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #eee; color: var(--primary); }
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; box-sizing: border-box; }
        .form-text { font-size: 12px; color: #777; margin-top: 5px; }
        .btn-save { background: var(--secondary); color: white; border: none; padding: 12px 30px; border-radius: 8px; font-size: 16px; cursor: pointer; transition: background 0.3s; }
        .btn-save:hover { background: #1a5bca; }
        .message { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .message.success { background: #d4edda; color: #155724; }
        .message.error { background: #f8d7da; color: #721c24; }
        
        /* Toggle Switch */
        .switch { position: relative; display: inline-block; width: 50px; height: 26px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: var(--secondary); }
        input:checked + .slider:before { transform: translateX(24px); }
        .toggle-wrapper { display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; padding: 15px; background: #f9f9f9; border-radius: 10px; }
        .toggle-wrapper strong { display: block; margin-bottom: 2px; }
    </style>
</head>
<body>
<?php include_once __DIR__ . '/../includes/admin_navbar.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>System Settings</h1>
        <p>Manage global configurations for the platform.</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST">
            <div class="settings-layout">
                <!-- Sidebar Tabs -->
                <div class="settings-sidebar">
                    <button type="button" class="tab-btn active" onclick="openTab(event, 'tab-general')"><i class="fa-solid fa-sliders"></i> General & UI</button>
                    <button type="button" class="tab-btn" onclick="openTab(event, 'tab-users')"><i class="fa-solid fa-users-gear"></i> Users & Roles</button>
                    <button type="button" class="tab-btn" onclick="openTab(event, 'tab-game')"><i class="fa-solid fa-gamepad"></i> Game & Learning</button>
                    <button type="button" class="tab-btn" onclick="openTab(event, 'tab-progress')"><i class="fa-solid fa-chart-line"></i> Progress & Levels</button>
                    <button type="button" class="tab-btn" onclick="openTab(event, 'tab-parents')"><i class="fa-solid fa-user-shield"></i> Parent Monitoring</button>
                    <button type="button" class="tab-btn" onclick="openTab(event, 'tab-security')"><i class="fa-solid fa-lock"></i> Security & System</button>
                </div>

                <!-- Tab Content -->
                <div class="settings-content">
                    
                    <!-- 1. General & UI Settings -->
                    <div id="tab-general" class="tab-pane active">
                        <div class="section-title">Content & UI Settings</div>
                        <div class="form-group">
                            <label>Site Name</label>
                            <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($current_settings['site_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Theme Color (Primary)</label>
                            <input type="color" name="theme_color" class="form-control" style="height: 50px;" value="<?php echo htmlspecialchars($current_settings['theme_color']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Contact Email</label>
                            <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($current_settings['contact_email']); ?>" required>
                        </div>
                        <div class="toggle-wrapper">
                            <div><strong>Enable Email Notifications</strong><div style="font-size: 13px; color: #777;">Send alerts for new registrations and badges</div></div>
                            <label class="switch"><input type="checkbox" name="enable_email_notifications" <?php echo $current_settings['enable_email_notifications'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                    </div>

                    <!-- 2. User & Role Management -->
                    <div id="tab-users" class="tab-pane">
                        <div class="section-title">User & Role Management</div>
                        <div class="toggle-wrapper">
                            <div><strong>Allow Public Registration</strong><div style="font-size: 13px; color: #777;">Master switch for new signups</div></div>
                            <label class="switch"><input type="checkbox" name="allow_registration" <?php echo $current_settings['allow_registration'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                        <div class="toggle-wrapper">
                            <div><strong>Allow Student Registration</strong><div style="font-size: 13px; color: #777;">Can students self-register?</div></div>
                            <label class="switch"><input type="checkbox" name="allow_student_registration" <?php echo $current_settings['allow_student_registration'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                        <div class="toggle-wrapper">
                            <div><strong>Allow Parent Registration</strong><div style="font-size: 13px; color: #777;">Can parents self-register?</div></div>
                            <label class="switch"><input type="checkbox" name="allow_parent_registration" <?php echo $current_settings['allow_parent_registration'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                        <div class="form-group">
                            <label>Minimum Password Length</label>
                            <input type="number" name="min_password_length" class="form-control" value="<?php echo intval($current_settings['min_password_length']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Session Timeout (Minutes)</label>
                            <input type="number" name="session_timeout" class="form-control" value="<?php echo intval($current_settings['session_timeout']); ?>">
                        </div>
                    </div>

                    <!-- 3. Game & Learning -->
                    <div id="tab-game" class="tab-pane">
                        <div class="section-title">Game & Learning Rules</div>
                        <div class="form-group">
                            <label>Questions Per Game</label>
                            <input type="number" name="questions_per_game" class="form-control" value="<?php echo intval($current_settings['questions_per_game']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Game Time Limit (Seconds)</label>
                            <input type="number" name="game_time_limit" class="form-control" value="<?php echo intval($current_settings['game_time_limit']); ?>">
                            <div class="form-text">Set to 0 for no limit.</div>
                        </div>
                        <div class="form-group">
                            <label>Daily Attempts Limit</label>
                            <input type="number" name="daily_attempts_limit" class="form-control" value="<?php echo intval($current_settings['daily_attempts_limit']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Minimum Score for Completion (%)</label>
                            <input type="number" name="min_score_completion" class="form-control" value="<?php echo intval($current_settings['min_score_completion']); ?>">
                        </div>
                    </div>

                    <!-- 4. Progress & Levels -->
                    <div id="tab-progress" class="tab-pane">
                        <div class="section-title">Progress & Level Settings</div>
                        <div class="form-group">
                            <label>Points Per Level</label>
                            <input type="number" name="points_per_level" class="form-control" value="<?php echo intval($current_settings['points_per_level']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Maximum Level</label>
                            <input type="number" name="max_level" class="form-control" value="<?php echo intval($current_settings['max_level']); ?>">
                        </div>
                        <div class="form-group">
                            <label>Progress Calculation Model</label>
                            <select name="progress_model" class="form-control">
                                <option value="score" <?php echo $current_settings['progress_model'] == 'score' ? 'selected' : ''; ?>>Score Based (Total Points)</option>
                                <option value="completion" <?php echo $current_settings['progress_model'] == 'completion' ? 'selected' : ''; ?>>Completion Based (Games Played)</option>
                            </select>
                        </div>
                        <div class="toggle-wrapper">
                            <div><strong>Enable Badges System</strong><div style="font-size: 13px; color: #777;">Award badges for achievements</div></div>
                            <label class="switch"><input type="checkbox" name="enable_badges" <?php echo $current_settings['enable_badges'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                    </div>

                    <!-- 5. Parent Monitoring -->
                    <div id="tab-parents" class="tab-pane">
                        <div class="section-title">Parent Monitoring Settings</div>
                        <div class="form-group">
                            <label>Parent View Mode</label>
                            <select name="parent_view_mode" class="form-control">
                                <option value="detailed" <?php echo $current_settings['parent_view_mode'] == 'detailed' ? 'selected' : ''; ?>>Detailed Reports (Recommended)</option>
                                <option value="summary" <?php echo $current_settings['parent_view_mode'] == 'summary' ? 'selected' : ''; ?>>Summary Only</option>
                            </select>
                        </div>
                        <div class="toggle-wrapper">
                            <div><strong>Allow Multi-Child Linking</strong><div style="font-size: 13px; color: #777;">Can parents link more than one student?</div></div>
                            <label class="switch"><input type="checkbox" name="allow_multi_child_link" <?php echo $current_settings['allow_multi_child_link'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                        <div class="toggle-wrapper">
                            <div><strong>Require Admin Approval for Linking</strong><div style="font-size: 13px; color: #777;">Verify parent-child relationships manually</div></div>
                            <label class="switch"><input type="checkbox" name="parent_link_approval" <?php echo $current_settings['parent_link_approval'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                    </div>

                    <!-- 6. Security & System -->
                    <div id="tab-security" class="tab-pane">
                        <div class="section-title">Security & System Health</div>
                        <div class="toggle-wrapper">
                            <div><strong>Maintenance Mode</strong><div style="font-size: 13px; color: #777;">Prevent users from logging in (Admins excluded)</div></div>
                            <label class="switch"><input type="checkbox" name="maintenance_mode" <?php echo $current_settings['maintenance_mode'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                        <div class="toggle-wrapper">
                            <div><strong>Enable CAPTCHA on Login</strong><div style="font-size: 13px; color: #777;">Protect against bot attacks</div></div>
                            <label class="switch"><input type="checkbox" name="enable_captcha" <?php echo $current_settings['enable_captcha'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                        <div class="form-group">
                            <label>Max Login Attempts</label>
                            <input type="number" name="max_login_attempts" class="form-control" value="<?php echo intval($current_settings['max_login_attempts']); ?>">
                        </div>
                        
                        <div class="section-title" style="margin-top: 30px;">Analytics & Data</div>
                        <div class="toggle-wrapper">
                            <div><strong>Enable System Analytics</strong><div style="font-size: 13px; color: #777;">Track user activity and game stats</div></div>
                            <label class="switch"><input type="checkbox" name="enable_analytics" <?php echo $current_settings['enable_analytics'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                        <div class="form-group">
                            <label>Data Retention (Days)</label>
                            <input type="number" name="data_retention_days" class="form-control" value="<?php echo intval($current_settings['data_retention_days']); ?>">
                        </div>

                        <div class="section-title" style="margin-top: 30px;">Backup</div>
                        <div class="toggle-wrapper">
                            <div><strong>Automatic Daily Backup</strong><div style="font-size: 13px; color: #777;">Backup database every 24 hours</div></div>
                            <label class="switch"><input type="checkbox" name="auto_backup" <?php echo $current_settings['auto_backup'] == '1' ? 'checked' : ''; ?>><span class="slider"></span></label>
                        </div>
                        <button type="button" class="btn-save" style="background: #777; margin-top: 10px;" onclick="alert('Database export started...');"><i class="fa-solid fa-download"></i> Export Database Now</button>
                    </div>

                    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                        <button type="submit" name="update_settings" class="btn-save">Save All Changes</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        
        // Hide all tab content
        tabcontent = document.getElementsByClassName("tab-pane");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
            tabcontent[i].classList.remove("active");
        }
        
        // Remove active class from all buttons
        tablinks = document.getElementsByClassName("tab-btn");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
        
        // Show the current tab and add active class to button
        document.getElementById(tabName).style.display = "block";
        setTimeout(() => {
            document.getElementById(tabName).classList.add("active");
        }, 10);
        evt.currentTarget.className += " active";
    }
</script>

</body>
</html>