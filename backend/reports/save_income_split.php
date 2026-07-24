<?php
// Reports Service: Save income split (custom or auto mode)
require_once __DIR__ . '/../shared/bootstrap.php';
requireAdmin();

if (!isset($_POST['income'], $_POST['mode'])) {
    die("Error: Required fields missing.");
}

$income   = floatval($_POST['income']);
$mode     = $_POST['mode'];
$username = $_SESSION['username'];

// === AUTO MODE ===
if ($mode === 'auto' && !empty($_POST['template_name'])) {
    $template = mysqli_real_escape_string($conn, $_POST['template_name']);
    $res = mysqli_query($conn, "SELECT category_name, percentage FROM income_split_templates WHERE admin_username = '$username' AND template_name = '$template'");

    if (!$res || mysqli_num_rows($res) === 0) die("No template found.");

    // Clear existing budget before re-applying
    $del = mysqli_prepare($conn, "DELETE FROM budget_management WHERE username = ?");
    mysqli_stmt_bind_param($del, "s", $username);
    mysqli_stmt_execute($del);
    mysqli_stmt_close($del);

    while ($row = mysqli_fetch_assoc($res)) {
        $cat    = mysqli_real_escape_string($conn, ucfirst(strtolower(trim($row['category_name']))));
        $amount = (floatval($row['percentage']) / 100) * $income;
        mysqli_query($conn, "INSERT INTO budget_management (category, amount, username, datecreated) VALUES ('$cat', $amount, '$username', NOW())");
    }
    echo "<script>alert('✅ Auto-split applied!'); window.location='../../frontend/pages/dashboard.php';</script>";
    exit();
}

// === CUSTOM MODE ===
if ($mode === 'custom' && isset($_POST['categories'], $_POST['percentages'])) {
    $categories    = $_POST['categories'];
    $percentages   = $_POST['percentages'];
    $template_name = "Split_" . date("Ymd_His");
    $totalPercent  = 0;

    // Clear existing budget before saving new split
    $del = mysqli_prepare($conn, "DELETE FROM budget_management WHERE username = ?");
    mysqli_stmt_bind_param($del, "s", $username);
    mysqli_stmt_execute($del);
    mysqli_stmt_close($del);

    for ($i = 0; $i < count($categories); $i++) {
        $cat     = ucfirst(strtolower(trim(mysqli_real_escape_string($conn, $categories[$i]))));
        $percent = floatval($percentages[$i]);
        $amount  = ($percent / 100) * $income;
        $totalPercent += $percent;

        // Auto-create category if missing (case-insensitive check)
        $chk = mysqli_prepare($conn, "SELECT id FROM category_list WHERE LOWER(category) = LOWER(?)");
        mysqli_stmt_bind_param($chk, "s", $cat);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) === 0) {
            $desc = "Auto-added via custom split"; $status = 1; $date = date("Y-m-d H:i:s");
            $ins = mysqli_prepare($conn, "INSERT INTO category_list (category, description, status, datecreated) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, "ssis", $cat, $desc, $status, $date);
            mysqli_stmt_execute($ins);
        }
        mysqli_stmt_close($chk);

        mysqli_query($conn, "INSERT INTO budget_management (category, amount, username, datecreated) VALUES ('$cat', $amount, '$username', NOW())");
        mysqli_query($conn, "INSERT INTO income_split_templates (admin_username, template_name, category_name, percentage) VALUES ('$username', '$template_name', '$cat', $percent)");
    }

    // Remaining % → Savings
    $leftPercent = round(100 - $totalPercent, 2);
    if ($leftPercent > 0) {
        $savCat = "Savings"; $savAmt = ($leftPercent / 100) * $income;
        $chk = mysqli_prepare($conn, "SELECT id FROM category_list WHERE LOWER(category) = 'savings'");
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) === 0) {
            $desc = "Auto-added savings"; $status = 1; $date = date("Y-m-d H:i:s");
            $ins = mysqli_prepare($conn, "INSERT INTO category_list (category, description, status, datecreated) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, "ssis", $savCat, $desc, $status, $date);
            mysqli_stmt_execute($ins);
        }
        mysqli_stmt_close($chk);
        mysqli_query($conn, "INSERT INTO budget_management (category, amount, username, datecreated) VALUES ('$savCat', $savAmt, '$username', NOW())");
        mysqli_query($conn, "INSERT INTO income_split_templates (admin_username, template_name, category_name, percentage) VALUES ('$username', '$template_name', '$savCat', $leftPercent)");
    }

    echo "<script>alert('✅ Custom split saved. Remaining % auto-saved to Savings.'); window.location='../../frontend/pages/dashboard.php';</script>";
    exit();
}

die("❌ Invalid mode.");
