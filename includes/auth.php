<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: ../pages/login.php");
    exit;
}

// Cek role (opsional)
if (isset($_GET['role']) && !empty($_GET['role'])) {
    $allowed_roles = explode(',', $_GET['role']);
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: ../pages/dashboard.php?error=akses_ditolak");
        exit;
    }
}
?>