<?php
require_once __DIR__ . "/../config/database.php";
function findAdminByEmail(string $email): ?array {
    global $conn;
    $stmt = $conn->prepare("SELECT id, full_name, email, password_hash FROM admins WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}
function updateAdminProfile(int $id, string $name, string $email, string $newHash): bool {
    global $conn;
    $stmt = $conn->prepare("UPDATE admins SET full_name=?, email=?, password_hash=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $newHash, $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
function getAdminById(int $id): ?array {
    global $conn;
    $stmt = $conn->prepare("SELECT id, full_name, email FROM admins WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}
