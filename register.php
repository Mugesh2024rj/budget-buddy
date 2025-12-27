<?php
require('config.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = mysqli_real_escape_string($conn, stripslashes($_POST['username']));
    $firstname = mysqli_real_escape_string($conn, stripslashes($_POST['firstname']));
    $lastname = mysqli_real_escape_string($conn, stripslashes($_POST['lastname']));
    $email = mysqli_real_escape_string($conn, stripslashes($_POST['email']));
    $password = mysqli_real_escape_string($conn, stripslashes($_POST['password']));
    $confirmpassword = mysqli_real_escape_string($conn, stripslashes($_POST['confirmpassword']));

    if ($password !== $confirmpassword) {
        echo "<script>alert('❌ Password and Confirm Password do not match');</script>";
    } else {
        $hashed = md5($password);
        $role = 'user';

        $stmt = mysqli_prepare($conn, "INSERT INTO login_info (username, firstname, lastname, password, email, role) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssss", $username, $firstname, $lastname, $hashed, $email, $role);

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('✅ Registration successful! Please login.'); window.location.href = 'index.php';</script>";
            exit();
        } else {
            echo "<script>alert('❌ Registration failed. Username or Email may already exist.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Register</title>
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { padding: 0; margin: 0; box-sizing: border-box; }
    body {
      background-color: #080710;
      color: #ffffff;
      font-family: 'Poppins', sans-serif;
    }
    .background {
      width: 430px; height: 520px; position: absolute;
      transform: translate(-50%, -50%);
      left: 50%; top: 50%;
    }
    .background .shape {
      height: 200px; width: 200px; position: absolute; border-radius: 50%;
    }
    .shape:first-child {
      background: linear-gradient(#1845ad, #23a2f6);
      left: -80px; top: -193px;
    }
    .shape:last-child {
      background: linear-gradient(to right, #ff512f, #f09819);
      right: -80px; bottom: -190px;
    }
    form {
      height: 780px; width: 400px;
      background-color: rgba(255, 255, 255, 0.13);
      position: absolute;
      transform: translate(-50%, -50%);
      top: 50%; left: 50%;
      border-radius: 10px;
      backdrop-filter: blur(10px);
      border: 2px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 0 40px rgba(8, 7, 16, 0.6);
      padding: 50px 35px;
    }
    form * {
      font-family: 'Poppins', sans-serif;
      color: #ffffff;
      letter-spacing: 0.5px;
      outline: none;
      border: none;
    }
    form h3 {
      font-size: 32px;
      font-weight: 500;
      line-height: 42px;
      text-align: center;
    }
    label {
      display: block;
      margin-top: 30px;
      font-size: 16px;
      font-weight: 500;
    }
    input {
      display: block;
      height: 50px;
      width: 100%;
      background-color: rgba(255, 255, 255, 0.07);
      border-radius: 3px;
      padding: 0 10px;
      margin-top: 8px;
      font-size: 14px;
      font-weight: 300;
    }
    ::placeholder {
      color: #e5e5e5;
    }
    button {
      margin-top: 50px;
      width: 100%;
      background-color: #ffffff;
      color: #080710;
      padding: 15px 0;
      font-size: 18px;
      font-weight: 600;
      border-radius: 5px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <div class="background">
    <div class="shape"></div>
    <div class="shape"></div>
  </div>
  <form method="POST" action="">
    <h3>Register</h3>

    <label for="username">Username</label>
    <input type="text" id="username" name="username" placeholder="Username" required>

    <label for="firstname">First Name</label>
    <input type="text" id="firstname" name="firstname" placeholder="First Name" required>

    <label for="lastname">Last Name</label>
    <input type="text" id="lastname" name="lastname" placeholder="Last Name" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="Email" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Password" required>

    <label for="confirmpassword">Confirm Password</label>
    <input type="password" id="confirmpassword" name="confirmpassword" placeholder="Confirm Password" required>

    <button type="submit">Register</button>
  </form>
</body>
</html>
