<?php
session_start();
require_once "../config/db.php";

$identifier = trim($_POST['identifier']);
$password = trim($_POST['password']); // Trim password too in case of copy-paste issues

// Map role ENUM to role_id integer for session
function getRoleId($role) {
    $roleMap = [
        'admin' => 1,
        'student' => 2,
        'teacher' => 3,
        'parent' => 4
    ];
    return $roleMap[strtolower($role)] ?? 2; // Default to student
}

// Query using only email (username column doesn't exist in database)
// Use LOWER() for case-insensitive email matching
try {
    $sql = "SELECT * FROM users WHERE LOWER(email) = LOWER(:id)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $identifier]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Login Query Error: " . $e->getMessage());
    header("Location: login.php?error=database_error");
    exit;
}

if ($user) {
    // Check password - support both bcrypt (password_hash) and MD5 (legacy)
    $passwordMatch = false;
    
    // First try modern bcrypt verification
    // Check if password hash looks like bcrypt/argon2 (starts with $2 or $argon)
    $isModernHash = (strlen($user['password']) >= 60 && 
                     (substr($user['password'], 0, 2) === '$2' || substr($user['password'], 0, 6) === '$argon'));
    
    if ($isModernHash) {
        // Modern password hash (bcrypt or argon2)
        $passwordMatch = password_verify($password, $user['password']);
    } else {
        // Legacy MD5 hash (for old sample data)
        $passwordMatch = (md5($password) === $user['password']);
        
        // If MD5 matches, upgrade to bcrypt for future logins
        if ($passwordMatch) {
            try {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare("UPDATE users SET password = :hash WHERE user_id = :id");
                $updateStmt->execute([':hash' => $newHash, ':id' => $user['user_id']]);
            } catch (PDOException $e) {
                error_log("Failed to upgrade password hash: " . $e->getMessage());
            }
        }
    }
    
    if ($passwordMatch) {
    // Map role ENUM to role_id for session compatibility
    $role_id = getRoleId($user['role']);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['role_id'] = $role_id;
    $_SESSION['full_name'] = $user['name']; // Database has 'name', not 'full_name'

    switch ($role_id) {
        case 1:
            header("Location: ../admin/dashboard.php");
            break;
        case 2:
            header("Location: ../dashboards/student_dashboard.php");
            break;
        case 3:
            header("Location: ../dashboards/teacher_dashboard.php");
            break;
        case 4:
            header("Location: ../parent/dashboard.php");
            break;
        default:
            header("Location: ../dashboards/student_dashboard.php");
            break;
    }
    exit;
    } else {
        // Password doesn't match
        error_log("Login failed: Password mismatch for email: " . $identifier);
        header("Location: login.php?error=invalid_credentials");
        exit;
    }
} else {
    // User not found
    error_log("Login failed: User not found for email: " . $identifier);
    header("Location: login.php?error=invalid_credentials");
    exit;
}
