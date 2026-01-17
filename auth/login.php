<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        body { font-family: 'Poppins', sans-serif; background: #f4f6fb; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        h2 { color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; padding: 12px; background: #6a11cb; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; transition: background 0.3s; font-family: inherit; font-weight: 500; }
        button:hover { background: #2575fc; }
        .error { color: #ff4b5c; font-size: 14px; margin-bottom: 15px; background: #fff5f5; padding: 10px; border-radius: 5px; }
        a { color: #6a11cb; text-decoration: none; font-size: 14px; font-weight: 500; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Welcome Back 👋</h2>
        <?php if(isset($_GET['error'])): ?>
            <div class="error">
                <?php 
                    if($_GET['error'] == 'access_denied') echo "Please login to access this page.";
                    else echo "Invalid credentials. Please try again."; 
                ?>
            </div>
        <?php endif; ?>
        <form action="login_action.php" method="POST">
            <input type="text" name="identifier" placeholder="Email or Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p style="margin-top: 20px; font-size: 14px; color: #777;">Don't have an account? <a href="signup.php">Sign up</a></p>
    </div>
</body>
</html>