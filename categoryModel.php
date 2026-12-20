<?php
require_once __DIR__ . "/entityModel.php";
function categoryList(string $search = ""): array { return entityList("categories", $search); }
function categoryAdd(array $data): bool { return entitySave("categories", $data); }
function categoryUpdate(int $id, array $data): bool { return entitySave("categories", $data, $id); }
function categoryDelete(int $id): bool { return entityDelete("categories", $id); }
