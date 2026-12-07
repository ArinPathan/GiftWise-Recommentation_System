<?php
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Your Account</title>
    <style>
        .error { color: red; }
    </style>
</head>
<body>

<h2>Create Your Account!</h2>
<p>Let's get you started!</p>

<form action="regprocess.php" method="POST">
    <p class="error"><?php echo $errors["general"] ?? ""; ?></p>

    Full Name:<br>
    <input type="text" name="fullname" placeholder="Arin Pathan"
           value="<?php echo htmlspecialchars($old["fullname"] ?? ""); ?>">
    <span class="error"><?php echo $errors["fullname"] ?? ""; ?></span>
    <br><br>

    Username:<br>
    <input type="text" name="username" placeholder="Create your own username"
           value="<?php echo htmlspecialchars($old["username"] ?? ""); ?>">
    <span class="error"><?php echo $errors["username"] ?? ""; ?></span>
    <br><br>

    Email:<br>
    <input type="text" name="email" placeholder="arin100@gmail.com"
           value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>">
    <span class="error"><?php echo $errors["email"] ?? ""; ?></span>
    <br><br>

    Password:<br>
    <input type="password" name="password" placeholder="At least 6 characters">
    <span class="error"><?php echo $errors["password"] ?? ""; ?></span>
    <br><br>

    Confirm Password:<br>
    <input type="password" name="confirm_password" placeholder="Re-enter your password">
    <span class="error"><?php echo $errors["confirm_password"] ?? ""; ?></span>
    <br><br>

    Gender:<br>
    <input type="radio" name="gender" value="Male"
        <?php if (($old["gender"] ?? "") === "Male") echo "checked"; ?>> Male
    <input type="radio" name="gender" value="Female"
        <?php if (($old["gender"] ?? "") === "Female") echo "checked"; ?>> Female
    <input type="radio" name="gender" value="Other"
        <?php if (($old["gender"] ?? "") === "Other") echo "checked"; ?>> Other
    <span class="error"><?php echo $errors["gender"] ?? ""; ?></span>
    <br><br>

    <input type="checkbox" name="terms" value="yes"
        <?php if (($old["terms"] ?? "") === "yes") echo "checked"; ?>>
    I agree to the Terms &amp; Conditions
    <span class="error"><?php echo $errors["terms"] ?? ""; ?></span>
    <br><br>

    <input type="submit" value="Register">

</form>

<p>Already have an account? <a href="logindex.php">Login</a></p>

</body>
</html>
