<?php
session_start();
if ($_SESSION['role_id'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<h2>Welcome Admin</h2>
<p>Hello, <?php echo $_SESSION['full_name']; ?></p>
<a href="../auth/logout.php">Logout</a>
