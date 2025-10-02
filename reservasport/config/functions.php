<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../public/login.php");
        exit;
    }
}

function logout() {
    session_unset();
    session_destroy();
    header("Location: ../public/login.php");
    exit;
}

// Si se recibe el parámetro logout por GET
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    logout();
}
