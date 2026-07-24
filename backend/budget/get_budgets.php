<?php
// Budget Service: Get all budgets (admin) or by username
require_once __DIR__ . '/../shared/bootstrap.php';
requireLogin();

if (isAdmin()) {
    $query = mysqli_prepare($conn, "SELECT * FROM budget_management");
} else {
    $query = mysqli_prepare($conn, "SELECT * FROM budget_management WHERE username = ?");
    mysqli_stmt_bind_param($query, "s", $_SESSION['username']);
}

mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$budgets = [];
while ($row = mysqli_fetch_assoc($result)) {
    $budgets[] = $row;
}
return $budgets; // consumed by view via include
