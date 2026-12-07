<?php
// Database credentials live in config.php (not committed). See config.example.php.
$config = require __DIR__ . '/../config.php';

$conn = new mysqli(
    $config['DB_HOST'],
    $config['DB_USER'],
    $config['DB_PASS'],
    $config['DB_NAME']
);
if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed."]));
}
?>
