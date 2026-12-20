<?php
require_once __DIR__ . "/entityModel.php";
function curatorList(string $search = ""): array { return entityList("curators", $search); }
function curatorAdd(array $data): bool { return entitySave("curators", $data); }
function curatorUpdate(int $id, array $data): bool { return entitySave("curators", $data, $id); }
function curatorDelete(int $id): bool { return entityDelete("curators", $id); }
