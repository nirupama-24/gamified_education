<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fruit Count Pop</title>

    <!-- Game CSS -->
    <link rel="stylesheet" href="fruit-count-pop.css">

    <!-- Icons (optional but fine) -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<?php include_once("../../../includes/student_navbar.php"); ?>

<div class="game-container">
    <h1>🍎 Fruit Count Pop 🍌</h1>

    <div id="question">How many fruits?</div>

    <div id="game-area"></div>

    <div id="number-buttons"></div>
</div>

<!-- Game JS -->
<script src="fruit-count-pop.js"></script>

</body>
</html>
