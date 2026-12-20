<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../model/occasionModel.php";
requireAdmin();
$action = $_GET["action"] ?? $_POST["action"] ?? "list";
try {
    if ($action === "list" || $action === "search") {
        $search = trim($_GET["search"] ?? "");
        jsonResponse(["success"=>true,"data"=>occasionList($search)]);
    }
    if ($action === "add" || $action === "update") {
        $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
        $id = (int)($data["id"] ?? 0);
        $errors = [];
        $name = trim($data["name"] ?? "");
        if ($name === "" || mb_strlen($name) > 100) $errors[] = "Name is required and must be at most 100 characters.";
        if ($action === "update" && $id < 1) $errors[] = "Invalid record ID.";
        if ($errors) jsonResponse(["success"=>false,"message"=>implode(" ",$errors)],422);
        $ok = $action === "add" ? occasionAdd($data) : occasionUpdate($id,$data);
        jsonResponse(["success"=>$ok,"message"=>$ok ? "Record saved successfully." : "Could not save record."] , $ok ? 200 : 500);
    }
    if ($action === "delete") {
        $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
        $id = (int)($data["id"] ?? 0);
        if ($id < 1) jsonResponse(["success"=>false,"message"=>"Invalid record ID."],422);
        $ok = occasionDelete($id);
        jsonResponse(["success"=>$ok,"message"=>$ok ? "Record deleted." : "Could not delete record."]);
    }
    jsonResponse(["success"=>false,"message"=>"Unknown action."],400);
} catch (Throwable $e) {
    jsonResponse(["success"=>false,"message"=>"Server error. Check the PHP error log."],500);
}
