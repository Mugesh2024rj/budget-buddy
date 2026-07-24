<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access Denied!'); window.location.href='dashboard.php';</script>"; exit();
}
require('../../database/config.php');
$username = $_SESSION['username'] ?? 'admin';
$result = mysqli_query($conn, "SELECT DISTINCT template_name, created_at FROM income_split_templates WHERE admin_username = '$username' ORDER BY created_at DESC");
$templates = [];
while ($row = mysqli_fetch_assoc($result)) $templates[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Automate Income Split - Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <script src="../assets/js/script.js"></script>
    <style>
        .page-header{display:flex;align-items:center;gap:12px;margin-bottom:6px;}
        .page-header h2{margin:0;}
        .page-subtitle{color:#888;font-size:14px;margin-bottom:24px;}
        .hero-banner{
            display:grid; grid-template-columns: 1fr auto; gap:18px; align-items:center;
            padding:20px; border-radius:16px; margin-bottom:22px;
            background:linear-gradient(135deg,#e8f5e9,#f2fbf2 50%,#fff);
            border:1px solid rgba(46,125,50,0.18);
            box-shadow:0 10px 28px rgba(46,125,50,0.10);
        }
        .hero-banner h3{margin:0 0 6px; font-size:20px; color:#1f2937;}
        .hero-banner p{margin:0; color:#6b7280; font-size:14px; line-height:1.6;}
        .hero-art{
            width:130px; height:130px; border-radius:18px;
            display:flex; align-items:center; justify-content:center;
            background:linear-gradient(135deg,#1b5e20,#2e7d32,#66bb6a);
            color:#fff; font-size:42px; box-shadow:inset 0 -8px 24px rgba(0,0,0,0.12);
        }
        .form-card{background:#f8f9fa;border-radius:10px;padding:24px;border:1px solid #e0e0e0;max-width:560px;}
        .form-group{margin-bottom:20px;}
        .form-group label{display:block;font-weight:600;font-size:15px;color:#444;margin-bottom:6px;}
        .form-group input,.form-group select{width:100%;padding:11px 14px;border-radius:8px;border:1px solid #ccc;font-size:15px;outline:none;transition:0.3s;box-sizing:border-box;}
        .form-group input:focus,.form-group select:focus{border-color:var(--subcolor);box-shadow:0 0 0 3px rgba(11,96,176,0.1);}
        .template-card{background:#fff;border:1px solid #e0e0e0;border-radius:8px;padding:14px 16px;margin-bottom:10px;cursor:pointer;transition:0.2s;display:flex;align-items:center;gap:12px;}
        .template-card:hover,.template-card.selected{border-color:var(--subcolor);background:#eaf4ff;}
        .template-card input[type=radio]{accent-color:var(--subcolor);width:18px;height:18px;}
        .template-info strong{display:block;font-size:15px;}
        .template-info span{font-size:12px;color:#888;}
        .btn-row{display:flex;gap:12px;margin-top:24px;flex-wrap:wrap;}
        .btn-apply{background:linear-gradient(to left,#57C84D,#21851f,#57C84D);color:#fff;border:none;padding:12px 28px;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:0.2s;}
        .btn-back{background:linear-gradient(to left,#EA4C46,#aa160e,#EA4C46);color:#fff;border:none;padding:12px 28px;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:0.2s;}
        .btn-apply:hover,.btn-back:hover{opacity:0.88;transform:translateY(-1px);}
        .no-templates{text-align:center;padding:30px;color:#aaa;font-style:italic;}
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <div class="page-header">
            <i class="fa-solid fa-bolt" style="font-size:26px;color:#57C84D"></i>
            <h2>Automate from Previous Splits</h2>
        </div>
        <p class="page-subtitle">Select a saved template and enter your income to auto-distribute your budget instantly.</p>
        <div class="hero-banner">
            <div>
                <h3>Reuse your best budget flow in one click</h3>
                <p>Pick a saved distribution template, add this month’s income, and apply the setup instantly with less effort.</p>
            </div>
            <div class="hero-art"><i class="fa-solid fa-bolt"></i></div>
        </div>
        <hr>

        <form action="save_income_split.php" method="POST">
            <input type="hidden" name="mode" value="auto">
            <div class="form-card">
                <div class="form-group">
                    <label><i class="fa-solid fa-indian-rupee-sign"></i> Total Income</label>
                    <input type="number" name="income" placeholder="e.g. 50000" required min="1">
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-layer-group"></i> Select Template</label>
                    <?php if (count($templates) > 0): ?>
                    <div id="templateList">
                        <?php foreach ($templates as $t): ?>
                        <label class="template-card" onclick="this.classList.toggle('selected')">
                            <input type="radio" name="template_name" value="<?php echo htmlspecialchars($t['template_name']); ?>" required>
                            <div class="template-info">
                                <strong><?php echo htmlspecialchars($t['template_name']); ?></strong>
                                <span><i class="fa-solid fa-clock"></i> Saved on <?php echo $t['created_at']; ?></span>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="no-templates">
                        <i class="fa-solid fa-folder-open" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                        No saved templates yet. Use <strong>Customized Mode</strong> first to create one.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="btn-row">
                <button type="submit" class="btn-apply" <?php echo count($templates) === 0 ? 'disabled' : ''; ?>>
                    <i class="fa-solid fa-bolt"></i> Apply Template
                </button>
                <button type="button" onclick="window.location.href='category_list.php'" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
