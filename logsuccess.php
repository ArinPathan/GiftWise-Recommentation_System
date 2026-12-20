<?php require_once __DIR__ . "/../config/auth.php"; requireAdmin(); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Login Successful | Giftwise</title></head><body><h2>Admin login successful</h2><p>Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>.</p><a href="adminDashboardView.php">Open Admin Dashboard</a></body></html>
