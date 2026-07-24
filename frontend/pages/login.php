<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$error = $_SESSION['auth_error'] ?? '';
unset($_SESSION['auth_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Budget Buddy</title>
  <link rel="stylesheet" href="../assets/css/login_styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body { background-color:#080710; font-family:'Poppins',sans-serif; color:#fff; }
    .background { width:430px; height:520px; position:absolute; transform:translate(-50%,-50%); left:50%; top:50%; }
    .background .shape { height:200px; width:200px; position:absolute; border-radius:50%; }
    .shape:first-child { background:linear-gradient(#1845ad,#23a2f6); left:-80px; top:-80px; }
    .shape:last-child  { background:linear-gradient(to right,#ff512f,#f09819); right:-30px; bottom:-80px; }
    .login-form { width:400px; background:rgba(255,255,255,0.13); position:absolute; transform:translate(-50%,-50%); top:50%; left:50%; border-radius:10px; backdrop-filter:blur(10px); border:2px solid rgba(255,255,255,0.1); box-shadow:0 0 40px rgba(8,7,16,0.6); padding:50px 35px; }
    .login-form h2 { font-size:32px; font-weight:500; text-align:center; }
    .login-form label { display:block; margin-top:30px; font-size:16px; font-weight:500; }
    .login-form input { display:block; height:50px; width:100%; background:rgba(255,255,255,0.07); border-radius:3px; padding:0 10px; margin-top:8px; font-size:14px; color:#fff; border:none; }
    .login-form button { margin-top:50px; width:100%; background:#fff; color:#080710; padding:15px 0; font-size:18px; font-weight:600; border-radius:5px; cursor:pointer; border:none; }
    .register-btn { display:block; margin-top:20px; background:rgba(59,89,152,0.8); color:#fff; padding:15px 0; font-size:18px; font-weight:600; border-radius:5px; text-align:center; text-decoration:none; }
    .error-message { margin-top:20px; color:#ff7070; text-align:center; font-weight:bold; }
  </style>
</head>
<body>
  <div class="background"><div class="shape"></div><div class="shape"></div></div>
  <div class="login-form">
    <h2>Budget Buddy Login</h2>
    <form action="../../backend/auth/login.php" method="POST" autocomplete="off">
      <label>Username</label>
      <input type="text" name="username" placeholder="Username" required>
      <label>Password</label>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Log In</button>
      <a href="register.php" class="register-btn">Register</a>
      <?php if ($error): ?>
        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>
      <?php if (isset($_GET['registered'])): ?>
        <div style="margin-top:16px;color:#69db7c;text-align:center;font-weight:600;font-size:13px;background:rgba(46,125,50,0.15);padding:10px;border-radius:6px;border-left:3px solid #2E7D32;">✅ Registration successful! Please log in.</div>
      <?php endif; ?>
    </form>
  </div>
</body>
</html>
