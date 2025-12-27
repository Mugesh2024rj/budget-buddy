<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel='stylesheet' type='text/css' href='styles.css'>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
  <script src="script.js"></script>
</head>
<body>

<div class="sidenav">
  <div class='title_and_logo'>
    <img class='main_logo' src="logo1.png" alt="...">
    <h2 class='title'>Budget Buddy</h2>
  </div>

  <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>

  <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="budget_management.php"><i class="fa-solid fa-wallet"></i> Budget Management</a>
  <?php endif; ?>

  <a href="expense_management.php"><i class="fa-solid fa-sack-dollar"></i> Expense Management</a>

  <h2>Reports</h2>
  <a href="budget_report.php"><i class="fa-solid fa-sack-dollar"></i> Budget Report</a>
  <a href="expense_report.php"><i class="fa-solid fa-file-contract"></i> Expense Report</a>

  <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <h2>Maintenance</h2>
    <a href="category_list.php"><i class="fa-solid fa-layer-group"></i> Category List</a>
  <?php endif; ?>

  <?php if ($_SESSION['role'] === 'admin'): ?>
  <a href="settings.php"><i class="fa-solid fa-gear"></i>Settings</a>
<?php endif; ?>

  <hr style="border-color: #555; margin: 20px 0;">
  <p style='color: #ccc; font-size: 12px; margin: 10px 15px; text-align: center;'>Logged in as: <?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?></p>
  <a href="#" onclick="logout()" style="color: #ff6b6b;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>

</div>

</body>
</html>
