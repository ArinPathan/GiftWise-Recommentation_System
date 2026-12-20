<?php
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../model/adminModel.php";
requireAdmin();
if ($_SERVER["REQUEST_METHOD"] !== "POST") jsonResponse(["success"=>false,"message"=>"POST required"],405);
$name = trim($_POST["full_name"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$current = $_POST["current_password"] ?? "";
$new = $_POST["new_password"] ?? "";
$confirm = $_POST["confirm_password"] ?? "";
$admin = findAdminByEmail($email);
if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResponse(["success"=>false,"message"=>"Enter a valid name and email."],422);
// Verify the current password against the signed-in account before changing credentials.
$admin = getAdminById((int)$_SESSION["admin_id"]);
$full = findAdminByEmail($admin["email"] ?? "");
if (!$full || !password_verify($current, $full["password_hash"])) jsonResponse(["success"=>false,"message"=>"Current password is incorrect."],403);
if ($new !== "" && strlen($new) < 8) jsonResponse(["success"=>false,"message"=>"New password must contain at least 8 characters."],422);
if ($new !== $confirm) jsonResponse(["success"=>false,"message"=>"New passwords do not match."],422);
$hash = $new === "" ? $full["password_hash"] : password_hash($new, PASSWORD_DEFAULT);
if (!updateAdminProfile((int)$_SESSION["admin_id"], $name, $email, $hash)) jsonResponse(["success"=>false,"message"=>"Could not update profile. The email may already be in use."],409);
$_SESSION["admin_name"] = $name;
jsonResponse(["success"=>true,"message"=>"Admin profile updated successfully."]);
