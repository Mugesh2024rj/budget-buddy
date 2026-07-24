<?php
// Expense Service: Get expenses
require_once __DIR__ . '/../shared/bootstrap.php';
requireLogin();

if (isAdmin()) {
    $query = mysqli_prepare($conn, "SELECT * FROM expense_management");
} else {
    $query = mysqli_prepare($conn, "SELECT * FROM expense_management WHERE username = ?");
    mysqli_stmt_bind_param($query, "s", $_SESSION['username']);
}

mysqli_stmt_execute($query);
$result   = mysqli_stmt_get_result($query);
$expenses = [];
while ($row = mysqli_fetch_assoc($result)) {
    $expenses[] = $row;
}
return $expenses;
