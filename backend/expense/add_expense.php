<?php
// Expense Service: Add new expense with budget validation
require_once __DIR__ . '/../shared/bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username    = $_SESSION['username'];
    $category    = $_POST['category'];
    $amount      = floatval(str_replace(',', '', $_POST['amount']));
    $description = $_POST['description'];
    $datecreated = date('Y-m-d H:i:s');
    $admin       = 'admin';

    // Check remaining budget
    $bq = mysqli_prepare($conn, "SELECT SUM(amount) FROM budget_management WHERE category = ? AND username = ?");
    mysqli_stmt_bind_param($bq, "ss", $category, $admin);
    mysqli_stmt_execute($bq);
    mysqli_stmt_bind_result($bq, $total_budget);
    mysqli_stmt_fetch($bq);
    mysqli_stmt_close($bq);

    $eq = mysqli_prepare($conn, "SELECT SUM(amount) FROM expense_management WHERE category = ? AND username = ?");
    mysqli_stmt_bind_param($eq, "ss", $category, $username);
    mysqli_stmt_execute($eq);
    mysqli_stmt_bind_result($eq, $total_expense);
    mysqli_stmt_fetch($eq);
    mysqli_stmt_close($eq);

    $remaining = ($total_budget ?? 0) - ($total_expense ?? 0);

    if ($amount <= 0 || empty($category)) {
        echo "<script>alert('❌ Fill all fields correctly.'); history.back();</script>";
        exit();
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO expense_management (category, description, amount, datecreated, username) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssdss", $category, $description, $amount, $datecreated, $username);

    if (mysqli_stmt_execute($stmt)) {
        if ($amount > $remaining) {
            $warn = urlencode("⚠️ Expense ₹$amount exceeds remaining budget ₹$remaining for '$category'");
            header("Location: ../../frontend/pages/expense_management.php?warning=$warn");
        } else {
            header("Location: ../../frontend/pages/expense_management.php?success=1");
        }
        exit();
    }
    echo "<script>alert('❌ Failed to add expense.'); history.back();</script>";
}
