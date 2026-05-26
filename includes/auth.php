<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /admin/login.php");
        exit();
    }
}

function logout() {
    session_unset();
    session_destroy();
    header("Location: /admin/login.php");
    exit();
}
?>
