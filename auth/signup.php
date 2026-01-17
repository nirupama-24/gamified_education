<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        body { font-family: 'Poppins', sans-serif; background: #f4f6fb; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        h2 { color: #333; margin-bottom: 20px; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        button { width: 100%; padding: 12px; background: #2575fc; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; transition: background 0.3s; font-family: inherit; font-weight: 500; }
        button:hover { background: #1a5bca; }
        a { color: #2575fc; text-decoration: none; font-size: 14px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Create Account 🚀</h2>
        <?php if(isset($_GET['error'])): ?>
            <div class="error" style="color: #ff4b5c; font-size: 14px; margin-bottom: 15px; background: #fff5f5; padding: 10px; border-radius: 5px;">
                <?php 
                    if($_GET['error'] == 'invalid_input') echo "Please fill in all required fields correctly.";
                    elseif($_GET['error'] == 'exists') echo "An account with this email already exists.";
                    elseif($_GET['error'] == 'database_error') echo "Registration failed. Please try again.";
                    else echo "An error occurred. Please try again.";
                ?>
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['signup'])): ?>
            <div style="color: #28a745; font-size: 14px; margin-bottom: 15px; background: #f0fff4; padding: 10px; border-radius: 5px;">
                Account created successfully! Please login.
            </div>
        <?php endif; ?>
        <form action="signup_action.php" method="POST">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            
            <select name="role_id" required>
                <option value="2">Student</option>
                <option value="3">Teacher</option>
                <option value="4">Parent</option>
            </select>

            <select name="standard_id">
                <option value="">Select Class (Students Only)</option>
                <?php for($i=1; $i<=10; $i++) echo "<option value='$i'>Standard $i</option>"; ?>
            </select>

            <button type="submit">Sign Up</button>
        </form>
        <p style="margin-top: 20px; font-size: 14px; color: #777;">Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>
</html>