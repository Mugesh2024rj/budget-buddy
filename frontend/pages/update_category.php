<?php
session_start();
require('../../database/config.php');

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    header('Location: category_list.php'); exit();
}
$id = intval($_GET['id'] ?? $_POST['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category    = ucfirst(strtolower(trim($_POST["category"])));
    $description = trim($_POST["description"]);
    $status      = intval($_POST["status"]);
    $query = mysqli_prepare($conn, "UPDATE category_list SET category=?, description=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($query, "ssii", $category, $description, $status, $id);
    mysqli_stmt_execute($query);
    header('Location: category_list.php?updated=1');
    exit();
}

$q = mysqli_prepare($conn, "SELECT * FROM category_list WHERE id=?");
mysqli_stmt_bind_param($q, "i", $id);
mysqli_stmt_execute($q);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($q));
if (!$row) { header('Location: category_list.php'); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Category - Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <style>
        .form-wrap { max-width: 520px; }
        .page-header { display:flex; align-items:center; gap:12px; margin-bottom:4px; }
        .page-header h2 { margin:0; font-size:20px; }
        .page-subtitle { color:var(--text-muted); font-size:13px; margin-bottom:20px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.7px; margin-bottom:6px; }
        .form-group input[type=text], .form-group textarea, .form-group select { width:100%; box-sizing:border-box; }
        .form-group textarea { resize:vertical; min-height:80px; }
        .status-toggle { display:flex; gap:12px; }
        .status-option { flex:1; }
        .status-option input[type=radio] { display:none; }
        .status-option label { display:flex; align-items:center; justify-content:center; gap:8px; padding:12px; border:2px solid var(--border); border-radius:8px; cursor:pointer; font-size:14px; font-weight:600; transition:0.2s; color:var(--text-muted); background:#fff; }
        .status-option input[type=radio]:checked + label.active-label { border-color:#2E7D32; background:#E8F5E9; color:#2E7D32; }
        .status-option input[type=radio]:checked + label.inactive-label { border-color:#C62828; background:#FFEBEE; color:#C62828; }
        .btn-row { display:flex; gap:12px; margin-top:24px; flex-wrap:wrap; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <div class="form-wrap">
            <div class="page-header">
                <i class="fa-solid fa-pen" style="font-size:22px;color:var(--subcolor)"></i>
                <h2>Update Category</h2>
            </div>
            <p class="page-subtitle">Edit the category details below.</p>
            <hr>
            <form method="POST" class="standard_form">
                <input type="hidden" name="id" value="<?= $id ?>">
                <div class="form-group">
                    <label for="category"><i class="fa-solid fa-tag"></i> Category Name</label>
                    <input type="text" id="category" name="category" value="<?= htmlspecialchars($row['category']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="description"><i class="fa-solid fa-align-left"></i> Description</label>
                    <textarea id="description" name="description"><?= htmlspecialchars($row['description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label><i class="fa-solid fa-circle-dot"></i> Status</label>
                    <div class="status-toggle">
                        <div class="status-option">
                            <input type="radio" id="status_active" name="status" value="1" <?= $row['status'] == 1 ? 'checked' : '' ?>>
                            <label for="status_active" class="active-label"><i class="fa-solid fa-circle-check"></i> Active</label>
                        </div>
                        <div class="status-option">
                            <input type="radio" id="status_inactive" name="status" value="0" <?= $row['status'] == 0 ? 'checked' : '' ?>>
                            <label for="status_inactive" class="inactive-label"><i class="fa-solid fa-circle-xmark"></i> Inactive</label>
                        </div>
                    </div>
                </div>
                <div class="btn-row">
                    <button type="submit" class="standard_button save_button"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    <button type="button" onclick="window.location.href='category_list.php'" class="standard_button cancel_button"><i class="fa-solid fa-xmark"></i> Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
