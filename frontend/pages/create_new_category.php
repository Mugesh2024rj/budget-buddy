<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('❌ Access Denied! Only Admin can access this page.'); window.location.href='dashboard.php';</script>";
    exit();
}
require('../../database/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category    = ucfirst(strtolower(trim($_POST["category"])));
    $description = trim($_POST["description"]);
    $status      = intval($_POST["status"]);
    $datecreated = date("Y-m-d H:i:s");

    // Check for duplicate category (case-insensitive)
    $chk = mysqli_prepare($conn, "SELECT id FROM category_list WHERE LOWER(category) = LOWER(?)");
    mysqli_stmt_bind_param($chk, "s", $category);
    mysqli_stmt_execute($chk);
    mysqli_stmt_store_result($chk);

    if (mysqli_stmt_num_rows($chk) > 0) {
        $error = "Category \"$category\" already exists.";
    } else {
        mysqli_stmt_close($chk);
        $query = mysqli_prepare($conn, "INSERT INTO category_list (category, description, status, datecreated) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($query, "ssis", $category, $description, $status, $datecreated);
        mysqli_stmt_execute($query);
        if (mysqli_stmt_affected_rows($query) > 0) {
            header("Location: category_list.php?created=1");
            exit();
        } else {
            $error = "An error occurred. Category was not created.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category - Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <style>
        .form-wrap { max-width: 520px; }
        .page-header { display:flex; align-items:center; gap:12px; margin-bottom:4px; }
        .page-header h2 { margin:0; font-size:20px; }
        .page-subtitle { color:var(--text-muted); font-size:13px; margin-bottom:20px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.7px; margin-bottom:6px; }
        .form-group input[type=text],
        .form-group textarea,
        .form-group select { width:100%; box-sizing:border-box; }
        .form-group textarea { resize:vertical; min-height:80px; }
        .status-toggle { display:flex; gap:12px; }
        .status-option { flex:1; }
        .status-option input[type=radio] { display:none; }
        .status-option label {
            display:flex; align-items:center; justify-content:center; gap:8px;
            padding:12px; border:2px solid var(--border); border-radius:8px;
            cursor:pointer; font-size:14px; font-weight:600; transition:0.2s;
            color:var(--text-muted); background:#fff;
        }
        .status-option input[type=radio]:checked + label.active-label {
            border-color:#2E7D32; background:#E8F5E9; color:#2E7D32;
        }
        .status-option input[type=radio]:checked + label.inactive-label {
            border-color:#C62828; background:#FFEBEE; color:#C62828;
        }
        .error-box { background:#FFEBEE; border:1px solid #EF9A9A; border-radius:8px; padding:12px 16px; font-size:13px; color:#C62828; font-weight:600; margin-bottom:18px; display:flex; align-items:center; gap:8px; }
        .btn-row { display:flex; gap:12px; margin-top:24px; flex-wrap:wrap; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <div class="form-wrap">
            <div class="page-header">
                <i class="fa-solid fa-layer-group" style="font-size:22px;color:var(--subcolor)"></i>
                <h2>Create New Category</h2>
            </div>
            <p class="page-subtitle">Add a new budget category to track your spending.</p>
            <hr>

            <?php if (!empty($error)): ?>
            <div class="error-box">
                <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" class="standard_form" onsubmit="return validateForm()">

                <div class="form-group">
                    <label for="category"><i class="fa-solid fa-tag"></i> Category Name</label>
                    <input type="text" id="category" name="category" placeholder="e.g. Food, Travel, Rent"
                        value="<?= htmlspecialchars($_POST['category'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="description"><i class="fa-solid fa-align-left"></i> Description <span style="font-weight:400;text-transform:none;letter-spacing:0">(optional)</span></label>
                    <textarea id="description" name="description" placeholder="What does this category cover?"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-circle-dot"></i> Status</label>
                    <div class="status-toggle">
                        <div class="status-option">
                            <input type="radio" id="status_active" name="status" value="1" checked>
                            <label for="status_active" class="active-label">
                                <i class="fa-solid fa-circle-check"></i> Active
                            </label>
                        </div>
                        <div class="status-option">
                            <input type="radio" id="status_inactive" name="status" value="0">
                            <label for="status_inactive" class="inactive-label">
                                <i class="fa-solid fa-circle-xmark"></i> Inactive
                            </label>
                        </div>
                    </div>
                </div>

                <div class="btn-row">
                    <button type="submit" class="standard_button save_button">
                        <i class="fa-solid fa-floppy-disk"></i> Save Category
                    </button>
                    <button type="button" onclick="window.location.href='category_list.php'" class="standard_button cancel_button">
                        <i class="fa-solid fa-xmark"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function validateForm() {
    const cat = document.getElementById('category').value.trim();
    if (!cat) { alert('Please enter a category name.'); return false; }
    return true;
}
</script>
</body>
</html>
