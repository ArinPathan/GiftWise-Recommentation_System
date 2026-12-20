<?php
require_once __DIR__ . "/entityModel.php";
function customerList(string $search = ""): array { return entityList("customers", $search); }
function customerAdd(array $data): bool { return entitySave("customers", $data); }
function customerUpdate(int $id, array $data): bool { return entitySave("customers", $data, $id); }
function customerDelete(int $id): bool { return entityDelete("customers", $id); }
