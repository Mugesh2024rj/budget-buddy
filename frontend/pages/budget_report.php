<?php
session_start();
require('../../database/config.php');
if (!isset($_SESSION['username'])) { header('Location: index.php'); exit(); }
$rows = []; $datestart = $dateend = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filter'])) {
    $datestart = $_POST['datestart'] ?? '';
    $dateend   = $_POST['dateend']   ?? '';
    if (!empty($datestart) && !empty($dateend)) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM budget_management WHERE datecreated BETWEEN ? AND ? ORDER BY datecreated DESC");
        mysqli_stmt_bind_param($stmt, "ss", $datestart, $dateend);
        mysqli_stmt_execute($stmt);
        $rows = mysqli_stmt_get_result($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Budget Report - Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <script src="../assets/js/script.js"></script>
    <style>
        .report-filter-card{background:#f8f9fa;border-radius:10px;padding:20px;margin-bottom:20px;border:1px solid #e0e0e0;}
        .filter-row{display:flex;gap:20px;align-items:flex-end;flex-wrap:wrap;}
        .filter-group{display:flex;flex-direction:column;gap:6px;}
        .filter-group label{font-weight:600;font-size:14px;color:#555;}
        .filter-group input[type=date]{padding:9px 12px;border-radius:6px;border:1px solid #ccc;font-size:15px;outline:none;transition:0.3s;}
        .filter-group input[type=date]:focus{border-color:var(--subcolor);}
        .btn-filter{background:linear-gradient(to left,#e37227,#c04900,#e37227);color:#fff;border:none;padding:10px 22px;border-radius:6px;font-size:15px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:0.2s;}
        .btn-print{background:linear-gradient(to left,#696969,#393939,#696969);color:#fff;border:none;padding:10px 22px;border-radius:6px;font-size:15px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:0.2s;}
        .btn-filter:hover,.btn-print:hover{opacity:0.88;transform:translateY(-1px);}
        .date-range-label{font-size:13px;color:#888;text-align:right;margin-bottom:8px;}
        .amount-cell{font-weight:700;color:#0B60B0;}
        .standard_table tbody tr:hover{background:#eaf4ff !important;}
        .empty-row td{text-align:center;color:#aaa;padding:30px;font-style:italic;}
        .search-inline{padding:9px 14px;border-radius:6px;border:1px solid #ccc;font-size:15px;width:260px;outline:none;transition:0.3s;}
        .search-inline:focus{border-color:var(--subcolor);}
        .section-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;}
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <div class="section-header">
            <h2><i class="fa-solid fa-sack-dollar" style="color:var(--subcolor)"></i> Budget Report</h2>
        </div>
        <hr>
        <div class="report-filter-card">
            <form method="POST">
                <div class="filter-row">
                    <div class="filter-group">
                        <label><i class="fa-solid fa-calendar-day"></i> Date Start</label>
                        <input type="date" name="datestart" value="<?php echo $datestart; ?>">
                    </div>
                    <div class="filter-group">
                        <label><i class="fa-solid fa-calendar-day"></i> Date End</label>
                        <input type="date" name="dateend" value="<?php echo $dateend; ?>">
                    </div>
                    <button type="submit" name="filter" class="btn-filter"><i class="fa-solid fa-filter"></i> Filter</button>
                    <button type="button" onclick="printTable('printable')" class="btn-print"><i class="fa-solid fa-print"></i> Print</button>
                </div>
            </form>
        </div>

        <div id="printable">
            <h3 style="text-align:center;margin:0">Budget and Expense Tracker System</h3>
            <h3 style="text-align:center;margin:4px 0 12px">Budget Report</h3>
            <?php if ($datestart && $dateend): ?>
            <p class="date-range-label"><i class="fa-solid fa-calendar-range"></i> From: <strong><?php echo $datestart; ?></strong> &nbsp;→&nbsp; To: <strong><?php echo $dateend; ?></strong></p>
            <?php endif; ?>

            <?php if ($rows): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:10px;">
                <span style="font-size:13px;color:#888;"><?php echo mysqli_num_rows($rows); ?> record(s) found</span>
                <input type="text" class="search-inline" id="searchBox" onkeyup="searchTable()" placeholder="🔍 Search results...">
            </div>
            <?php endif; ?>

            <table class="standard_table" id="mainTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th><i class="fa-solid fa-calendar"></i> Date</th>
                        <th><i class="fa-solid fa-tag"></i> Category</th>
                        <th><i class="fa-solid fa-indian-rupee-sign"></i> Amount</th>
                        <th><i class="fa-solid fa-align-left"></i> Description</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $total = 0; $srn = 0;
                if ($rows && mysqli_num_rows($rows) > 0):
                    while ($row = mysqli_fetch_assoc($rows)):
                        $total += $row['amount'];
                ?>
                <tr>
                    <td><?php echo ++$srn; ?></td>
                    <td><?php echo $row['datecreated']; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['category']); ?></strong></td>
                    <td class="amount-cell">₹<?php echo number_format($row['amount'], 2); ?></td>
                    <td style="color:#555;"><?php echo htmlspecialchars($row['description']) ?: '<em style="color:#bbb">—</em>'; ?></td>
                </tr>
                <?php endwhile; ?>
                <tr style="background:#e8f4fd;font-weight:700;">
                    <td colspan="3" style="text-align:right;">Total</td>
                    <td class="amount-cell">₹<?php echo number_format($total, 2); ?></td>
                    <td></td>
                </tr>
                <?php elseif ($rows !== []): ?>
                <tr class="empty-row"><td colspan="5"><i class="fa-solid fa-inbox"></i> No records found for selected date range</td></tr>
                <?php else: ?>
                <tr class="empty-row"><td colspan="5"><i class="fa-solid fa-filter"></i> Select a date range and click Filter</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
function searchTable() {
    const f = document.getElementById('searchBox').value.toUpperCase();
    document.querySelectorAll('#mainTable tbody tr').forEach(r => {
        r.style.display = (r.textContent || r.innerText).toUpperCase().includes(f) ? '' : 'none';
    });
}
function printTable(id) {
    const w = window.open('', '_blank', 'width=1000,height=600');
    w.document.write('<html><head><title>Budget Report</title><link rel="stylesheet" href="../assets/css/styles.css"></head><body>');
    w.document.write(document.getElementById(id).innerHTML);
    w.document.write('</body></html>');
    w.document.close(); w.print();
}
</script>
</body>
</html>
