<?php
session_start();
include ("side-bar.php");

// check login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminlogin.php");
    exit();
}
?>

 

<div class="content">
    <h1>Welcome to Dashboard</h1>
    <p>Here you can manage Products and Services.</p>
</div>
