<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Giftwise Admin Login</title><link rel="stylesheet" href="../assets/css/login.css"></head><body>
<div class="login-container"><h1>Giftwise Admin Login</h1>
<?php if (!empty($_SESSION["login_error"])): ?><p class="error"><?php echo htmlspecialchars($_SESSION["login_error"]); unset($_SESSION["login_error"]); ?></p><?php endif; ?>
<form action="../controller/logprocess.php" method="POST"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button type="submit">Login</button></form>
</div></body></html>
