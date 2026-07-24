<?php
// Shared bootstrap: DB connection + session guard
// Usage: require_once __DIR__ . '/../shared/bootstrap.php';

require_once __DIR__ . '/../../database/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void {
    if (!isset($_SESSION['username'])) {
        header('Location: ../../frontend/pages/login.php');
        exit();
    }
}

function requireAdmin(): void {
    requireLogin();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        echo "<script>alert('Access Denied! Admins only.'); window.location.href='../../frontend/pages/dashboard.php';</script>";
        exit();
    }
}

function isAdmin(): bool {
    return ($_SESSION['role'] ?? '') === 'admin';
}
