<?php
session_start();

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: loginForm.php");
        exit();
    }
}

function redirectIfLoggedIn($target = "index.php") {
    if (isset($_SESSION['user_id'])) {
        header("Location: $target");
        exit();
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: loginForm.php");
    exit();
}
?>