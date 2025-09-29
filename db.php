<?php
// db.php - simple mysqli connection using constants
define('DB_HOST','127.0.0.1');
define('DB_USER','root');
define('DB_PASS',''); // adjust for your environment
define('DB_NAME','customer_app');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    http_response_code(500);
    die("DB connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
?>