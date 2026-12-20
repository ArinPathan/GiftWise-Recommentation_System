<?php
require_once __DIR__ . "/entityModel.php";
function occasionList(string $search = ""): array { return entityList("occasions", $search); }
function occasionAdd(array $data): bool { return entitySave("occasions", $data); }
function occasionUpdate(int $id, array $data): bool { return entitySave("occasions", $data, $id); }
function occasionDelete(int $id): bool { return entityDelete("occasions", $id); }
