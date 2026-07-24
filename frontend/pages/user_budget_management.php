<?php
session_start();
require('../../database/config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <script src="../assets/js/script.js"></script>
</head>
<body>

<?php include 'navbar.php' ?>
<div class='main'>
<div class='sub_main_rounded'>
    <?php
if (isset($_GET['success'])) {
    echo "<div style='color: green; background: #e6ffe6; padding: 10px; border: 1px solid green; font-weight: bold; margin: 10px 0;'>
            Budget Added Successfully ✅
          </div>";
}
?>

    <div style='display:flex; '>
        <h2 style='margin-right: auto;'>My Budget Management</h2>
        <button type="button" onclick="window.location.href = 'add_new_budget.php'" class='standard_button add_button' style='margin-left:auto'><i class="fa-solid fa-plus"></i>Add New</button>
    </div>
    <hr>
    <div style='display:flex'>
        <input type="text" class="search_box" onkeyup="searchCategory()" placeholder="Search.." title="Search for a category">
    </div>
    <div>
    <table class='standard_table'>
        <tr>
            <th>ID</th>
            <th>Date created</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php
            $username = $_SESSION['username'];
            $query = mysqli_prepare($conn, "SELECT * FROM budget_management WHERE username = ?");
            mysqli_stmt_bind_param($query, "s", $username);
            mysqli_stmt_execute($query);
            $result = mysqli_stmt_get_result($query);
            $rows = mysqli_num_rows($result);
            $srn=0;
            if ($rows > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".(++$srn)."</td>";
                    echo "<td>".$row["datecreated"]."</td>";
                    echo "<td>".$row["category"]."</td>";
                    echo "<td>".$row["amount"]."</td>";
                    echo "<td>".$row["description"]."</td>";
                    echo "<td><select onclick='disableActionOption()' onchange='handleBudgetListAction(this, \"" . $row["id"] . "\")')'>";
                    echo "<option value='' class='actionOption' selected >Action</option>";
                    echo "<option value='edit'>Edit</option>";
                    echo "<option value='delete'>Delete</option>";
                    echo "</select></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>0 results</td></tr>";
            }
            mysqli_close($conn);
        ?>
    </table>
    </div>
</div>
</div>
</body>
</html>