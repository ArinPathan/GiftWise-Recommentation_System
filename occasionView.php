<?php require_once __DIR__ . "/../config/auth.php"; requireAdmin(); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Giftwise Occasions</title></head><body>
<a href="adminDashboardView.php">Dashboard</a><h1>Occasions</h1>
<input id="search" placeholder="Search"><button id="searchBtn">Search</button>
<div id="message"></div><div id="records"></div>
<h2 id="formHeading">Add Occasions</h2><form id="recordForm"><input type="hidden" name="id" id="recordId">
<input name="name" placeholder="Name" required>
<button type="submit">Save</button><button type="reset" id="cancelEdit">Clear</button></form>
<script src="../assets/js/occasion.js"></script></body></html>
