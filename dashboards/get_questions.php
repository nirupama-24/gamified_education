<?php
session_start();
require_once "../config/db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Endpoint deprecated (Monster Vocab Removed)
echo json_encode(['error' => 'Game removed']);
?>