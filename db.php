<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'beckys_stores');
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("<p style='color:#ff69b4;text-align:center;padding:40px;'>⚠️ Database error. Please try again.</p>");
}
$conn->set_charset("utf8mb4");
?>
