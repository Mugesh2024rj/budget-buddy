<?php
session_start();
require('config.php');
$username = $_SESSION['username'] ?? 'admin';
$result = mysqli_query($conn, "SELECT DISTINCT template_name, created_at FROM income_split_templates WHERE admin_username = '$username' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Automate Income Split</title>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <h2>Automate from Previous Splits</h2>
        <form action="save_income_split.php" method="POST" class='standard_form'>
            <input type="hidden" name="mode" value="auto">
            <label>Total Income:</label>
            <input type="number" name="income" required class='standard_form'><br><br>

            <label>Select Template:</label>
            <select name="template_name" required>
                <option value="">--Select Template--</option>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <option value="<?= $row['template_name'] ?>">
                        <?= $row['template_name'] ?> - <?= $row['created_at'] ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>
            <button type="submit" class="standard_button save_button">Apply Template</button>
            <button onclick="window.location.href='category_list.php'" type="button" class='standard_button cancel_button'>Back</button>
        </form>
    </div>
</div>
</body>
</html>
