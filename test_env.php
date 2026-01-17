<?php
// 🧪 Diagnostic Script
// Access this via: http://localhost/gamified_education/test_env.php

echo "<h1>✅ Apache & PHP are working!</h1>";
echo "<hr>";

echo "<h3>📂 Path Information</h3>";
echo "<strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "<strong>Current File Path:</strong> " . __FILE__ . "<br>";
echo "<strong>Project Directory:</strong> " . __DIR__ . "<br>";

echo "<h3>🌐 URL Information</h3>";
echo "<strong>Requested URL:</strong> " . $_SERVER['REQUEST_URI'] . "<br>";
echo "<strong>Server Name:</strong> " . $_SERVER['SERVER_NAME'] . "<br>";
echo "<strong>Server Port:</strong> " . $_SERVER['SERVER_PORT'] . "<br>";

echo "<h3>🛠️ Troubleshooting</h3>";
echo "1. Ensure your project folder in <code>htdocs</code> is named exactly <strong>gamified_education</strong>.<br>";
echo "2. If you see this page, PHP is working correctly.<br>";
echo "3. If you get a 404 on other pages, check the file names (case-sensitive on some systems).<br>";
?>