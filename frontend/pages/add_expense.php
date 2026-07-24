<?php
require_once __DIR__ . '/../../backend/shared/bootstrap.php';
requireLogin();

$cats = mysqli_query($conn, "SELECT DISTINCT category FROM category_list WHERE status = 1");
$categories = [];
while ($row = mysqli_fetch_assoc($cats)) $categories[] = $row['category'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Expense - Budget Buddy</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
  <script src="../assets/js/script.js"></script>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class='main'><div class='sub_main_rounded'>
  <h2>Add New Expense</h2><hr>
  <form method="POST" action="../../backend/expense/add_expense.php" class='standard_form'>
    <label>Category</label>
    <select name="category" required>
      <?php foreach ($categories as $cat): ?>
        <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
      <?php endforeach; ?>
    </select>
    <label>Amount</label>
    <textarea name="amount" required></textarea>
    <label>Description</label>
    <textarea name="description" rows="3" required></textarea>
    <div class='save_and_cancel'>
      <button type="submit" class="standard_button save_button"><i class="fa-solid fa-upload"></i>Save</button>
      <button type="button" onclick="window.location.href='expense_management.php'" class='standard_button cancel_button'><i class="fa-solid fa-xmark"></i>Cancel</button>
    </div>
  </form>
</div></div>
</body>
</html>
