<?php
session_start();
function test_input($data) {
    if (!is_string($data)) {
        return "";
    }
    return stripslashes(trim($data));
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location:../view/ logindex.php");
    exit();
}

$errors = [];

$identifier = test_input($_POST["identifier"] ?? "");
$remember = test_input($_POST["remember"] ?? "");

$password = $_POST["password"] ?? "";
if (!is_string($password)) {
    $password = "";
}
if ($identifier === "") {
    $errors["identifier"] = "Email or username is required.";
} elseif (!filter_var($identifier, FILTER_VALIDATE_EMAIL) &&
          !preg_match("/^[a-zA-Z0-9_]{4,15}$/", $identifier)) {
    $errors["identifier"] = "Enter a valid email or username.";
}

if ($password === "") {
    $errors["password"] = "Password is required.";
} elseif (strlen($password) > 72 || strpos($password, "\0") !== false) {
    $errors["password"] = "Invalid password.";
}

$user = null;

if (count($errors) == 0) {
    $file = dirname($_SERVER["DOCUMENT_ROOT"]) .
            "/accounts_" . hash("sha256", __DIR__) . ".json";

    $accounts = [];
    if (file_exists($file)) {
        $handle = @fopen($file, "r");
        if ($handle !== false) {
            if (flock($handle, LOCK_SH)) {
                $accounts = json_decode(stream_get_contents($handle), true);
                flock($handle, LOCK_UN);
            }
            fclose($handle);
        }
    }

    if (is_array($accounts)) {
        foreach ($accounts as $account) {

            if ((strcasecmp($account["email"], $identifier) === 0 ||
                 strcasecmp($account["username"], $identifier) === 0) &&
                 password_verify($password, $account["password"])) {

                $user = $account;
                break;
            }
        }
    }

    if ($user === null) {
        $errors["general"] = "Invalid email/username or password.";
    }
}
if (count($errors) == 0) {
    session_regenerate_id(true);

    $_SESSION["user"] = [
        "fullname" => $user["fullname"],
        "username" => $user["username"],
        "email" => $user["email"]
    ];

    // Remember only the identifier, never the password.
    $secure = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

    setcookie("remember_identifier",
        $remember === "yes" ? $identifier : "",
        [
            "expires" => $remember === "yes" ? time() + 30 * 24 * 60 * 60 : time() - 3600,
            "secure" => $secure,
            "httponly" => true,
            "samesite" => "Lax"
        ]
    );

    header("Location: logsuccess.php");
    exit();
}

$old = [
    "identifier" => $identifier,
    "remember" => $remember
];

include "logindex.php";
session_regenerate_id(true);
$_SESSION["admin_id"] = (int)$admin["id"];
$_SESSION["admin_name"] = $admin["full_name"];
header("Location: ../view/logsuccess.php");
exit();
