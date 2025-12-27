<?php
session_start();
require('config.php');

$username = $_SESSION['username'] ?? 'admin';

// Fetch all available categories for the dropdown
$categories = [];
$catQuery = mysqli_query($conn, "SELECT DISTINCT category FROM category_list WHERE status = 1");
while ($row = mysqli_fetch_assoc($catQuery)) {
    $categories[] = $row['category'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST["category"];
    $amount = floatval(str_replace(',', '', $_POST["amount"]));
    $description = $_POST["description"];
    $datecreated = date("Y-m-d H:i:s");

    // Fetch total budget from admin
    $admin_username = 'admin';
    $budgetQuery = mysqli_prepare($conn, "SELECT SUM(amount) FROM budget_management WHERE category = ? AND username = ?");
    mysqli_stmt_bind_param($budgetQuery, "ss", $category, $admin_username);
    mysqli_stmt_execute($budgetQuery);
    mysqli_stmt_bind_result($budgetQuery, $total_budget);
    mysqli_stmt_fetch($budgetQuery);
    mysqli_stmt_close($budgetQuery);

    // Fetch total expense from current user
    $expenseQuery = mysqli_prepare($conn, "SELECT SUM(amount) FROM expense_management WHERE category = ? AND username = ?");
    mysqli_stmt_bind_param($expenseQuery, "ss", $category, $username);
    mysqli_stmt_execute($expenseQuery);
    mysqli_stmt_bind_result($expenseQuery, $total_expense);
    mysqli_stmt_fetch($expenseQuery);
    mysqli_stmt_close($expenseQuery);

    $total_budget = $total_budget ?: 0;
    $total_expense = $total_expense ?: 0;
    $remaining_budget = $total_budget - $total_expense;

    // Validate and Insert
    if ($amount > 0 && $category != "") {
        $stmt = mysqli_prepare($conn, "INSERT INTO expense_management (category, description, amount, datecreated, username) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $category, $description, $amount, $datecreated, $username);
        if (mysqli_stmt_execute($stmt)) {
            if ($amount > $remaining_budget) {
                $warning = urlencode("⚠️ Warning: Expense ₹$amount exceeds remaining budget ₹$remaining_budget for '$category'");
                header("Location: expense_management.php?warning=$warning");
            } else {
                header("Location: expense_management.php?success=1");
            }
            exit;
        } else {
            echo "<script>alert('❌ Failed to add expense.'); window.location.href = 'expense_management.php';</script>";
        }
    } else {
        echo "<script>alert('❌ Please fill in all fields correctly.'); window.location.href = 'expense_management.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Budget Buddy</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class='main'>
<div class='sub_main_rounded'>
    <h2>Add New Expense</h2>
    <hr>
    <form method="POST" class='standard_form'>
        <label for="category">Category:</label><br>
        <select id="category" name="category" required>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="amount">Amount:</label><br>
        <textarea id="amount" name="amount"></textarea><br><br>

            <!--
        <label for="amount">Amount</label><br>
        <textarea id="amount" name="amount" oninput="formatNumber(this)"></textarea><br><br>
 -->

        <label for="description">Description:</label><br>
        <textarea name="description" rows="3" cols="30" required></textarea><br><br>

        <div class='save_and_cancel'>
            <button type="submit" class="standard_button save_button"><i class="fa-solid fa-upload"></i>Save</button>
            <button type="button" onclick="window.location.href = 'expense_management.php'" class='standard_button cancel_button'><i class="fa-solid fa-xmark"></i>Cancel</button>
        </div>
    </form>
</div>
</div>
</body>
</html>



