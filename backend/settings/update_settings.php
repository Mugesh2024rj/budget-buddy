<?php
// Settings Service: Update user profile
require_once __DIR__ . '/../shared/bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_old = $_SESSION['username'];
    $firstname    = $_POST['firstname'];
    $lastname     = $_POST['lastname'];
    $username     = $_POST['username'];
    $password     = $_POST['password'];

    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt   = mysqli_prepare($conn, "UPDATE login_info SET firstname=?, lastname=?, username=?, password=? WHERE username=?");
        mysqli_stmt_bind_param($stmt, "sssss", $firstname, $lastname, $username, $hashed, $username_old);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE login_info SET firstname=?, lastname=?, username=? WHERE username=?");
        mysqli_stmt_bind_param($stmt, "ssss", $firstname, $lastname, $username, $username_old);
    }

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['username'] = $username;
        echo "<script>alert('✅ Settings Updated'); window.location.href='../../frontend/pages/settings.php';</script>";
    } else {
        echo "<script>alert('❌ Update failed.'); history.back();</script>";
    }
}
