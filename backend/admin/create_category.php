<?php
// Admin Service: Create new category
require_once __DIR__ . '/../shared/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category    = $_POST['category'];
    $description = $_POST['description'];
    $status      = intval($_POST['status']);
    $datecreated = date('Y-m-d');

    $stmt = mysqli_prepare($conn, "INSERT INTO category_list (category, description, status, datecreated) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssis", $category, $description, $status, $datecreated);

    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
        echo "<script>alert('✅ Category Created'); window.location.href='../../frontend/pages/category_list.php';</script>";
    } else {
        echo "<script>alert('❌ Failed to create category.'); history.back();</script>";
    }
}
