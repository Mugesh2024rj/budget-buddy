<?php
session_start();
require('config.php');

if (!isset($_POST['income']) || !isset($_POST['mode'])) {
    die("Error: Required fields not submitted.");
}

$income = floatval($_POST['income']);
$mode = $_POST['mode'];
$username = $_SESSION['username'] ?? 'admin';

// === AUTOMATE MODE ===
if ($mode === 'auto' && !empty($_POST['template_name'])) {
    $template = mysqli_real_escape_string($conn, $_POST['template_name']);

    $query = "SELECT category_name, percentage FROM income_split_templates 
              WHERE admin_username = '$username' AND template_name = '$template'";
    $res = mysqli_query($conn, $query);

    if (!$res || mysqli_num_rows($res) === 0) {
        die("No template found for the given name.");
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $category = mysqli_real_escape_string($conn, $row['category_name']);
        $percent = floatval($row['percentage']);
        $amount = ($percent / 100) * $income;

        mysqli_query($conn, "INSERT INTO budget_management (category, amount, username, datecreated) 
                             VALUES ('$category', $amount, '$username', NOW())");
    }

    echo "<script>alert('✅ Income auto-split applied successfully!'); window.location='dashboard.php';</script>";
    exit;
}

// === CUSTOM MODE ===
if ($mode === 'custom') {
    if (!isset($_POST['categories'], $_POST['percentages'])) {
        die("Error: Custom split data missing.");
    }

    $categories = $_POST['categories'];
    $percentages = $_POST['percentages'];

    if (count($categories) !== count($percentages)) {
        die("Mismatch in category and percentage inputs.");
    }

    $template_name = "Split_" . date("Ymd_His");
    $totalPercent = 0;

    for ($i = 0; $i < count($categories); $i++) {
        $category = mysqli_real_escape_string($conn, $categories[$i]);
        $percent = floatval($percentages[$i]);
        $amount = ($percent / 100) * $income;
        $totalPercent += $percent;

        // Insert into category_list if not exists
        $checkQuery = mysqli_prepare($conn, "SELECT id FROM category_list WHERE category = ?");
        mysqli_stmt_bind_param($checkQuery, "s", $category);
        mysqli_stmt_execute($checkQuery);
        mysqli_stmt_store_result($checkQuery);

        if (mysqli_stmt_num_rows($checkQuery) == 0) {
            $desc = "Auto-added via custom split";
            $status = 1;
            $date = date("Y-m-d H:i:s");
            $insertCategory = mysqli_prepare($conn, "INSERT INTO category_list (category, description, status, datecreated) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($insertCategory, "ssis", $category, $desc, $status, $date);
            mysqli_stmt_execute($insertCategory);
            mysqli_stmt_close($insertCategory);
        }
        mysqli_stmt_close($checkQuery);

        // Insert into budget_management
        mysqli_query($conn, "INSERT INTO budget_management (category, amount, username, datecreated) 
                             VALUES ('$category', $amount, '$username', NOW())");

        // Save to template
        mysqli_query($conn, "INSERT INTO income_split_templates (admin_username, template_name, category_name, percentage) 
                             VALUES ('$username', '$template_name', '$category', $percent)");
    }

    // Auto assign leftover % to Savings
    $leftPercent = round(100 - $totalPercent, 2);
    if ($leftPercent > 0) {
        $savingAmount = ($leftPercent / 100) * $income;
        $savingsCat = "Savings";

        // Insert savings category if not exists
        $checkQuery = mysqli_prepare($conn, "SELECT id FROM category_list WHERE category = ?");
        mysqli_stmt_bind_param($checkQuery, "s", $savingsCat);
        mysqli_stmt_execute($checkQuery);
        mysqli_stmt_store_result($checkQuery);

        if (mysqli_stmt_num_rows($checkQuery) == 0) {
            $desc = "Auto-added savings";
            $status = 1;
            $date = date("Y-m-d H:i:s");
            $insertSavings = mysqli_prepare($conn, "INSERT INTO category_list (category, description, status, datecreated) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($insertSavings, "ssis", $savingsCat, $desc, $status, $date);
            mysqli_stmt_execute($insertSavings);
            mysqli_stmt_close($insertSavings);
        }
        mysqli_stmt_close($checkQuery);

        // Add savings to budget_management
        mysqli_query($conn, "INSERT INTO budget_management (category, amount, username, datecreated) 
                             VALUES ('$savingsCat', $savingAmount, '$username', NOW())");

        // Save to template
        mysqli_query($conn, "INSERT INTO income_split_templates (admin_username, template_name, category_name, percentage) 
                             VALUES ('$username', '$template_name', '$savingsCat', $leftPercent)");
    }

    echo "<script>alert('✅ Custom split applied successfully. Remaining percentage auto-saved to Savings.'); window.location='dashboard.php';</script>";
    exit;
}

// Invalid mode
die("❌ Invalid mode selected.");
?>
