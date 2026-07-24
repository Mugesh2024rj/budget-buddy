<?php
session_start();
require('../../database/config.php');

$username = $_SESSION['username'] ?? 'admin';

// Fetch all available categories for the dropdown
$categories = [];
$catQuery = mysqli_query($conn, "SELECT DISTINCT category FROM category_list WHERE status = 1 ORDER BY category ASC");
while ($row = mysqli_fetch_assoc($catQuery)) {
    $categories[] = $row['category'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category    = ucfirst(strtolower(trim($_POST["category"])));
    $amount      = floatval(str_replace(',', '', $_POST["amount"]));
    $description = $_POST["description"];
    $datecreated = date("Y-m-d H:i:s");

    $admin_username = 'admin';
    $budgetQuery = mysqli_prepare($conn, "SELECT SUM(amount) FROM budget_management WHERE LOWER(category) = LOWER(?) AND username = ?");
    mysqli_stmt_bind_param($budgetQuery, "ss", $category, $admin_username);
    mysqli_stmt_execute($budgetQuery);
    mysqli_stmt_bind_result($budgetQuery, $total_budget);
    mysqli_stmt_fetch($budgetQuery);
    mysqli_stmt_close($budgetQuery);

    $expenseQuery = mysqli_prepare($conn, "SELECT SUM(amount) FROM expense_management WHERE LOWER(category) = LOWER(?) AND username = ?");
    mysqli_stmt_bind_param($expenseQuery, "ss", $category, $username);
    mysqli_stmt_execute($expenseQuery);
    mysqli_stmt_bind_result($expenseQuery, $total_expense);
    mysqli_stmt_fetch($expenseQuery);
    mysqli_stmt_close($expenseQuery);

    $total_budget     = $total_budget ?: 0;
    $total_expense    = $total_expense ?: 0;
    $remaining_budget = $total_budget - $total_expense;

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

// Budget + spent data for live indicator
$bdata = [];
$bq = mysqli_query($conn, "SELECT LOWER(category) as cat, SUM(amount) as total FROM budget_management WHERE username='admin' GROUP BY LOWER(category)");
while ($r = mysqli_fetch_assoc($bq)) $bdata[$r['cat']] = floatval($r['total']);

$edata = [];
$eq = mysqli_query($conn, "SELECT LOWER(category) as cat, SUM(amount) as total FROM expense_management WHERE username='" . mysqli_real_escape_string($conn, $username) . "' GROUP BY LOWER(category)");
while ($r = mysqli_fetch_assoc($eq)) $edata[$r['cat']] = floatval($r['total']);

$combined = [];
foreach ($bdata as $cat => $budget) {
    $combined[$cat] = ['budget' => $budget, 'spent' => $edata[$cat] ?? 0];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Expense - Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <style>
        .form-wrap { max-width: 560px; }
        .page-header { display:flex; align-items:center; gap:12px; margin-bottom:4px; }
        .page-header h2 { margin:0; font-size:20px; }
        .page-subtitle { color:var(--text-muted); font-size:13px; margin-bottom:20px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.7px; margin-bottom:6px; }
        .form-group select,
        .form-group input[type=number],
        .form-group textarea { width:100%; box-sizing:border-box; }
        .form-group textarea { resize:vertical; min-height:80px; }
        .budget-indicator { background:#F0F2F5; border-radius:8px; padding:14px 16px; margin-bottom:16px; display:none; }
        .bi-row { display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px; color:var(--text-muted); font-weight:500; }
        .bi-row span:last-child { font-weight:700; color:var(--text-main); }
        .bi-bar-wrap { background:#E0E4EA; border-radius:6px; height:8px; overflow:hidden; margin-top:8px; }
        .bi-bar { height:100%; border-radius:6px; transition:width 0.4s; background:linear-gradient(to right,#1565C0,#42A5F5); }
        .bi-bar.warn { background:linear-gradient(to right,#E65100,#C62828); }
        .over-warning { background:#FFEBEE; border:1px solid #EF9A9A; border-radius:8px; padding:10px 14px; font-size:13px; color:#C62828; font-weight:600; display:none; margin-bottom:14px; }
        .btn-row { display:flex; gap:12px; margin-top:24px; flex-wrap:wrap; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <div class="form-wrap">
            <div class="page-header">
                <i class="fa-solid fa-receipt" style="font-size:22px;color:#C62828"></i>
                <h2>Add New Expense</h2>
            </div>
            <p class="page-subtitle">Record a new expense against your budget categories.</p>
            <hr>

            <form method="POST" class="standard_form" onsubmit="return validateForm()">

                <div class="form-group">
                    <label for="category"><i class="fa-solid fa-tag"></i> Category</label>
                    <select id="category" name="category" required onchange="updateIndicator()">
                        <option value="">— Select a category —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="amount"><i class="fa-solid fa-indian-rupee-sign"></i> Amount</label>
                    <input type="number" id="amount" name="amount" placeholder="e.g. 500" min="1" step="0.01" required oninput="updateIndicator()">
                </div>

                <div class="budget-indicator" id="budgetIndicator">
                    <div class="bi-row"><span>Total Budget</span><span id="biTotal">₹0</span></div>
                    <div class="bi-row"><span>Already Spent</span><span id="biSpent">₹0</span></div>
                    <div class="bi-row"><span>Remaining</span><span id="biRemaining">₹0</span></div>
                    <div class="bi-bar-wrap"><div class="bi-bar" id="biBar" style="width:0%"></div></div>
                </div>

                <div class="over-warning" id="overWarning">
                    <i class="fa-solid fa-triangle-exclamation"></i> This amount exceeds the remaining budget for this category!
                </div>

                <div class="form-group">
                    <label for="description"><i class="fa-solid fa-align-left"></i> Description <span style="font-weight:400;text-transform:none;letter-spacing:0">(optional)</span></label>
                    <textarea id="description" name="description" placeholder="What was this expense for?"></textarea>
                </div>

                <div class="btn-row">
                    <button type="submit" class="standard_button save_button">
                        <i class="fa-solid fa-floppy-disk"></i> Save Expense
                    </button>
                    <button type="button" onclick="window.location.href='expense_management.php'" class="standard_button cancel_button">
                        <i class="fa-solid fa-xmark"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const budgetData = <?= json_encode($combined) ?>;

function updateIndicator() {
    const cat  = document.getElementById('category').value.toLowerCase();
    const amt  = parseFloat(document.getElementById('amount').value) || 0;
    const ind  = document.getElementById('budgetIndicator');
    const warn = document.getElementById('overWarning');

    if (!cat || !budgetData[cat]) { ind.style.display = 'none'; warn.style.display = 'none'; return; }

    const budget    = budgetData[cat].budget;
    const spent     = budgetData[cat].spent;
    const remaining = budget - spent;
    const usedPct   = budget > 0 ? Math.min(100, Math.round(((spent + amt) / budget) * 100)) : 0;
    const over      = amt > remaining;

    const fmt = v => '₹' + v.toLocaleString('en-IN', {minimumFractionDigits:2});
    document.getElementById('biTotal').textContent     = fmt(budget);
    document.getElementById('biSpent').textContent     = fmt(spent);
    document.getElementById('biRemaining').textContent = fmt(remaining);

    const bar = document.getElementById('biBar');
    bar.style.width = usedPct + '%';
    bar.className   = 'bi-bar' + (over ? ' warn' : '');

    ind.style.display  = 'block';
    warn.style.display = over ? 'block' : 'none';
}

function validateForm() {
    const cat = document.getElementById('category').value;
    const amt = parseFloat(document.getElementById('amount').value);
    if (!cat)        { alert('Please select a category.'); return false; }
    if (!amt || amt <= 0) { alert('Please enter a valid amount.'); return false; }
    return true;
}
</script>
</body>
</html>
