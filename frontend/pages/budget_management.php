<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access Denied!'); window.location.href='dashboard.php';</script>"; exit();
}
require('../../database/config.php');
$query = mysqli_prepare($conn, "SELECT * FROM budget_management");
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Budget Management - Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <script src="../assets/js/script.js"></script>
    <style>
        .action-btns{display:flex;gap:8px;}
        .btn-icon{border:none;cursor:pointer;border-radius:6px;padding:7px 12px;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:5px;transition:0.2s;color:#fff;}
        .btn-edit{background:#0B60B0;} .btn-delete{background:#EA4C46;}
        .btn-icon:hover{opacity:0.85;transform:translateY(-1px);}
        .amount-cell{font-weight:700;color:#0B60B0;}
        .section-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;}
        .section-header h2{margin:0;}
        .search-inline{padding:9px 14px;border-radius:6px;border:1px solid #ccc;font-size:15px;width:260px;outline:none;transition:0.3s;}
        .search-inline:focus{border-color:var(--subcolor);}
        .standard_table tbody tr:hover{background:#eaf4ff !important;}
        .empty-row td{text-align:center;color:#aaa;padding:30px;font-style:italic;}
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <?php if (isset($_GET['created'])): ?>
        <div style="background:#d4edda;color:#155724;border:1px solid #28a745;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-weight:600;display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-circle-check"></i> Budget added successfully!</div>
        <?php elseif (isset($_GET['updated'])): ?>
        <div style="background:#d4edda;color:#155724;border:1px solid #28a745;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-weight:600;display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-circle-check"></i> Budget updated successfully!</div>
        <?php endif; ?>
        <div class="section-header">
            <h2><i class="fa-solid fa-wallet" style="color:var(--subcolor)"></i> Budget Management</h2>
            <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <input type="text" class="search-inline" id="searchBox" onkeyup="searchTable()" placeholder="🔍 Search...">
                <button onclick="window.location.href='add_new_budget.php'" class="standard_button add_button" style="min-width:unset;padding:10px 18px;">
                    <i class="fa-solid fa-plus"></i> Add New
                </button>
            </div>
        </div>
        <hr>
        <table class="standard_table" id="mainTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th><i class="fa-solid fa-calendar"></i> Date</th>
                    <th><i class="fa-solid fa-tag"></i> Category</th>
                    <th><i class="fa-solid fa-indian-rupee-sign"></i> Amount</th>
                    <th><i class="fa-solid fa-align-left"></i> Description</th>
                    <th><i class="fa-solid fa-sliders"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php $srn = 0; if (mysqli_num_rows($result) > 0): while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo ++$srn; ?></td>
                <td><?php echo $row['datecreated']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['category']); ?></strong></td>
                <td class="amount-cell">₹<?php echo number_format($row['amount'], 2); ?></td>
                <td style="color:#555;"><?php echo htmlspecialchars($row['description']) ?: '<em style="color:#bbb">—</em>'; ?></td>
                <td>
                    <div class="action-btns">
                        <button class="btn-icon btn-edit" onclick="window.location.href='update_budget.php?id=<?php echo $row['id']; ?>'">
                            <i class="fa-solid fa-pen"></i> Edit
                        </button>
                        <button class="btn-icon btn-delete" onclick="confirmDelete('budget', <?php echo $row['id']; ?>)">
                            <i class="fa-solid fa-trash"></i> Delete
                        </button>
                    </div>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr class="empty-row"><td colspan="6"><i class="fa-solid fa-inbox"></i> No budget records found</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script>
function searchTable() {
    const f = document.getElementById('searchBox').value.toUpperCase();
    document.querySelectorAll('#mainTable tbody tr').forEach(r => {
        r.style.display = (r.textContent || r.innerText).toUpperCase().includes(f) ? '' : 'none';
    });
}
function confirmDelete(type, id) {
    if (confirm('Are you sure you want to delete this record?')) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'delete_budget.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() { if (xhr.readyState === 4) window.location.reload(); };
        xhr.send('id=' + id);
    }
}
</script>
</body>
</html>
