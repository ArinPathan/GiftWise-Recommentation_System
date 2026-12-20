<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function requireAdmin(): void {
    if (empty($_SESSION["admin_id"])) {
        header("Location: ../view/logindex.php");
        exit();
    }
}
function jsonResponse(array $payload, int $status = 200): void {
    http_response_code($status);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($payload);
    exit();
}
