<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: logindex.php");
    exit();
}
header("Location: admindashboard.php");
exit();