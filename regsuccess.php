<?php
session_start();

if (!isset($_SESSION["registration"])) {
    header("Location: regindex.php");
    exit();
}

$registration = $_SESSION["registration"];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
</head>
<body>

<h2>Registration Form Submitted Successfully!</h2>

<p>Welcome, <?php echo htmlspecialchars($registration["fullname"]); ?>!</p>

<p><strong>Full Name:</strong>
    <?php echo htmlspecialchars($registration["fullname"]); ?></p>

<p><strong>Username:</strong>
    <?php echo htmlspecialchars($registration["username"]); ?></p>

<p><strong>Email:</strong>
    <?php echo htmlspecialchars($registration["email"]); ?></p>

<p><strong>Gender:</strong>
    <?php echo htmlspecialchars($registration["gender"]); ?></p>

<a href="regindex.php">Back to Registration</a>
<a href="logindex.php">Login</a>

</body>
</html>
