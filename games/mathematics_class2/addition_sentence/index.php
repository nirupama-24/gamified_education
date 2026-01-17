<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Addition Sentence</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<?php include "addition_sentence.php"; ?>

<script src="game.js"></script>
</body>
</html>
