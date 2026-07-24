<?php
// Budget Service: Add new budget (admin only)
require_once __DIR__ . '/../shared/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category    = $_POST['category'];
    $amount      = floatval(str_replace(',', '', $_POST['amount']));
    $description = $_POST['description'];
    $datecreated = date('Y-m-d');
    $username    = $_SESSION['username'];

    $stmt = mysqli_prepare($conn, "INSERT INTO budget_management (category, description, amount, datecreated, username) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssdss", $category, $description, $amount, $datecreated, $username);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('✅ Budget Added Successfully'); window.location.href='../../frontend/pages/budget_management.php';</script>";
    } else {
        echo "<script>alert('❌ Failed to add budget.'); history.back();</script>";
    }
}
