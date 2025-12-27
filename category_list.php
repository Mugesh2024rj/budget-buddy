<?php 
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access Denied! Only Admin can access this page.'); window.location.href='dashboard.php';</script>";
    exit();
}
require('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Budget Input Mode</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<?php include 'navbar.php'; ?>
<div class='main'>
    <div class='sub_main_rounded'>
        <h2>List of Categories</h2>
        <hr>
        <!-- Category Table -->
        <table class="standard_table">
            <tr>
                <th>ID</th>
                <th>Date created</th>
                <th>Category</th>
                <th>Description</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        <!-- Fetch and display categories here -->
<?php
$query = mysqli_query($conn, "SELECT * FROM category_list ORDER BY id DESC");
$srn = 1;
while ($row = mysqli_fetch_assoc($query)) {
    $id = $row['id'];
    $date = $row['datecreated'];
    $category = htmlspecialchars($row['category']);
    $desc = htmlspecialchars($row['description']);
    $status = $row['status'];
    $statusText = $status ? 'Active' : 'Inactive';
    $toggleText = $status ? 'Deactivate' : 'Activate';
    $newStatus = $status ? 0 : 1;

    echo "<tr>";
    echo "<td>$srn</td>";
    echo "<td>$date</td>";
    echo "<td>$category</td>";
    echo "<td>$desc</td>";
    echo "<td><span style='font-weight:bold; color:" . ($status ? "green" : "red") . "'>$statusText</span></td>";
    echo "<td>
        <form method='POST' action='toggle_category_status.php' style='display:inline;'>
            <input type='hidden' name='id' value='$id'>
            <input type='hidden' name='current_status' value='$status'>
            <select name='action' onchange='this.form.submit()'>
                <option disabled selected>Action</option>
                <option value='toggle'>$toggleText</option>
                <option value='delete'>Delete</option>
            </select>
        </form>
    </td>";
    echo "</tr>";

    $srn++;
}
?>

            

        </table>
    </div>


    <div class="sub_main_rounded">
        <button onclick="toggleOptions()" class='standard_button add_button'> + Select Budget Input Mode</button>
        <div id="budgetOptions" style="display:none; margin-top:20px;">
            <form>
                <label><input type="radio" name="mode" onclick="location.href='manual_mode.php'"> Manual</label><br>
                <label><input type="radio" name="mode" onclick="location.href='customized_mode.php'"> Customized Income Split</label><br>
                <label><input type="radio" name="mode" onclick="location.href='automate_mode.php'"> Automate using Previous Splits</label>
            </form>
        </div>
    </div>
</div>

<script>
function toggleOptions() {
    const div = document.getElementById("budgetOptions");
    div.style.display = (div.style.display === "none") ? "block" : "none";
}
</script>


<script>
function handleCategoryListAction(select, id) {
    const selectedOption = select.value;
    if (selectedOption === 'edit') {
        window.location.href = 'update_category.php?id=' + encodeURIComponent(id);
    } else if (selectedOption === 'delete') {
        if (confirm("Are you sure you want to delete this category?")) {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "delete_category.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    alert("Deleted successfully.");
                    window.location.reload();
                }
            };
            xhr.send("id=" + id);
        }
    }
}

function addCategoryBlock() {
    const container = document.getElementById("categoryContainer");
    const block = document.createElement("div");
    block.classList.add("categoryBlock");
    block.innerHTML = `
        <label>Category:</label>
        <input type="text" name="categories[]" required>
        <label>Percentage:</label>
        <input type="number" name="percentages[]" required>
    `;
    container.appendChild(block);
}
function toggleBudgetMode(mode) {
    document.getElementById('manual_note').style.display = mode === 'manual' ? 'block' : 'none';
    document.getElementById('custom_form').style.display = mode === 'custom' ? 'block' : 'none';
    document.getElementById('auto_list').style.display = mode === 'auto' ? 'block' : 'none';
}

function addCategoryInput() {
    const container = document.getElementById("categoryBlocks");
    const block = document.createElement("div");
    block.innerHTML = `
        <input type="text" name="categories[]" placeholder="Category" required>
        <input type="number" name="percentages[]" placeholder="Percentage %" required>
    `;
    container.appendChild(block);
}

</script>

</body>
</html>
