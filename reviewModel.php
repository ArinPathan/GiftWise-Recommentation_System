<?php
require_once __DIR__ . "/../config/database.php";
function reviewList(string $sort = "recent"): array {
    global $conn;
    $order = "r.created_at DESC";
    if ($sort === "highest") $order = "r.rating DESC, r.created_at DESC";
    if ($sort === "lowest") $order = "r.rating ASC, r.created_at DESC";
    $sql = "SELECT r.id, r.rating, r.review_text, r.created_at, c.full_name, c.email FROM reviews r LEFT JOIN customers c ON c.id=r.customer_id ORDER BY $order";
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}
