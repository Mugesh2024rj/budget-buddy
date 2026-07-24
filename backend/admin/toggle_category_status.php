<?php
// Admin Service: Toggle category active/inactive status
require_once __DIR__ . '/../shared/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['action'])) {
    $id     = intval($_POST['id']);
    $action = $_POST['action'];

    if ($action === 'toggle' && isset($_POST['current_status'])) {
        $newStatus = intval($_POST['current_status']) ? 0 : 1;
        $stmt = mysqli_prepare($conn, "UPDATE category_list SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $newStatus, $id);
        mysqli_stmt_execute($stmt);
    } elseif ($action === 'delete') {
        $stmt = mysqli_prepare($conn, "DELETE FROM category_list WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
}
header('Location: ../../frontend/pages/category_list.php');
exit();
