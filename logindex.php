<?php
$errors = $errors ?? [];
$old = $old ?? [];

$remembered = $_COOKIE["remember_identifier"] ?? "";
if (!is_string($remembered)) {
    $remembered = "";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        .error { color: red; }
    </style>
</head>
<body>

<h2>Login</h2>

<form action="logprocess.php" method="POST">

    <p class="error"><?php echo $errors["general"] ?? ""; ?></p>

    Email/Username:<br>
    <input type="text" name="identifier"
        value="<?php echo htmlspecialchars($old["identifier"] ?? $remembered); ?>">
    <span class="error"><?php echo $errors["identifier"] ?? ""; ?></span>
    <br><br>

    Password:<br>
    <input type="password" name="password">
    <span class="error"><?php echo $errors["password"] ?? ""; ?></span>
    <br><br>

    <input type="checkbox" name="remember" value="yes"
        <?php if (($old["remember"] ?? ($remembered !== "" ? "yes" : "")) === "yes") echo "checked"; ?>>
    Remember me (email/username)

    <a href="forgotpassword.php">Forget Password?</a>
    <br><br>

    <input type="submit" value="Login">

</form>

<p>Don't have an account? <a href="regindex.php">Sign Up</a></p>

</body>
</html>
