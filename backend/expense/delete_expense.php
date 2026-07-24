<?php
// Expense Service: Delete expense entry
require_once __DIR__ . '/../shared/bootstrap.php';
requireLogin();

if (isset($_POST['id'])) {
    $id   = intval($_POST['id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM expense_management WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
exit();
