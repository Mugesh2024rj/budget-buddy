<?php
session_start();
require('../../database/config.php');

if (!isset($_POST['income']) || !isset($_POST['mode'])) {
    die("Error: Required fields not submitted.");
}

$income   = floatval($_POST['income']);
$mode     = $_POST['mode'];
$username = $_SESSION['username'] ?? 'admin';

function ensureCategory($conn, $name, $desc = 'Auto-added') {
    $chk = mysqli_prepare($conn, "SELECT id FROM category_list WHERE LOWER(category) = LOWER(?)");
    mysqli_stmt_bind_param($chk, "s", $name);
    mysqli_stmt_execute($chk);
    mysqli_stmt_store_result($chk);
    if (mysqli_stmt_num_rows($chk) == 0) {
        mysqli_stmt_close($chk);
        $date = date("Y-m-d H:i:s");
        $status = 1;
        $ins = mysqli_prepare($conn, "INSERT INTO category_list (category, description, status, datecreated) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($ins, "ssis", $name, $desc, $status, $date);
        mysqli_stmt_execute($ins);
        mysqli_stmt_close($ins);
    } else {
        mysqli_stmt_close($chk);
    }
}

function insertBudget($conn, $category, $amount, $username) {
    $date = date("Y-m-d");
    $stmt = mysqli_prepare($conn, "INSERT INTO budget_management (category, amount, username, datecreated) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sdss", $category, $amount, $username, $date);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function insertTemplate($conn, $username, $template_name, $category, $percent) {
    $stmt = mysqli_prepare($conn, "INSERT INTO income_split_templates (admin_username, template_name, category_name, percentage) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssd", $username, $template_name, $category, $percent);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// === AUTOMATE MODE ===
if ($mode === 'auto' && !empty($_POST['template_name'])) {
    $template = $_POST['template_name'];

    $stmt = mysqli_prepare($conn, "SELECT category_name, percentage FROM income_split_templates WHERE admin_username=? AND template_name=?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $template);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if (!$res || mysqli_num_rows($res) === 0) {
        die("No template found for the given name.");
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $amount = ($row['percentage'] / 100) * $income;
        insertBudget($conn, $row['category_name'], $amount, $username);
    }

    header("Location: dashboard.php?split=auto");
    exit;
}

// === CUSTOM MODE ===
if ($mode === 'custom') {
    if (!isset($_POST['categories'], $_POST['percentages'])) {
        die("Error: Custom split data missing.");
    }

    $categories  = $_POST['categories'];
    $percentages = $_POST['percentages'];

    if (count($categories) !== count($percentages)) {
        die("Mismatch in category and percentage inputs.");
    }

    $template_name = "Split_" . date("Ymd_His");
    $totalPercent  = 0;

    for ($i = 0; $i < count($categories); $i++) {
        $category = ucfirst(strtolower(trim($categories[$i])));
        $percent  = floatval($percentages[$i]);
        $amount   = ($percent / 100) * $income;
        $totalPercent += $percent;

        ensureCategory($conn, $category, 'Auto-added via custom split');
        insertBudget($conn, $category, $amount, $username);
        insertTemplate($conn, $username, $template_name, $category, $percent);
    }

    // Auto-save leftover % to Savings
    $leftPercent = round(100 - $totalPercent, 2);
    if ($leftPercent > 0) {
        $savingAmount = ($leftPercent / 100) * $income;
        ensureCategory($conn, 'Savings', 'Auto-added savings');
        insertBudget($conn, 'Savings', $savingAmount, $username);
        insertTemplate($conn, $username, $template_name, 'Savings', $leftPercent);
    }

    header("Location: dashboard.php?split=custom");
    exit;
}

die("Invalid mode selected.");
?>
