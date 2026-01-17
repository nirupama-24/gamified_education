<?php
// Detailed login debugging script
session_start();
require_once "config/db.php";

echo "<h2>🔍 Login Debugging Tool</h2>";
echo "<style>body { font-family: Arial; padding: 20px; } table { border-collapse: collapse; margin: 10px 0; } th, td { border: 1px solid #ddd; padding: 8px; text-align: left; } th { background: #f2f2f2; }</style>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier']);
    $password = $_POST['password'];
    
    echo "<h3>Testing Login for: " . htmlspecialchars($identifier) . "</h3>";
    
    // Step 1: Check if user exists
    echo "<h4>Step 1: Checking if user exists...</h4>";
    try {
        $sql = "SELECT * FROM users WHERE email = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $identifier]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            echo "✅ User found!<br>";
            echo "<table>";
            echo "<tr><th>Field</th><th>Value</th></tr>";
            echo "<tr><td>User ID</td><td>" . $user['user_id'] . "</td></tr>";
            echo "<tr><td>Name</td><td>" . htmlspecialchars($user['name']) . "</td></tr>";
            echo "<tr><td>Email</td><td>" . htmlspecialchars($user['email']) . "</td></tr>";
            echo "<tr><td>Role</td><td>" . htmlspecialchars($user['role']) . "</td></tr>";
            echo "<tr><td>Standard</td><td>" . $user['standard'] . "</td></tr>";
            echo "<tr><td>Password Hash Length</td><td>" . strlen($user['password']) . " characters</td></tr>";
            echo "<tr><td>Password Hash (first 60 chars)</td><td>" . htmlspecialchars(substr($user['password'], 0, 60)) . "...</td></tr>";
            echo "<tr><td>Password Hash Starts With</td><td>" . htmlspecialchars(substr($user['password'], 0, 7)) . "</td></tr>";
            echo "</table>";
            
            // Step 2: Test password verification
            echo "<h4>Step 2: Testing password verification...</h4>";
            echo "Input password length: " . strlen($password) . " characters<br>";
            echo "Input password (first 3 chars): " . htmlspecialchars(substr($password, 0, 3)) . "***<br><br>";
            
            $passwordMatch = password_verify($password, $user['password']);
            
            if ($passwordMatch) {
                echo "✅ <strong style='color: green;'>PASSWORD VERIFICATION SUCCESSFUL!</strong><br>";
            } else {
                echo "❌ <strong style='color: red;'>PASSWORD VERIFICATION FAILED!</strong><br>";
                
                // Additional debugging
                echo "<h4>Debugging password mismatch...</h4>";
                
                // Check if password hash looks valid
                if (strlen($user['password']) < 60) {
                    echo "⚠️ Warning: Password hash is shorter than expected (should be ~60 chars for bcrypt)<br>";
                }
                
                if (!str_starts_with($user['password'], '$2')) {
                    echo "⚠️ Warning: Password hash doesn't start with \$2 (not a bcrypt hash)<br>";
                    echo "This suggests the password might be stored in MD5 or plain text format.<br>";
                }
                
                // Try to verify with MD5 (in case old passwords)
                if (md5($password) === $user['password']) {
                    echo "⚠️ Password matches MD5 hash (old format). You need to update the password.<br>";
                }
                
                // Show what the hash should look like
                $testHash = password_hash($password, PASSWORD_DEFAULT);
                echo "<br>If we hash your password now, it would be: " . htmlspecialchars($testHash) . "<br>";
                echo "But stored hash is: " . htmlspecialchars($user['password']) . "<br>";
            }
            
            // Step 3: Test role mapping
            echo "<h4>Step 3: Testing role mapping...</h4>";
            function getRoleId($role) {
                $roleMap = [
                    'admin' => 1,
                    'student' => 2,
                    'teacher' => 3,
                    'parent' => 4
                ];
                return $roleMap[strtolower($role)] ?? 2;
            }
            $role_id = getRoleId($user['role']);
            echo "Role: " . htmlspecialchars($user['role']) . " → Role ID: " . $role_id . "<br>";
            
        } else {
            echo "❌ User NOT found with email: " . htmlspecialchars($identifier) . "<br>";
            echo "<br>Checking for similar emails...<br>";
            $sql = "SELECT email FROM users WHERE email LIKE :pattern";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':pattern' => '%' . $identifier . '%']);
            $similar = $stmt->fetchAll(PDO::FETCH_COLUMN);
            if (count($similar) > 0) {
                echo "Found similar emails:<br>";
                foreach ($similar as $email) {
                    echo "- " . htmlspecialchars($email) . "<br>";
                }
            }
        }
    } catch (PDOException $e) {
        echo "❌ Database Error: " . $e->getMessage() . "<br>";
    }
    
    echo "<hr>";
}

// Show all users for reference
echo "<h3>All Users in Database:</h3>";
try {
    $stmt = $conn->query("SELECT user_id, name, email, role, standard FROM users ORDER BY user_id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($users) > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Standard</th></tr>";
        foreach ($users as $u) {
            echo "<tr>";
            echo "<td>" . $u['user_id'] . "</td>";
            echo "<td>" . htmlspecialchars($u['name']) . "</td>";
            echo "<td>" . htmlspecialchars($u['email']) . "</td>";
            echo "<td>" . htmlspecialchars($u['role']) . "</td>";
            echo "<td>" . $u['standard'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No users found in database.<br>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}
?>

<h3>Test Login:</h3>
<form method="POST">
    <label>Email: <input type="email" name="identifier" required></label><br><br>
    <label>Password: <input type="password" name="password" required></label><br><br>
    <button type="submit">Test Login</button>
</form>

<p><a href="auth/login.php">Go to Actual Login Page</a></p>
