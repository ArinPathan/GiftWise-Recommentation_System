<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../model/customerModel.php";
requireAdmin();
$action = $_GET["action"] ?? $_POST["action"] ?? "list";
try {
    if ($action === "list" || $action === "search") {
        $search = trim($_GET["search"] ?? "");
        jsonResponse(["success"=>true,"data"=>customerList($search)]);
    }
    if ($action === "add" || $action === "update") {
        $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
        $id = (int)($data["id"] ?? 0);
        $errors = [];
        $name = trim($data["full_name"] ?? "");
        $username = trim($data["username"] ?? "");
        $email = trim($data["email"] ?? "");
        $gender = trim($data["gender"] ?? "");
        if ($name === "" || !preg_match("/^[A-Za-z ]{2,100}$/", $name)) $errors[] = "Enter a valid full name.";
        if (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $username)) $errors[] = "Username must be 3-20 letters, numbers or underscores.";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email.";
        if (!in_array($gender, ["Male","Female","Other"], true)) $errors[] = "Select a valid gender.";
        if ($action === "update" && $id < 1) $errors[] = "Invalid record ID.";
        if ($errors) jsonResponse(["success"=>false,"message"=>implode(" ",$errors)],422);
        $ok = $action === "add" ? customerAdd($data) : customerUpdate($id,$data);
        jsonResponse(["success"=>$ok,"message"=>$ok ? "Record saved successfully." : "Could not save record."] , $ok ? 200 : 500);
    }
    if ($action === "delete") {
        $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
        $id = (int)($data["id"] ?? 0);
        if ($id < 1) jsonResponse(["success"=>false,"message"=>"Invalid record ID."],422);
        $ok = customerDelete($id);
        jsonResponse(["success"=>$ok,"message"=>$ok ? "Record deleted." : "Could not delete record."]);
    }
    jsonResponse(["success"=>false,"message"=>"Unknown action."],400);
} catch (Throwable $e) {
    jsonResponse(["success"=>false,"message"=>"Server error. Check the PHP error log."],500);
}
