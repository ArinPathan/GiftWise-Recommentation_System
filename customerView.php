<?php require_once __DIR__ . "/../config/auth.php"; requireAdmin(); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Giftwise Customers</title></head><body>
<a href="adminDashboardView.php">Dashboard</a><h1>Customers</h1>
<input id="search" placeholder="Search"><button id="searchBtn">Search</button>
<div id="message"></div><div id="records"></div>
<h2 id="formHeading">Add Customers</h2><form id="recordForm"><input type="hidden" name="id" id="recordId">
<input name="full_name" placeholder="Full name" required><input name="username" placeholder="Username" required><input name="email" type="email" placeholder="Email" required><select name="gender" required><option value="">Select gender</option><option>Male</option><option>Female</option><option>Other</option></select>
<button type="submit">Save</button><button type="reset" id="cancelEdit">Clear</button></form>
<script src="../assets/js/customer.js"></script></body></html>
