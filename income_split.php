<?php
require("config.php");
session_start();

$admin_username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Income Split Manager</title>
</head>
<body>
  <h2>Income Split Manager</h2>

  <form method="POST" action="save_income_split.php">
    <label>Total Income:</label>
    <input type="number" name="income" id="income" required><br><br>

    <label>Choose Split Mode:</label><br>
    <input type="radio" name="mode" value="custom" checked> Custom
    <input type="radio" name="mode" value="automate"> Automate<br><br>

    <label>Select Template (for automate):</label><br>
    <select name="template_name">
      <option value="">-- Select Template --</option>
      <?php
      $query = "SELECT DISTINCT template_name FROM income_split_templates WHERE admin_username = '$admin_username'";
      $res = mysqli_query($conn, $query);
      while ($row = mysqli_fetch_assoc($res)) {
          echo "<option value='".$row['template_name']."'>".$row['template_name']."</option>";
      }
      ?>
    </select><br><br>

    <div id="categoryInputs">
      <h3>Custom Category Splits (Only for Custom Mode)</h3>
      <div class="row">
        <input type="text" name="category_name[]" placeholder="Category Name">
        <input type="number" name="percentage[]" placeholder="Percentage">
      </div>
    </div>

    <button type="button" onclick="addCategoryRow()">+ Add Category</button><br><br>
    <button type="submit">Save & Distribute</button>
  </form>

  <script>
    function addCategoryRow() {
      const div = document.createElement("div");
      div.classList.add("row");
      div.innerHTML = `
        <input type="text" name="category_name[]" placeholder="Category Name">
        <input type="number" name="percentage[]" placeholder="Percentage">
      `;
      document.getElementById("categoryInputs").appendChild(div);
    }
  </script>
</body>
</html>
