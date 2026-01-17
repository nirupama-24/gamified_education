<?php
// Debug script to test registration and login
require_once "config/db.php";

echo "<h2>Login Debug Test</h2>";

// Test 1: Check database connection
echo "<h3>1. Database Connection</h3>";
try {
    $test = $conn->query("SELECT 1");
    echo "✅ Database connection successful<br>";
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    exit;
}

// Test 2: Check users table structure
echo "<h3>2. Users Table Structure</h3>";
try {
    $stmt = $conn->query("DESCRIBE users");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    echo "❌ Error checking table structure: " . $e->getMessage() . "<br>";
}

// Test 3: List all users
echo "<h3>3. Existing Users</h3>";
try {
    $stmt = $conn->query("SELECT user_id, name, email, role, standard, LENGTH(password) as pwd_len FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($users) > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Standard</th><th>Password Length</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['user_id'] . "</td>";
            echo "<td>" . htmlspecialchars($user['name']) . "</td>";
            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td>" . htmlspecialchars($user['role']) . "</td>";
            echo "<td>" . $user['standard'] . "</td>";
            echo "<td>" . $user['pwd_len'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No users found in database.<br>";
    }
} catch (PDOException $e) {
    echo "❌ Error fetching users: " . $e->getMessage() . "<br>";
}

// Test 4: Test password hashing
echo "<h3>4. Password Hashing Test</h3>";
$testPassword = "test123";
$hash = password_hash($testPassword, PASSWORD_DEFAULT);
echo "Original password: " . htmlspecialchars($testPassword) . "<br>";
echo "Hashed password: " . htmlspecialchars($hash) . "<br>";
echo "Hash length: " . strlen($hash) . "<br>";
$verify = password_verify($testPassword, $hash);
echo "Verification test: " . ($verify ? "✅ PASS" : "❌ FAIL") . "<br>";

// Test 5: Test login query
echo "<h3>5. Test Login Query</h3>";
if (isset($_GET['email'])) {
    $testEmail = $_GET['email'];
    try {
        $sql = "SELECT * FROM users WHERE email = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $testEmail]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            echo "✅ User found:<br>";
            echo "ID: " . $user['user_id'] . "<br>";
            echo "Name: " . htmlspecialchars($user['name']) . "<br>";
            echo "Email: " . htmlspecialchars($user['email']) . "<br>";
            echo "Role: " . htmlspecialchars($user['role']) . "<br>";
            echo "Password hash (first 50 chars): " . substr($user['password'], 0, 50) . "...<br>";
            
            if (isset($_GET['password'])) {
                $testPwd = $_GET['password'];
                $verify = password_verify($testPwd, $user['password']);
                echo "Password verification: " . ($verify ? "✅ MATCH" : "❌ NO MATCH") . "<br>";
            }
        } else {
            echo "❌ User not found with email: " . htmlspecialchars($testEmail) . "<br>";
        }
    } catch (PDOException $e) {
        echo "❌ Error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "To test login, add ?email=your@email.com&password=yourpassword to the URL<br>";
}

echo "<hr>";
echo "<p><a href='auth/login.php'>Go to Login</a> | <a href='auth/signup.php'>Go to Signup</a></p>";
?>
