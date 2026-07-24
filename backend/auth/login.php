<?php
// Auth Service: Login
require_once __DIR__ . '/../shared/bootstrap.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM login_info WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['role']     = $row['role'];
        header('Location: ../../frontend/pages/dashboard.php');
        exit();
    }

    $_SESSION['auth_error'] = 'Incorrect Username or Password';
    header('Location: ../../frontend/pages/login.php');
    exit();
}
