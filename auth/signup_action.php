<?php
require_once "../config/db.php";

// Basic validation
if (
    empty($_POST['full_name']) ||
    !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) ||
    empty($_POST['password'])
) {
    header("Location: signup.php?error=invalid_input");
    exit;
}

// Get form data
$name     = trim($_POST['full_name']);
$email    = trim($_POST['email']);
$role_id  = !empty($_POST['role_id']) ? (int)$_POST['role_id'] : 2;
// Handle standard_id - if empty or 0, default to 1
$standard = !empty($_POST['standard_id']) && $_POST['standard_id'] !== '' ? (int)$_POST['standard_id'] : 1;
if ($standard < 1) $standard = 1; // Ensure minimum value

// Map role_id to role ENUM value
$roleMap = [
    1 => 'admin',
    2 => 'student',
    3 => 'student', // Teacher not in ENUM, map to student for now
    4 => 'parent'
];
$role = $roleMap[$role_id] ?? 'student';

// Hash password
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Check if email already exists
$checkSql = "SELECT user_id FROM users WHERE email = :email";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->execute([':email' => $email]);

if ($checkStmt->rowCount() > 0) {
    header("Location: signup.php?error=exists");
    exit;
}

// Insert user
try {
    $sql = "INSERT INTO users (name, email, password, role, standard)
            VALUES (:name, :email, :password, :role, :standard)";

    $stmt = $conn->prepare($sql);

    $result = $stmt->execute([
        ':name'     => $name,
        ':email'    => $email,
        ':password' => $password,
        ':role'     => $role,
        ':standard' => $standard
    ]);

    if ($result) {
        // Verify the user was inserted
        $verifyStmt = $conn->prepare("SELECT user_id, email, role FROM users WHERE email = :email");
        $verifyStmt->execute([':email' => $email]);
        $insertedUser = $verifyStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($insertedUser) {
            error_log("User registered successfully: ID=" . $insertedUser['user_id'] . ", Email=" . $insertedUser['email']);
        } else {
            error_log("Warning: User registration appeared successful but user not found in database");
        }
        
        header("Location: login.php?signup=success");
        exit;
    } else {
        throw new Exception("Insert statement returned false");
    }
} catch (PDOException $e) {
    // Log error for debugging
    error_log("Signup Error: " . $e->getMessage());
    error_log("Signup Error Details - Name: $name, Email: $email, Role: $role, Standard: $standard");
    header("Location: signup.php?error=database_error");
    exit;
}
