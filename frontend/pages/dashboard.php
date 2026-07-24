<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }

require('../../database/config.php');

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$username       = $_SESSION['username'];
$isAdmin        = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$admin_username = 'admin';

// ── Total Expense ──
if ($isAdmin) {
    $q = mysqli_prepare($conn, "SELECT COALESCE(SUM(amount),0) FROM expense_management");
} else {
    $q = mysqli_prepare($conn, "SELECT COALESCE(SUM(amount),0) FROM expense_management WHERE username=?");
    mysqli_stmt_bind_param($q, "s", $username);
}
mysqli_stmt_execute($q);
mysqli_stmt_bind_result($q, $expense_current);
mysqli_stmt_fetch($q);
mysqli_stmt_close($q);

// ── Total Budget (always from admin) ──
$q = mysqli_prepare($conn, "SELECT COALESCE(SUM(amount),0) FROM budget_management WHERE username=?");
mysqli_stmt_bind_param($q, "s", $admin_username);
mysqli_stmt_execute($q);
mysqli_stmt_bind_result($q, $budget_current);
mysqli_stmt_fetch($q);
mysqli_stmt_close($q);

$remaining_current = $budget_current - $expense_current;
$spent_pct = $budget_current > 0 ? min(100, round(($expense_current / $budget_current) * 100, 1)) : 0;

// ── Savings (category named 'Savings' from budget) ──
$q = mysqli_prepare($conn, "SELECT COALESCE(SUM(amount),0) FROM budget_management WHERE username=? AND LOWER(category)='savings'");
mysqli_stmt_bind_param($q, "s", $admin_username);
mysqli_stmt_execute($q);
mysqli_stmt_bind_result($q, $savings_budget);
mysqli_stmt_fetch($q);
mysqli_stmt_close($q);

if ($isAdmin) {
    $q = mysqli_prepare($conn, "SELECT COALESCE(SUM(amount),0) FROM expense_management WHERE LOWER(category)='savings'");
} else {
    $q = mysqli_prepare($conn, "SELECT COALESCE(SUM(amount),0) FROM expense_management WHERE username=? AND LOWER(category)='savings'");
    mysqli_stmt_bind_param($q, "s", $username);
}
mysqli_stmt_execute($q);
mysqli_stmt_bind_result($q, $savings_spent);
mysqli_stmt_fetch($q);
mysqli_stmt_close($q);
$savings_remaining = $savings_budget - $savings_spent;

// ── Budget by category ──
$q = mysqli_prepare($conn, "SELECT c.category, SUM(b.amount) AS totalAmountBudget, c.description AS categoryDescription FROM budget_management b JOIN category_list c ON b.category=c.category WHERE b.username=? GROUP BY b.category");
mysqli_stmt_bind_param($q, "s", $admin_username);
mysqli_stmt_execute($q);
$result_budget = mysqli_stmt_get_result($q);

// ── Expense by category ──
if ($isAdmin) {
    $q = mysqli_prepare($conn, "SELECT e.category, SUM(e.amount) AS totalAmountExpense FROM expense_management e GROUP BY e.category");
    mysqli_stmt_execute($q);
} else {
    $q = mysqli_prepare($conn, "SELECT e.category, SUM(e.amount) AS totalAmountExpense FROM expense_management e WHERE e.username=? GROUP BY e.category");
    mysqli_stmt_bind_param($q, "s", $username);
    mysqli_stmt_execute($q);
}
$result_expense = mysqli_stmt_get_result($q);

// ── Remaining by category ──
if ($isAdmin) {
    $q = mysqli_prepare($conn, "SELECT b.category, (b.totalBudget - COALESCE(e.totalExpense,0)) AS remainingBudget, b.totalBudget, COALESCE(e.totalExpense,0) AS totalExpense FROM (SELECT category, SUM(amount) AS totalBudget FROM budget_management WHERE username=? GROUP BY category) b LEFT JOIN (SELECT category, SUM(amount) AS totalExpense FROM expense_management GROUP BY category) e ON b.category=e.category");
    mysqli_stmt_bind_param($q, "s", $admin_username);
} else {
    $q = mysqli_prepare($conn, "SELECT b.category, (b.totalBudget - COALESCE(e.totalExpense,0)) AS remainingBudget, b.totalBudget, COALESCE(e.totalExpense,0) AS totalExpense FROM (SELECT category, SUM(amount) AS totalBudget FROM budget_management WHERE username=? GROUP BY category) b LEFT JOIN (SELECT category, SUM(amount) AS totalExpense FROM expense_management WHERE username=? GROUP BY category) e ON b.category=e.category");
    mysqli_stmt_bind_param($q, "ss", $admin_username, $username);
}
mysqli_stmt_execute($q);
$result_remaining = mysqli_stmt_get_result($q);

// ── Recent 5 expenses ──
if ($isAdmin) {
    $q = mysqli_prepare($conn, "SELECT * FROM expense_management ORDER BY datecreated DESC LIMIT 5");
} else {
    $q = mysqli_prepare($conn, "SELECT * FROM expense_management WHERE username=? ORDER BY datecreated DESC LIMIT 5");
    mysqli_stmt_bind_param($q, "s", $username);
}
mysqli_stmt_execute($q);
$result_recent = mysqli_stmt_get_result($q);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Budget Buddy</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
  <style>
    body { background-color: #F0F2F5; }
    /* ── Welcome Banner ── */
    .welcome-banner {
      background: linear-gradient(135deg, #1565C0 0%, #1976D2 60%, #42A5F5 100%);
      border-radius: 10px; padding: 24px 30px; margin: 16px 0;
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 12px; color: #fff;
      box-shadow: 0 4px 16px rgba(21,101,192,0.25);
    }
    .welcome-banner h1 { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 0.2px; }
    .welcome-banner p  { margin: 4px 0 0; font-size: 14px; opacity: 0.9; }
    .role-badge {
      background: rgba(255,255,255,0.22); border-radius: 20px;
      padding: 6px 18px; font-size: 12px; font-weight: 700;
      letter-spacing: 0.8px; text-transform: uppercase;
      border: 1px solid rgba(255,255,255,0.35);
    }

    /* ── Summary Cards ── */
    .summary-grid {
      display: grid; grid-template-columns: repeat(3, 1fr);
      gap: 14px; margin: 0 0 16px;
    }
    .summary-card {
      border-radius: 10px; padding: 20px 22px;
      display: flex; align-items: center; gap: 16px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08); transition: 0.2s;
      border-bottom: 3px solid transparent;
    }
    .summary-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.12); }
    .summary-card .icon {
      width: 50px; height: 50px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px; flex-shrink: 0;
    }
    .summary-card .info h4 { margin: 0 0 4px; font-size: 11px; color: #6B7280; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; }
    .summary-card .info p  { margin: 0; font-size: 24px; font-weight: 800; }
    .card-budget  { background: #fff; border-bottom-color: #1565C0; }
    .card-budget  .icon { background: #E3F2FD; color: #1565C0; }
    .card-budget  .info p { color: #1565C0; }
    .card-expense { background: #fff; border-bottom-color: #C62828; }
    .card-expense .icon { background: #FFEBEE; color: #C62828; }
    .card-expense .info p { color: #C62828; }
    .card-remain  { background: #fff; border-bottom-color: #2E7D32; }
    .card-remain  .icon { background: #E8F5E9; color: #2E7D32; }
    .card-remain  .info p { color: #2E7D32; }
    .card-remain.negative { border-bottom-color: #C62828; }
    .card-remain.negative .icon { background: #FFEBEE; color: #C62828; }
    .card-remain.negative .info p { color: #C62828; }

    /* ── Spent Progress Bar ── */
    .progress-section { margin: 0 0 16px; background: #fff; border-radius: 10px; padding: 18px 22px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); border-left: 4px solid #1565C0; }
    .progress-section h4 { margin: 0 0 12px; font-size: 13px; color: #1A1F2E; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
    .prog-bar-wrap { background: #E0E4EA; border-radius: 6px; height: 12px; overflow: hidden; }
    .prog-bar { height: 100%; border-radius: 6px; transition: width 0.6s ease; }
    .prog-bar.safe { background: linear-gradient(to right, #1565C0, #42A5F5); }
    .prog-bar.warn { background: linear-gradient(to right, #E65100, #C62828); }
    .prog-labels { display: flex; justify-content: space-between; font-size: 12px; color: #6B7280; margin-top: 6px; font-weight: 500; }

    /* ── Section Title ── */
    .section-title {
      display: flex; align-items: center; gap: 10px;
      margin: 24px 0 12px; font-size: 14px; font-weight: 700;
      color: #1A1F2E; text-transform: uppercase; letter-spacing: 0.6px;
    }
    .section-title .line { flex: 1; height: 1px; background: #E0E4EA; }

    /* ── Category Cards ── */
    .cat-grid { display: flex; flex-wrap: wrap; gap: 12px; margin: 0 0 10px; }
    .cat-card {
      background: #fff; border-radius: 10px; padding: 16px 18px;
      min-width: 160px; flex: 1; max-width: 210px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.07);
      border-left: 4px solid #1565C0; transition: 0.2s; position: relative;
    }
    .cat-card:hover { transform: translateY(-2px); box-shadow: 0 5px 16px rgba(0,0,0,0.11); }
    .cat-card h4 { margin: 0 0 6px; font-size: 12px; color: #6B7280; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
    .cat-card p  { margin: 0; font-size: 20px; font-weight: 800; color: #1565C0; }
    .cat-card .cat-desc { position: absolute; top: 10px; right: 10px; font-size: 13px; color: #B0BEC5; cursor: pointer; }
    .cat-card .cat-desc:hover { color: #1565C0; }
    .cat-card.expense-card { border-left-color: #C62828; }
    .cat-card.expense-card p { color: #C62828; }
    .cat-card.remain-card { border-left-color: #2E7D32; }
    .cat-card.remain-card p  { color: #2E7D32; }
    .cat-card.remain-card.over { border-left-color: #C62828; }
    .cat-card.remain-card.over p { color: #C62828; }

    /* ── Mini progress ── */
    .mini-prog { background: #E0E4EA; border-radius: 4px; height: 5px; margin-top: 8px; overflow: hidden; }
    .mini-prog-bar { height: 100%; border-radius: 4px; }
    .mini-prog-bar.safe { background: #2E7D32; }
    .mini-prog-bar.warn { background: #C62828; }

    /* ── Savings Panel ── */
    .savings-panel { margin: 20px 0; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 16px rgba(0,0,0,0.10); }
    .savings-header {
      background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 60%, #43A047 100%);
      padding: 18px 24px; display: flex; align-items: center; gap: 14px; color: #fff;
    }
    .savings-header .sav-icon { font-size: 30px; }
    .savings-header h3 { margin: 0; font-size: 17px; font-weight: 700; }
    .savings-header p  { margin: 3px 0 0; font-size: 13px; opacity: 0.88; }
    .savings-body { background: #fff; padding: 20px 24px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; border-bottom: 1px solid #E0E4EA; }
    .sav-stat { text-align: center; }
    .sav-stat .sav-label { font-size: 11px; color: #6B7280; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 6px; }
    .sav-stat .sav-value { font-size: 22px; font-weight: 800; }
    .sav-stat .sav-value.green  { color: #2E7D32; }
    .sav-stat .sav-value.blue   { color: #1565C0; }
    .sav-stat .sav-value.orange { color: #E65100; }
    .savings-prog-wrap { padding: 16px 24px 20px; background: #fff; }
    .savings-prog-label { display: flex; justify-content: space-between; font-size: 12px; color: #6B7280; margin-bottom: 6px; font-weight: 500; }
    .savings-prog-bar-wrap { background: #E0E4EA; border-radius: 6px; height: 10px; overflow: hidden; }
    .savings-prog-bar { height: 100%; border-radius: 6px; background: linear-gradient(to right, #2E7D32, #43A047); transition: width 0.6s; }
    .savings-tip { background: #F1F8E9; border-top: 2px solid #A5D6A7; padding: 12px 24px; font-size: 13px; color: #1B5E20; display: flex; align-items: center; gap: 8px; font-weight: 500; }

    /* ── Recent Expenses ── */
    .recent-section { margin: 0 0 24px; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); overflow: hidden; border-top: 3px solid #C62828; }
    .recent-header { padding: 14px 20px; border-bottom: 1px solid #E0E4EA; display: flex; align-items: center; justify-content: space-between; background: #FAFBFC; }
    .recent-header h3 { margin: 0; font-size: 14px; font-weight: 700; color: #1A1F2E; text-transform: uppercase; letter-spacing: 0.5px; }
    .recent-header a { font-size: 13px; color: #1565C0; text-decoration: none; font-weight: 700; }
    .recent-row { display: flex; align-items: center; padding: 11px 20px; border-bottom: 1px solid #F5F6F8; gap: 14px; transition: 0.15s; }
    .recent-row:last-child { border-bottom: none; }
    .recent-row:hover { background: #EEF4FF; }
    .recent-dot { width: 8px; height: 8px; border-radius: 50%; background: #C62828; flex-shrink: 0; }
    .recent-cat { font-weight: 700; font-size: 13px; flex: 1; color: #1A1F2E; }
    .recent-desc { font-size: 13px; color: #6B7280; flex: 2; }
    .recent-amt { font-weight: 800; color: #C62828; font-size: 14px; }
    .recent-date { font-size: 11px; color: #B0BEC5; font-weight: 500; }
    .no-data { text-align: center; padding: 30px; color: #B0BEC5; font-style: italic; font-size: 14px; }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">

  <?php if (isset($_GET['split'])): ?>
  <div style="background:#d4edda;color:#155724;border:1px solid #28a745;border-radius:8px;padding:12px 16px;margin:12px 0;font-weight:600;display:flex;align-items:center;gap:10px;">
    <i class="fa-solid fa-circle-check"></i>
    <?= $_GET['split'] === 'auto' ? '✅ Income auto-split applied successfully!' : '✅ Custom split applied. Remaining % auto-saved to Savings.' ?>
  </div>
  <?php endif; ?>

  <!-- ── Welcome Banner ── -->
  <div class="welcome-banner">
    <div>
      <h1><i class="fa-solid fa-gauge"></i> Dashboard</h1>
      <p>Welcome back, <strong><?php echo htmlspecialchars($username); ?></strong> — here's your financial overview</p>
    </div>
    <span class="role-badge"><i class="fa-solid fa-<?php echo $isAdmin ? 'crown' : 'user'; ?>"></i> <?php echo $isAdmin ? 'Admin' : 'User'; ?></span>
  </div>

  <!-- ── Summary Cards ── -->
  <div class="summary-grid">
    <div class="summary-card card-budget">
      <div class="icon"><i class="fa-solid fa-wallet"></i></div>
      <div class="info">
        <h4><?php echo $isAdmin ? 'Total Budget' : 'Total Budget'; ?></h4>
        <p>₹<?php echo number_format($budget_current ?? 0, 2); ?></p>
      </div>
    </div>
    <div class="summary-card card-expense">
      <div class="icon"><i class="fa-solid fa-receipt"></i></div>
      <div class="info">
        <h4><?php echo $isAdmin ? 'Total Expenses (All)' : 'My Expenses'; ?></h4>
        <p>₹<?php echo number_format($expense_current ?? 0, 2); ?></p>
      </div>
    </div>
    <div class="summary-card card-remain <?php echo $remaining_current < 0 ? 'negative' : ''; ?>">
      <div class="icon"><i class="fa-solid fa-<?php echo $remaining_current < 0 ? 'triangle-exclamation' : 'piggy-bank'; ?>"></i></div>
      <div class="info">
        <h4>Remaining Budget</h4>
        <p>₹<?php echo number_format($remaining_current, 2); ?></p>
      </div>
    </div>
  </div>

  <!-- ── Spent Progress ── -->
  <div class="progress-section">
    <h4><i class="fa-solid fa-chart-line"></i> Budget Utilization — <?php echo $spent_pct; ?>% spent</h4>
    <div class="prog-bar-wrap">
      <div class="prog-bar <?php echo $spent_pct >= 80 ? 'warn' : 'safe'; ?>" style="width:<?php echo $spent_pct; ?>%"></div>
    </div>
    <div class="prog-labels">
      <span>₹0</span>
      <span><?php echo $spent_pct >= 80 ? '⚠️ High spending!' : '✅ On track'; ?></span>
      <span>₹<?php echo number_format($budget_current ?? 0, 2); ?></span>
    </div>
  </div>

  <!-- ── Budget by Category ── -->
  <div class="section-title">
    <i class="fa-solid fa-wallet" style="color:#0B60B0"></i>
    <?php echo $isAdmin ? 'Budget' : 'Budget'; ?> by Category
    <div class="line"></div>
  </div>
  <div class="cat-grid">
    <?php
    $has_budget = false;
    if (isset($result_budget) && mysqli_num_rows($result_budget) > 0):
        while ($row = mysqli_fetch_assoc($result_budget)):
            $has_budget = true;
    ?>
    <div class="cat-card">
      <?php if (!empty($row['categoryDescription'])): ?>
      <span class="cat-desc" title="<?php echo htmlspecialchars($row['categoryDescription']); ?>"><i class="fa-solid fa-circle-info"></i></span>
      <?php endif; ?>
      <h4><?php echo htmlspecialchars($row['category']); ?></h4>
      <p>₹<?php echo number_format($row['totalAmountBudget'], 2); ?></p>
    </div>
    <?php endwhile; endif;
    if (!$has_budget) echo '<p class="no-data"><i class="fa-solid fa-inbox"></i> No budget categories set yet</p>';
    ?>
  </div>

  <!-- ── Expenses by Category ── -->
  <div class="section-title">
    <i class="fa-solid fa-receipt" style="color:#EA4C46"></i>
    <?php echo $isAdmin ? 'Expenses by Category (All Users)' : 'My Expenses by Category'; ?>
    <div class="line"></div>
  </div>
  <div class="cat-grid">
    <?php
    $has_expense = false;
    if (isset($result_expense) && mysqli_num_rows($result_expense) > 0):
        while ($row = mysqli_fetch_assoc($result_expense)):
            $has_expense = true;
    ?>
    <div class="cat-card expense-card">
      <h4><?php echo htmlspecialchars($row['category']); ?></h4>
      <p>₹<?php echo number_format($row['totalAmountExpense'], 2); ?></p>
    </div>
    <?php endwhile; endif;
    if (!$has_expense) echo '<p class="no-data"><i class="fa-solid fa-inbox"></i> No expenses recorded yet</p>';
    ?>
  </div>

  <!-- ── Remaining by Category ── -->
  <div class="section-title">
    <i class="fa-solid fa-scale-balanced" style="color:#2e7d32"></i>
    Remaining Budget by Category
    <div class="line"></div>
  </div>
  <div class="cat-grid">
    <?php
    $has_remaining = false;
    if (isset($result_remaining) && mysqli_num_rows($result_remaining) > 0):
        while ($row = mysqli_fetch_assoc($result_remaining)):
            $has_remaining = true;
            $rem   = $row['remainingBudget'];
            $total = $row['totalBudget'];
            $spent = $row['totalExpense'];
            $pct   = $total > 0 ? min(100, round(($spent / $total) * 100)) : 0;
            $over  = $rem < 0;
    ?>
    <div class="cat-card remain-card <?php echo $over ? 'over' : ''; ?>">
      <h4><?php echo htmlspecialchars($row['category']); ?></h4>
      <p>₹<?php echo number_format($rem, 2); ?></p>
      <div class="mini-prog">
        <div class="mini-prog-bar <?php echo $over ? 'warn' : 'safe'; ?>" style="width:<?php echo $pct; ?>%"></div>
      </div>
      <div style="font-size:11px;color:#aaa;margin-top:3px;"><?php echo $pct; ?>% used</div>
    </div>
    <?php endwhile; endif;
    if (!$has_remaining) echo '<p class="no-data"><i class="fa-solid fa-inbox"></i> No data available</p>';
    ?>
  </div>

  <!-- ── Savings Panel ── -->
  <div class="savings-panel">
    <div class="savings-header">
      <div class="sav-icon">🐖</div>
      <div>
        <h3>Savings Overview</h3>
        <p>Track your dedicated savings category at a glance</p>
      </div>
    </div>
    <div class="savings-body">
      <div class="sav-stat">
        <div class="sav-label">Savings Budget</div>
        <div class="sav-value blue">₹<?php echo number_format($savings_budget, 2); ?></div>
      </div>
      <div class="sav-stat">
        <div class="sav-label">Savings Used</div>
        <div class="sav-value orange">₹<?php echo number_format($savings_spent, 2); ?></div>
      </div>
      <div class="sav-stat">
        <div class="sav-label">Savings Remaining</div>
        <div class="sav-value <?php echo $savings_remaining < 0 ? 'orange' : 'green'; ?>">
          ₹<?php echo number_format($savings_remaining, 2); ?>
        </div>
      </div>
    </div>
    <?php if ($savings_budget > 0): $sav_pct = min(100, round(($savings_remaining / $savings_budget) * 100)); ?>
    <div class="savings-prog-wrap">
      <div class="savings-prog-label">
        <span>Saved so far</span>
        <span><?php echo $sav_pct; ?>% intact</span>
      </div>
      <div class="savings-prog-bar-wrap">
        <div class="savings-prog-bar" style="width:<?php echo $sav_pct; ?>%"></div>
      </div>
    </div>
    <?php endif; ?>
    <div class="savings-tip">
      <i class="fa-solid fa-lightbulb"></i>
      <?php if ($savings_budget == 0): ?>
        No savings category found. Use <strong>Customized Income Split</strong> to auto-allocate savings.
      <?php elseif ($savings_remaining < 0): ?>
        ⚠️ You've exceeded your savings budget! Consider reducing expenses.
      <?php elseif ($sav_pct >= 80): ?>
        Great job! Your savings are well protected. Keep it up! 🎉
      <?php else: ?>
        You've used some savings. Try to keep at least 80% of your savings intact.
      <?php endif; ?>
    </div>
  </div>

  <!-- ── Recent Expenses ── -->
  <div class="recent-section">
    <div class="recent-header">
      <h3><i class="fa-solid fa-clock-rotate-left" style="color:#EA4C46"></i> Recent Expenses</h3>
      <a href="expense_management.php">View All →</a>
    </div>
    <?php if (mysqli_num_rows($result_recent) > 0): while ($row = mysqli_fetch_assoc($result_recent)): ?>
    <div class="recent-row">
      <div class="recent-dot"></div>
      <div class="recent-cat"><?php echo htmlspecialchars($row['category']); ?></div>
      <div class="recent-desc"><?php echo htmlspecialchars($row['description']) ?: '—'; ?></div>
      <div class="recent-amt">₹<?php echo number_format($row['amount'], 2); ?></div>
      <div class="recent-date"><?php echo $row['datecreated']; ?></div>
    </div>
    <?php endwhile; else: ?>
    <div class="no-data"><i class="fa-solid fa-inbox"></i> No recent expenses</div>
    <?php endif; ?>
  </div>

</div>
</body>
</html>
