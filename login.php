<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if($username == "admin" && $password == "12345"){
    $_SESSION['user'] = $username;
    header("Location: dashboard.php");
} else {
    echo "Login Failed!";
}
?>