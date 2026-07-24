<?php
// Auth Service: Reset admin account (dev/utility use only)
require_once __DIR__ . '/../shared/bootstrap.php';

$username  = 'admin';
$password  = password_hash('admin123', PASSWORD_DEFAULT);
$firstname = 'Admin';
$lastname  = 'User';
$role      = 'admin';

mysqli_query($conn, "DELETE FROM login_info WHERE username='admin'");
$stmt = mysqli_prepare($conn, "INSERT INTO login_info (username, password, firstname, lastname, role) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $username, $password, $firstname, $lastname, $role);
mysqli_stmt_execute($stmt);

echo "✅ Admin reset — username: <b>admin</b> | password: <b>admin123</b>";
