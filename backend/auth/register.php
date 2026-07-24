<?php
// Auth Service: Register
require_once __DIR__ . '/../shared/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username        = mysqli_real_escape_string($conn, trim($_POST['username']));
    $firstname       = mysqli_real_escape_string($conn, trim($_POST['firstname']));
    $lastname        = mysqli_real_escape_string($conn, trim($_POST['lastname']));
    $email           = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password        = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];

    if ($password !== $confirmpassword) {
        $_SESSION['reg_error'] = '❌ Passwords do not match.';
        header('Location: ../../frontend/pages/register.php');
        exit();
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $role   = 'user';

    $stmt = mysqli_prepare($conn, "INSERT INTO login_info (username, firstname, lastname, password, email, role) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $username, $firstname, $lastname, $hashed, $email, $role);

    if (mysqli_stmt_execute($stmt)) {
        header('Location: ../../frontend/pages/login.php?registered=1');
        exit();
    } else {
        $_SESSION['reg_error'] = '❌ Username or Email already exists.';
        header('Location: ../../frontend/pages/register.php');
        exit();
    }
}
