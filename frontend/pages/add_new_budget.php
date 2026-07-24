<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access Denied! Only Admin can access this page.'); window.location.href='dashboard.php';</script>";
    exit();
}
require('../../database/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category    = $_POST["category"];
    $amount      = floatval(str_replace(',', '', $_POST["amount"]));
    $description = $_POST["description"];
    $username    = $_SESSION['username'];
    $datecreated = date("Y-m-d");
    $query = mysqli_prepare($conn, "INSERT INTO budget_management (category, description, amount, username, datecreated) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($query, "ssdss", $category, $description, $amount, $username, $datecreated);
    mysqli_stmt_execute($query);
    if (mysqli_stmt_affected_rows($query) > 0) {
        header('Location: budget_management.php?created=1');
    } else {
        header('Location: budget_management.php?error=1');
    }
    exit();
}

$query = mysqli_prepare($conn, "SELECT DISTINCT category FROM category_list WHERE status=1 ORDER BY category ASC");
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$categories = [];
while ($row = mysqli_fetch_assoc($result)) $categories[] = $row['category'];

if (empty($categories)) {
    echo "<script>alert('No active categories found. Please create a category first.'); window.location.href='category_list.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Budget - Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <style>
        .form-wrap { max-width: 520px; }
        .page-header { display:flex; align-items:center; gap:12px; margin-bottom:4px; }
        .page-header h2 { margin:0; font-size:20px; }
        .page-subtitle { color:var(--text-muted); font-size:13px; margin-bottom:20px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.7px; margin-bottom:6px; }
        .form-group select, .form-group input[type=number], .form-group textarea { width:100%; box-sizing:border-box; }
        .form-group textarea { resize:vertical; min-height:80px; }
        .btn-row { display:flex; gap:12px; margin-top:24px; flex-wrap:wrap; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <div class="form-wrap">
            <div class="page-header">
                <i class="fa-solid fa-wallet" style="font-size:22px;color:var(--subcolor)"></i>
                <h2>Add New Budget</h2>
            </div>
            <p class="page-subtitle">Allocate a budget amount to a category.</p>
            <hr>
            <form method="POST" class="standard_form">
                <div class="form-group">
                    <label for="category"><i class="fa-solid fa-tag"></i> Category</label>
                    <select id="category" name="category" required>
                        <option value="">— Select a category —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="amount"><i class="fa-solid fa-indian-rupee-sign"></i> Amount</label>
                    <input type="number" id="amount" name="amount" placeholder="e.g. 5000" min="1" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="description"><i class="fa-solid fa-align-left"></i> Description <span style="font-weight:400;text-transform:none;letter-spacing:0">(optional)</span></label>
                    <textarea id="description" name="description" placeholder="Notes about this budget entry"></textarea>
                </div>
                <div class="btn-row">
                    <button type="submit" class="standard_button save_button">
                        <i class="fa-solid fa-floppy-disk"></i> Save Budget
                    </button>
                    <button type="button" onclick="window.location.href='budget_management.php'" class="standard_button cancel_button">
                        <i class="fa-solid fa-xmark"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
