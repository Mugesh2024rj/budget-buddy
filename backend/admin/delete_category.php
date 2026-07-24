<?php
// Admin Service: Delete category
require_once __DIR__ . '/../shared/bootstrap.php';
requireAdmin();

if (isset($_POST['id'])) {
    $id   = intval($_POST['id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM category_list WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
exit();
