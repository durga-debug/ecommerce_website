<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<h1>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
Welcome, <?php echo $_SESSION['fullname']; ?> 🎉</h1>

<p>You have successfully logged into your E-Commerce Website.</p>

<a href="logout.php">Logout</a>