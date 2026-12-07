<?php
session_start();
function test_input($data) {
    if (!is_string($data)) {
        return "";
    }

    return stripslashes(trim($data));
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: regindex.php");
    exit();
}

$errors = [];
$fullname = test_input($_POST["fullname"] ?? "");
$username = test_input($_POST["username"] ?? "");
$email = test_input($_POST["email"] ?? "");
$gender = test_input($_POST["gender"] ?? "");
$terms = test_input($_POST["terms"] ?? "");


$password = $_POST["password"] ?? "";
$confirm = $_POST["confirm_password"] ?? "";

if (!is_string($password)) {
    $password = "";
}
if (!is_string($confirm)) {
    $confirm = "";
}

if ($fullname === "") {
    $errors["fullname"] = "Full name is required.";
} elseif (!preg_match("/^[a-zA-Z' .-]+$/", $fullname)) {
    $errors["fullname"] = "Only letters, spaces, apostrophes, dots and hyphens allowed.";
}

if ($username === "") {
    $errors["username"] = "Username is required.";
} elseif (!preg_match("/^[a-zA-Z0-9_]{4,15}$/", $username)) {
    $errors["username"] = "Use 4 to 15 letters, numbers or underscores.";
}

if ($email === "") {
    $errors["email"] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Invalid email format.";
}

if ($password === "") {
    $errors["password"] = "Password is required.";
} elseif (strlen($password) < 6) {
    $errors["password"] = "Password must be at least 6 characters.";
} elseif (strlen($password) > 72 || strpos($password, "\0") !== false) {
    $errors["password"] = "Password is too long or contains an invalid character.";
}
if ($confirm === "") {
    $errors["confirm_password"] = "Please confirm your password.";
} elseif ($password !== $confirm) {
    $errors["confirm_password"] = "Passwords do not match.";
}

if ($gender === "") {
    $errors["gender"] = "Please select your gender.";
} elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors["gender"] = "Invalid gender.";
}

if ($terms !== "yes") {
    $errors["terms"] = "You must agree to the Terms & Conditions.";
}
if (count($errors) == 0) {
    $file = dirname($_SERVER["DOCUMENT_ROOT"]) .
            "/accounts_" . hash("sha256", __DIR__) . ".json";

    $handle = @fopen($file, "c+");

    if ($handle === false) {
        $errors["general"] = "Account storage is unavailable.";
    } else {
        if (!flock($handle, LOCK_EX)) {
            $errors["general"] = "Please try again.";
        } else {
            $text = stream_get_contents($handle);
            $accounts = ($text === "") ? [] : json_decode($text, true);

            if (!is_array($accounts)) {
                $errors["general"] = "Account storage is unavailable.";
            } else {
                foreach ($accounts as $account) {
                    if (strcasecmp($account["username"], $username) === 0) {
                        $errors["username"] = "This username is already registered.";
                    }

                    if (strcasecmp($account["email"], $email) === 0) {
                        $errors["email"] = "This email is already registered.";
                    }
                }

                if (count($errors) == 0) {
                    $accounts[] = [
                        "fullname" => $fullname,
                        "username" => $username,
                        "email" => $email,
                        "gender" => $gender,
                        "password" => password_hash($password, PASSWORD_DEFAULT)
                    ];

                    $json = json_encode($accounts, JSON_PRETTY_PRINT);

                    if ($json === false || !rewind($handle) ||
                        !ftruncate($handle, 0) ||
                        fwrite($handle, $json) !== strlen($json) ||
                        !fflush($handle)) {
                        $errors["general"] = "Registration could not be saved.";
                    }
                }
            }

            flock($handle, LOCK_UN);
        }

        fclose($handle);
    }

    if (count($errors) == 0) {
        $_SESSION["registration"] = [
            "fullname" => $fullname,
            "username" => $username,
            "email" => $email,
            "gender" => $gender
        ];

        header("Location: regsuccess.php");
        exit();
    }
}
$old = [
    "fullname" => $fullname,
    "username" => $username,
    "email" => $email,
    "gender" => $gender,
    "terms" => $terms
];

include "regindex.php";

