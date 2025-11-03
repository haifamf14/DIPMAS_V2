<?php
session_start();
$USER = "admin";
$PASS = "12345678";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $USER && $password === $PASS) {
        $_SESSION['admin'] = true;
        header("Location: dashboard.html?role=admin");
    } else {
        echo "❌ Invalid login.";
    }
}
?>
