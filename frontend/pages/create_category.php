<?php
require_once __DIR__ . '/../../backend/shared/bootstrap.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Category - Budget Buddy</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
  <script src="../assets/js/script.js"></script>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class='main'><div class='sub_main_rounded'>
  <h2>Create New Category</h2><hr>
  <form method="POST" action="../../backend/admin/create_category.php" onsubmit="return validateNewCategoryForm()" class='standard_form'>
    <label>Category</label>
    <textarea id="category" name="category"></textarea>
    <label>Description</label>
    <textarea name="description"></textarea>
    <label>Status</label>
    <select name="status">
      <option value="1">Active</option>
      <option value="0">Inactive</option>
    </select>
    <div class='save_and_cancel'>
      <button type="submit" class="standard_button save_button"><i class="fa-solid fa-upload"></i>Save</button>
      <button type="button" onclick="window.location.href='category_list.php'" class='standard_button cancel_button'><i class="fa-solid fa-xmark"></i>Cancel</button>
    </div>
  </form>
</div></div>
</body>
</html>
