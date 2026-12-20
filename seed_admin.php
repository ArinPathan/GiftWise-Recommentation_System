<?php
// Run once after importing giftwise.sql, then delete or protect this file.
require_once __DIR__ . "/../config/database.php";
$email = "admin12@gmail.com";
$initialPassword = "admin@12";
$name = "Giftwise Admin";
$check = $conn->prepare("SELECT id FROM admins WHERE email=?");
$check->bind_param("s", $email); $check->execute(); $exists = $check->get_result()->fetch_assoc(); $check->close();
if (!$exists) {
    $hash = password_hash($initialPassword, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admins (full_name,email,password_hash) VALUES (?,?,?)");
    $stmt->bind_param("sss", $name, $email, $hash); $stmt->execute(); $stmt->close();
    echo "Initial admin created. Change the password after first login.";
} else { echo "Admin already exists; no changes made."; }
