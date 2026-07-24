<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access Denied \u274c \u2014 Only Admin Can Change Settings'); window.location.href='dashboard.php';</script>";
    exit();
}
require('../../database/config.php');
$username_old = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = trim($_POST["firstname"]);
    $lastname  = trim($_POST["lastname"]);
    $username  = trim($_POST["username"]);
    $password  = $_POST["password"];

    if (!empty($password)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $query = mysqli_prepare($conn, "UPDATE login_info SET firstname=?, lastname=?, username=?, password=? WHERE username=?");
        mysqli_stmt_bind_param($query, "sssss", $firstname, $lastname, $username, $hashedPassword, $username_old);
    } else {
        $query = mysqli_prepare($conn, "UPDATE login_info SET firstname=?, lastname=?, username=? WHERE username=?");
        mysqli_stmt_bind_param($query, "ssss", $firstname, $lastname, $username, $username_old);
    }

    if (mysqli_stmt_execute($query)) {
        $_SESSION['username'] = $username;
        header('Location: settings.php?updated=1');
    } else {
        header('Location: settings.php?error=1');
    }
    exit();
}

$query = mysqli_prepare($conn, "SELECT firstname, lastname FROM login_info WHERE username=?");
mysqli_stmt_bind_param($query, "s", $username_old);
mysqli_stmt_execute($query);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($query));
$firstname_old = $row["firstname"];
$lastname_old  = $row["lastname"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <script src="../assets/js/script.js"></script>
    <style>
        .form-wrap { max-width: 480px; }
        .page-header { display:flex; align-items:center; gap:12px; margin-bottom:4px; }
        .page-header h2 { margin:0; font-size:20px; }
        .page-subtitle { color:var(--text-muted); font-size:13px; margin-bottom:20px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.7px; margin-bottom:6px; }
        .form-group input { width:100%; box-sizing:border-box; }
        .btn-row { display:flex; gap:12px; margin-top:24px; flex-wrap:wrap; }
        .alert-box { padding:12px 16px; border-radius:8px; margin-bottom:16px; font-weight:600; display:flex; align-items:center; gap:10px; }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #28a745; }
        .alert-error   { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <div class="form-wrap">
            <div class="page-header">
                <i class="fa-solid fa-gear" style="font-size:22px;color:var(--subcolor)"></i>
                <h2>User Settings</h2>
            </div>
            <p class="page-subtitle">Update your account information below.</p>
            <hr>

            <?php if (isset($_GET['updated'])): ?>
            <div class="alert-box alert-success"><i class="fa-solid fa-circle-check"></i> Settings updated successfully!</div>
            <?php elseif (isset($_GET['error'])): ?>
            <div class="alert-box alert-error"><i class="fa-solid fa-circle-exclamation"></i> Failed to update settings.</div>
            <?php endif; ?>

            <form method="POST" class="standard_form">
                <div class="form-group">
                    <label for="firstname"><i class="fa-solid fa-user"></i> First Name</label>
                    <input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($firstname_old) ?>" required>
                </div>
                <div class="form-group">
                    <label for="lastname"><i class="fa-solid fa-user"></i> Last Name</label>
                    <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($lastname_old) ?>" required>
                </div>
                <div class="form-group">
                    <label for="username"><i class="fa-solid fa-at"></i> Username</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username_old) ?>" required>
                </div>
                <div class="form-group">
                    <label for="password"><i class="fa-solid fa-lock"></i> New Password <span style="font-weight:400;text-transform:none;letter-spacing:0">(leave blank to keep current)</span></label>
                    <input type="password" id="password" name="password" placeholder="Enter new password">
                </div>
                <div class="btn-row">
                    <button type="submit" class="standard_button save_button"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    <button type="button" onclick="logout()" class="standard_button logout_button"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
