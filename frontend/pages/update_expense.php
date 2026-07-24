<?php
session_start();
require('../../database/config.php');

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    header('Location: expense_management.php'); exit();
}
$id = intval($_GET['id'] ?? $_POST['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category    = $_POST["category"];
    $description = $_POST["description"];
    $amount      = floatval(str_replace(',', '', $_POST["amount"]));
    $query = mysqli_prepare($conn, "UPDATE expense_management SET category=?, description=?, amount=? WHERE id=?");
    mysqli_stmt_bind_param($query, "ssdi", $category, $description, $amount, $id);
    mysqli_stmt_execute($query);
    header('Location: expense_management.php?updated=1');
    exit();
}

$q = mysqli_prepare($conn, "SELECT * FROM expense_management WHERE id=?");
mysqli_stmt_bind_param($q, "i", $id);
mysqli_stmt_execute($q);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($q));
if (!$row) { header('Location: expense_management.php'); exit(); }

$catQ = mysqli_prepare($conn, "SELECT DISTINCT category FROM category_list ORDER BY category ASC");
mysqli_stmt_execute($catQ);
$catResult = mysqli_stmt_get_result($catQ);
$categories = [];
while ($r = mysqli_fetch_assoc($catResult)) $categories[] = $r['category'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Expense - Budget Buddy</title>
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
                <i class="fa-solid fa-pen" style="font-size:22px;color:#C62828"></i>
                <h2>Update Expense</h2>
            </div>
            <p class="page-subtitle">Edit the expense entry details below.</p>
            <hr>
            <form method="POST" class="standard_form">
                <input type="hidden" name="id" value="<?= $id ?>">
                <div class="form-group">
                    <label for="category"><i class="fa-solid fa-tag"></i> Category</label>
                    <select id="category" name="category" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $row['category'] === $cat ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="amount"><i class="fa-solid fa-indian-rupee-sign"></i> Amount</label>
                    <input type="number" id="amount" name="amount" value="<?= $row['amount'] ?>" min="1" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="description"><i class="fa-solid fa-align-left"></i> Description</label>
                    <textarea id="description" name="description"><?= htmlspecialchars($row['description']) ?></textarea>
                </div>
                <div class="btn-row">
                    <button type="submit" class="standard_button save_button"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    <button type="button" onclick="window.location.href='expense_management.php'" class="standard_button cancel_button"><i class="fa-solid fa-xmark"></i> Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
