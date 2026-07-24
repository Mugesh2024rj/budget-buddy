<?php
// Budget Service: Update budget entry
require_once __DIR__ . '/../shared/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = intval($_POST['id']);
    $category    = $_POST['category'];
    $description = $_POST['description'];
    $amount      = floatval(str_replace(',', '', $_POST['amount']));

    $stmt = mysqli_prepare($conn, "UPDATE budget_management SET category = ?, description = ?, amount = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssdi", $category, $description, $amount, $id);
    mysqli_stmt_execute($stmt);

    echo "<script>alert('✅ Budget Updated'); window.location.href='../../frontend/pages/budget_management.php';</script>";
}
