<?php
session_start(); 

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

require('config.php');

$username = $_SESSION['username'];
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// Clear any previous query results
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$budget_current = 0;
$expense_current = 0;

// Get total expense
if ($isAdmin) {
    // Admin sees all users' expenses
    $query_current_expense = mysqli_prepare($conn, "SELECT SUM(amount) FROM expense_management");
    mysqli_stmt_execute($query_current_expense);
    mysqli_stmt_bind_result($query_current_expense, $expense_current);
    mysqli_stmt_fetch($query_current_expense);
    mysqli_stmt_close($query_current_expense);
} else {
    // Regular users see only their own expenses
    $query_current_expense = mysqli_prepare($conn, "SELECT SUM(amount) FROM expense_management WHERE username = ?");
    mysqli_stmt_bind_param($query_current_expense, "s", $username);
    mysqli_stmt_execute($query_current_expense);
    mysqli_stmt_bind_result($query_current_expense, $expense_current);
    mysqli_stmt_fetch($query_current_expense);
    mysqli_stmt_close($query_current_expense);
}

// Get admin's budget data for all users to see
$admin_username = 'admin';

// Get total budget from admin
$query_current_budget = mysqli_prepare($conn, "SELECT SUM(amount) FROM budget_management WHERE username = ?");
mysqli_stmt_bind_param($query_current_budget, "s", $admin_username);
mysqli_stmt_execute($query_current_budget);
mysqli_stmt_bind_result($query_current_budget, $budget_current);
mysqli_stmt_fetch($query_current_budget);
mysqli_stmt_close($query_current_budget);

// Get budget by category from admin
$query_budget = mysqli_prepare($conn, "SELECT c.category, SUM(b.amount) AS totalAmountBudget, c.description AS categoryDescription FROM budget_management b JOIN category_list c ON b.category = c.category WHERE b.username = ? GROUP BY b.category");
mysqli_stmt_bind_param($query_budget, "s", $admin_username);
mysqli_stmt_execute($query_budget);
$result_budget = mysqli_stmt_get_result($query_budget);

// Calculate remaining budget
if ($isAdmin) {
    // Admin: budget - all users' expenses
    $query_remaining = mysqli_prepare($conn, "SELECT budget.category, (budget.totalAmountBudget - IFNULL(expense.totalAmountExpense, 0)) AS remainingBudget FROM (SELECT b.category, SUM(b.amount) AS totalAmountBudget FROM budget_management b WHERE b.username = ? GROUP BY b.category) AS budget LEFT JOIN (SELECT e.category, SUM(e.amount) AS totalAmountExpense FROM expense_management e GROUP BY e.category) AS expense ON budget.category = expense.category");
    mysqli_stmt_bind_param($query_remaining, "s", $admin_username);
} else {
    // Regular user: admin budget - user's expenses
    $query_remaining = mysqli_prepare($conn, "SELECT budget.category, (budget.totalAmountBudget - IFNULL(expense.totalAmountExpense, 0)) AS remainingBudget FROM (SELECT b.category, SUM(b.amount) AS totalAmountBudget FROM budget_management b WHERE b.username = ? GROUP BY b.category) AS budget LEFT JOIN (SELECT e.category, SUM(e.amount) AS totalAmountExpense FROM expense_management e WHERE e.username = ? GROUP BY e.category) AS expense ON budget.category = expense.category");
    mysqli_stmt_bind_param($query_remaining, "ss", $admin_username, $username);
}
mysqli_stmt_execute($query_remaining);
$result_remaining = mysqli_stmt_get_result($query_remaining);

// Get expense by category
if ($isAdmin) {
    // Admin sees all users' expenses by category
    $query_expense = mysqli_prepare($conn, "SELECT c.category, SUM(e.amount) as totalAmountExpense FROM expense_management e JOIN category_list c ON e.category = c.category GROUP BY e.category");
    mysqli_stmt_execute($query_expense);
    $result_expense = mysqli_stmt_get_result($query_expense);
} else {
    // Regular users see only their own expenses by category
    $query_expense = mysqli_prepare($conn, "SELECT c.category, SUM(e.amount) as totalAmountExpense FROM expense_management e JOIN category_list c ON e.category = c.category WHERE e.username = ? GROUP BY e.category");
    mysqli_stmt_bind_param($query_expense, "s", $username);
    mysqli_stmt_execute($query_expense);
    $result_expense = mysqli_stmt_get_result($query_expense);
}

$remaining_current = $budget_current - $expense_current;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Budget Buddy</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class='main'>
  <h1 class='dashboard_title'>Budget Buddy - Welcome <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo $isAdmin ? 'Admin' : 'User'; ?>)</h1>
  <hr>
  <div class="card_collection_main">
    <div class="card_with_img">
      <img class="card_img" src="1.webp" alt="...">
      <div class="card_with_img_container">
        <h4><?php echo $isAdmin ? 'My Budget' : 'Total Budget'; ?></h4>
        <p><b>₹<?php echo number_format($budget_current ?? 0, 2); ?></b></p>
      </div>
    </div>
    
    <div class="card_with_img">
      <img class="card_img" src="2.webp" alt="...">
      <div class="card_with_img_container">
        <h4><?php echo $isAdmin ? 'Total Expenses (All Users)' : 'My Total Expenses'; ?></h4>
        <p><b>₹<?php echo number_format($expense_current ?? 0, 2); ?></b></p>
      </div>
    </div>
    
    <div class="card_with_img">
      <img class="card_img" src="3.jpg" alt="...">
      <div class="card_with_img_container">
        <h4><?php echo $isAdmin ? 'My Remaining' : 'My Remaining Budget'; ?></h4>
        <p><b>₹<?php echo number_format($remaining_current, 2); ?></b></p>
      </div>
    </div>
  </div>

  <hr>
  <h3><?php echo $isAdmin ? 'My Budget' : 'Budget'; ?> in each Category</h3>
  <div class="card_collection_others">
    <?php 
    if (isset($result_budget) && mysqli_num_rows($result_budget) > 0) {
      while ($row = mysqli_fetch_assoc($result_budget)) {
        echo '<div class="card_no_img">'
            . '<i class="fa-solid fa-circle-info"><span class="tooltip"><pre>' . ($row['categoryDescription'] ?? '') . '</pre></span></i>'
            . '<div class="card_no_img_container">'
            . '<h4>' . htmlspecialchars($row['category']) . '</h4>'
            . '<p><b>₹' . number_format($row['totalAmountBudget'], 2) . '</b></p>'
            . '</div></div>';
      }
    } else {
      echo '<p style="text-align: center; color: #666;">No budget categories available</p>';
    }
    ?>
  </div>

  <hr>
  <h3><?php echo $isAdmin ? 'Total Expenses by Category (All Users)' : 'My Expenses by Category'; ?></h3>
  <div class="card_collection_others">
    <?php 
    if (mysqli_num_rows($result_expense) > 0) {
      while ($row = mysqli_fetch_assoc($result_expense)) {
        echo '<div class="card_no_img">'
            . '<i class="fa-solid fa-circle-info"><span class="tooltip"><pre>' . ($row['categoryDescription'] ?? '') . '</pre></span></i>'
            . '<div class="card_no_img_container">'
            . '<h4>' . htmlspecialchars($row['category']) . '</h4>'
            . '<p><b>' . htmlspecialchars($row['totalAmountExpense']) . '</b></p>'
            . '</div></div>';
      }
    }
    ?>
  </div>

  <hr>
  <h3>My Remaining Budget in each Category</h3>
  <div class="card_collection_others">
    <?php 
    if (isset($result_remaining) && mysqli_num_rows($result_remaining) > 0) {
      while ($row = mysqli_fetch_assoc($result_remaining)) {
        $remaining = $row['remainingBudget'];
        $color = $remaining < 0 ? 'color: red;' : 'color: green;';
        echo '<div class="card_no_img">'
            . '<div class="card_no_img_container">'
            . '<h4>' . htmlspecialchars($row['category']) . '</h4>'
            . '<p><b style="' . $color . '">₹' . number_format($remaining, 2) . '</b></p>'
            . '</div></div>';
      }
    } else {
      echo '<p style="text-align: center; color: #666;">No remaining budget data available</p>';
    }
    ?>
  </div>

</div>
</body>
</html>
