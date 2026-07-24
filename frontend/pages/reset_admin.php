<?php
require('../../database/config.php');

$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$role = 'admin';
$firstname = 'Admin';
$lastname = 'User';

$query = mysqli_query($conn, "DELETE FROM login_info WHERE username='admin'");
$stmt = mysqli_prepare($conn, "INSERT INTO login_info (username, password, firstname, lastname, role) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $username, $password, $firstname, $lastname, $role);
mysqli_stmt_execute($stmt);
echo "✅ Admin account reset to username: <b>admin</b> and password: <b>admin123</b>";
?>