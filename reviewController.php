<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../model/reviewModel.php";
requireAdmin();
$sort = $_GET["sort"] ?? "recent";
if (!in_array($sort, ["recent","highest","lowest"], true)) $sort = "recent";
jsonResponse(["success"=>true,"data"=>reviewList($sort)]);
