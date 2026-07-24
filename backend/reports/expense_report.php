<?php
// Reports Service: Expense report filtered by date range
require_once __DIR__ . '/../shared/bootstrap.php';
requireLogin();

$rows = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filter'])) {
    $datestart = $_POST['datestart'] ?? '';
    $dateend   = $_POST['dateend']   ?? '';

    if (empty($datestart) || empty($dateend)) {
        echo "<script>alert('Choose a Start Date and End Date');</script>";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM expense_management WHERE datecreated BETWEEN ? AND ?");
        mysqli_stmt_bind_param($stmt, "ss", $datestart, $dateend);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
}
return ['rows' => $rows, 'datestart' => $datestart ?? '', 'dateend' => $dateend ?? ''];
