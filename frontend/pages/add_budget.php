<?php
require_once __DIR__ . '/../../backend/shared/bootstrap.php';
requireAdmin();

$cats = mysqli_query($conn, "SELECT DISTINCT category FROM category_list");
$categories = [];
while ($row = mysqli_fetch_assoc($cats)) $categories[] = $row['category'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Budget - Budget Buddy</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
  <script src="../assets/js/script.js"></script>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class='main'><div class='sub_main_rounded'>
  <h2>Add New Budget</h2><hr>
  <form method="POST" action="../../backend/budget/add_budget.php" onsubmit="return validateNewBudgetOrExpenseForm(document.getElementById('amount'))" class='standard_form'>
    <label>Category</label>
    <select name="category">
      <?php foreach ($categories as $cat): ?>
        <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
      <?php endforeach; ?>
    </select>
    <label>Amount</label>
    <textarea id="amount" name="amount" oninput="formatNumber(this)"></textarea>
    <label>Description</label>
    <textarea name="description"></textarea>
    <div class='save_and_cancel'>
      <button type="submit" class="standard_button save_button"><i class="fa-solid fa-upload"></i>Save</button>
      <button type="button" onclick="window.location.href='budget_management.php'" class='standard_button cancel_button'><i class="fa-solid fa-xmark"></i>Cancel</button>
    </div>
  </form>
</div></div>
</body>
</html>
