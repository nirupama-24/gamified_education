<?php
/* 
 Database Configuration File
 Centralized database connection using PDO
*/

$host = "localhost";
$db_name = "gamified_education";
$username = "root";
$password = ""; // XAMPP default

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$db_name;charset=utf8",
        $username,
        $password
    );

    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>
