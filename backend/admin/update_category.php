<?php
// Admin Service: Update category
require_once __DIR__ . '/../shared/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = intval($_POST['id']);
    $category    = $_POST['category'];
    $description = $_POST['description'];
    $status      = intval($_POST['status']);

    $stmt = mysqli_prepare($conn, "UPDATE category_list SET category = ?, description = ?, status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssii", $category, $description, $status, $id);
    mysqli_stmt_execute($stmt);

    echo "<script>alert('✅ Category Updated'); window.location.href='../../frontend/pages/category_list.php';</script>";
}
