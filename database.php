<?php
// Change these values to match your local XAMPP/MySQL configuration.
$host = "localhost";
$user = "root";
$password = "";
$database = "giftwise_db";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
