<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.html");
}
?>

<h1>Welcome to Dashboard</h1>
<a href="logout.php">Logout</a>