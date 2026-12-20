<?php
require_once __DIR__ . "/../config/database.php";
// Table and column names are selected only from this fixed whitelist.
function entityConfig(string $type): array {
    $map = [
        "customers" => ["customers", ["full_name", "username", "email", "gender"]],
        "categories" => ["categories", ["name", "description"]],
        "occasions" => ["occasions", ["name", "image"]],
        "curators" => ["curators", ["full_name", "username", "email", "gender"]]
    ];
    if (!isset($map[$type])) { throw new InvalidArgumentException("Invalid entity type"); }
    return $map[$type];
}
function entityList(string $type, string $search = ""): array {
    global $conn;
    [$table, $fields] = entityConfig($type);
    $searchField = in_array($type, ["customers", "curators"], true) ? "full_name" : "name";
    $sql = "SELECT * FROM `$table` WHERE `$searchField` LIKE ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $term = "%" . $search . "%";
    $stmt->bind_param("s", $term);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}
function entitySave(string $type, array $data, ?int $id = null): bool {
    global $conn;
    [$table, $fields] = entityConfig($type);
    foreach ($fields as $field) { $data[$field] = trim((string)($data[$field] ?? "")); }
    if ($id === null) {
        $columns = implode(",", array_map(fn($f) => "`$f`", $fields));
        $marks = implode(",", array_fill(0, count($fields), "?"));
        $sql = "INSERT INTO `$table` ($columns) VALUES ($marks)";
    } else {
        $sets = implode(",", array_map(fn($f) => "`$f`=?", $fields));
        $sql = "UPDATE `$table` SET $sets WHERE id=?";
    }
    $stmt = $conn->prepare($sql);
    $values = array_map(fn($f) => $data[$f], $fields);
    $types = str_repeat("s", count($fields));
    if ($id !== null) { $types .= "i"; $values[] = $id; }
    $bind = [$types];
    foreach ($values as $key => &$value) { $bind[] = &$value; }
    call_user_func_array([$stmt, "bind_param"], $bind);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
function entityDelete(string $type, int $id): bool {
    global $conn;
    [$table] = entityConfig($type);
    $stmt = $conn->prepare("DELETE FROM `$table` WHERE id=?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}
