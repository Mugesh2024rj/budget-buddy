<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access Denied!'); window.location.href='dashboard.php';</script>"; exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Custom Income Split - Budget Buddy</title>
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
            background:linear-gradient(135deg,#fff7ed,#fff3e0 45%,#fff);
            border:1px solid rgba(230,81,0,0.18);
            box-shadow:0 10px 28px rgba(230,81,0,0.10);
        }
        .hero-banner h3{margin:0 0 6px; font-size:20px; color:#1f2937;}
        .hero-banner p{margin:0; color:#6b7280; font-size:14px; line-height:1.6;}
        .hero-art{
            width:130px; height:130px; border-radius:18px;
            display:flex; align-items:center; justify-content:center;
            background:linear-gradient(135deg,#e65100,#f57c00,#ffb74d);
            color:#fff; font-size:42px; box-shadow:inset 0 -8px 24px rgba(0,0,0,0.12);
        }
        .form-group{margin-bottom:18px;}
        .form-group label{display:block;font-weight:600;font-size:15px;color:#444;margin-bottom:6px;}
        .form-group input[type=number]{width:100%;padding:11px 14px;border-radius:8px;border:1px solid #ccc;font-size:15px;outline:none;transition:0.3s;box-sizing:border-box;}
        .form-group input[type=number]:focus{border-color:var(--subcolor);box-shadow:0 0 0 3px rgba(11,96,176,0.1);}
        .saving-toggle{display:flex;align-items:center;justify-content:space-between;background:#e8f5e9;border:1px solid #a5d6a7;border-radius:10px;padding:14px 18px;margin-bottom:20px;cursor:pointer;transition:0.2s;}
        .saving-toggle.active{background:#c8e6c9;}
        .saving-toggle-label{font-weight:600;color:#2e7d32;font-size:15px;}
        .toggle-switch{width:44px;height:24px;background:#ccc;border-radius:12px;position:relative;transition:0.3s;}
        .toggle-switch.on{background:#57C84D;}
        .toggle-switch::after{content:'';position:absolute;width:20px;height:20px;background:#fff;border-radius:50%;top:2px;left:2px;transition:0.3s;}
        .toggle-switch.on::after{left:22px;}
        .saving-info{background:#f1f8e9;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:14px;color:#33691e;display:none;}
        .saving-info span{font-weight:700;}
        .split-row{display:grid;grid-template-columns:1fr 140px 36px;gap:10px;align-items:center;margin-bottom:10px;}
        .split-row input{padding:10px 12px;border-radius:8px;border:1px solid #ccc;font-size:14px;outline:none;transition:0.3s;width:100%;box-sizing:border-box;}
        .split-row input:focus{border-color:var(--subcolor);}
        .split-row input[type=number]{text-align:right;}
        .btn-remove{background:#EA4C46;color:#fff;border:none;border-radius:6px;width:34px;height:34px;cursor:pointer;font-size:16px;display:flex;align-items:center;justify-content:center;transition:0.2s;}
        .btn-remove:hover{background:#c0392b;}
        .progress-bar-wrap{background:#e0e0e0;border-radius:20px;height:12px;margin:12px 0 4px;overflow:hidden;}
        .progress-bar{height:100%;border-radius:20px;transition:0.4s;background:linear-gradient(to right,#57C84D,#0B60B0);}
        .progress-bar.over{background:linear-gradient(to right,#EA4C46,#c0392b);}
        .percent-summary{display:flex;justify-content:space-between;font-size:13px;margin-bottom:16px;}
        .percent-summary .assigned{font-weight:700;color:#0B60B0;}
        .percent-summary .remaining{font-weight:700;color:#57C84D;}
        .percent-summary .over{color:#EA4C46;}
        .warning-msg{background:#fdecea;color:#c0392b;border:1px solid #EA4C46;border-radius:8px;padding:10px 14px;font-size:14px;font-weight:600;display:none;margin-bottom:12px;}
        .note-box{background:#fff8e1;border:1px solid #ffe082;border-radius:8px;padding:10px 14px;font-size:13px;color:#795548;margin-bottom:16px;}
        .btn-row{display:flex;gap:12px;flex-wrap:wrap;margin-top:20px;}
        .btn-add{background:linear-gradient(to left,#40A2D8,#0B60B0,#40A2D8);color:#fff;border:none;padding:10px 20px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;transition:0.2s;}
        .btn-save{background:linear-gradient(to left,#57C84D,#21851f,#57C84D);color:#fff;border:none;padding:12px 28px;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:0.2s;}
        .btn-back{background:linear-gradient(to left,#EA4C46,#aa160e,#EA4C46);color:#fff;border:none;padding:12px 28px;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:0.2s;}
        .btn-add:hover,.btn-save:hover,.btn-back:hover{opacity:0.88;transform:translateY(-1px);}
        .col-label{font-size:12px;font-weight:600;color:#888;padding:0 2px;}
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="main">
    <div class="sub_main_rounded">
        <div class="page-header">
            <i class="fa-solid fa-chart-pie" style="font-size:26px;color:#e37227"></i>
            <h2>Customized Income Split</h2>
        </div>
        <p class="page-subtitle">Enter your income and split it across categories by percentage. Remaining % is auto-saved to Savings.</p>
        <div class="hero-banner">
            <div>
                <h3>Design your monthly split with confidence</h3>
                <p>Set percentages, reserve savings automatically, and keep every allocation visually balanced before saving.</p>
            </div>
            <div class="hero-art"><i class="fa-solid fa-chart-pie"></i></div>
        </div>
        <hr>

        <form method="POST" action="save_income_split.php" onsubmit="return validateSplit()">
            <input type="hidden" name="mode" value="custom">
            <input type="hidden" name="auto_saving_enabled" id="auto_saving_enabled" value="0">

            <!-- Income Input -->
            <div class="form-group">
                <label><i class="fa-solid fa-indian-rupee-sign"></i> Total Income</label>
                <input type="number" name="income" id="income" placeholder="e.g. 50000" required min="1" oninput="updateTotal()">
            </div>

            <!-- 20% Saving Toggle -->
            <div class="saving-toggle" id="savingToggle" onclick="toggleSaving()">
                <div>
                    <div class="saving-toggle-label"><i class="fa-solid fa-piggy-bank"></i> Enable 20% Auto Saving</div>
                    <div style="font-size:12px;color:#555;margin-top:2px;">Automatically reserve 20% of income before splitting</div>
                </div>
                <div class="toggle-switch" id="toggleSwitch"></div>
            </div>
            <div class="saving-info" id="saveInfo">
                <i class="fa-solid fa-circle-info"></i>
                &nbsp;20% Reserved: <span id="savedAmount">₹0</span> &nbsp;|&nbsp; Remaining to Split: <span id="baseIncome">₹0</span>
            </div>

            <!-- Category Rows -->
            <div style="display:grid;grid-template-columns:1fr 140px 36px;gap:10px;margin-bottom:6px;">
                <span class="col-label">Category Name</span>
                <span class="col-label" style="text-align:right">Percentage (%)</span>
                <span></span>
            </div>
            <div id="categoryBlocks">
                <div class="split-row">
                    <input type="text" name="categories[]" placeholder="e.g. Food" required>
                    <input type="number" name="percentages[]" class="percent-input" placeholder="e.g. 30" min="1" max="100" required oninput="updateTotal()">
                    <button type="button" class="btn-remove" onclick="removeRow(this)" title="Remove"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>

            <button type="button" class="btn-add" onclick="addCategoryInput()">
                <i class="fa-solid fa-plus"></i> Add Category
            </button>

            <!-- Progress Bar -->
            <div style="margin-top:20px;">
                <div class="progress-bar-wrap"><div class="progress-bar" id="progressBar" style="width:0%"></div></div>
                <div class="percent-summary">
                    <span>Assigned: <span class="assigned" id="totalPercent">0</span>%</span>
                    <span>Remaining → Savings: <span class="remaining" id="remainingPercent">100</span>%</span>
                </div>
            </div>

            <div class="note-box"><i class="fa-solid fa-circle-info"></i> Any unassigned percentage will be automatically saved to <strong>Savings</strong> category.</div>
            <div class="warning-msg" id="overLimitWarning"><i class="fa-solid fa-triangle-exclamation"></i> Total percentage cannot exceed 100%!</div>

            <div class="btn-row">
                <button type="submit" class="btn-save" id="saveSplitBtn">
                    <i class="fa-solid fa-floppy-disk"></i> Save Split
                </button>
                <button type="button" onclick="window.location.href='category_list.php'" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let savingEnabled = false;

function toggleSaving() {
    savingEnabled = !savingEnabled;
    document.getElementById('toggleSwitch').classList.toggle('on', savingEnabled);
    document.getElementById('savingToggle').classList.toggle('active', savingEnabled);
    document.getElementById('saveInfo').style.display = savingEnabled ? 'block' : 'none';
    document.getElementById('auto_saving_enabled').value = savingEnabled ? '1' : '0';
    updateTotal();
}

function addCategoryInput() {
    const c = document.getElementById('categoryBlocks');
    const d = document.createElement('div');
    d.classList.add('split-row');
    d.innerHTML = `
        <input type="text" name="categories[]" placeholder="e.g. Transport" required>
        <input type="number" name="percentages[]" class="percent-input" placeholder="e.g. 20" min="1" max="100" required oninput="updateTotal()">
        <button type="button" class="btn-remove" onclick="removeRow(this)" title="Remove"><i class="fa-solid fa-xmark"></i></button>
    `;
    c.appendChild(d);
    updateTotal();
}

function removeRow(btn) {
    const rows = document.querySelectorAll('.split-row');
    if (rows.length > 1) { btn.closest('.split-row').remove(); updateTotal(); }
}

function updateTotal() {
    const income = parseFloat(document.getElementById('income').value) || 0;
    let saved = 0, base = income;
    if (savingEnabled && income > 0) { saved = income * 0.20; base = income - saved; }
    document.getElementById('savedAmount').innerText = '₹' + saved.toFixed(2);
    document.getElementById('baseIncome').innerText  = '₹' + base.toFixed(2);

    let total = 0;
    document.querySelectorAll('.percent-input').forEach(i => total += parseFloat(i.value) || 0);
    total = Math.round(total * 100) / 100;

    document.getElementById('totalPercent').innerText    = total;
    document.getElementById('remainingPercent').innerText = Math.max(0, 100 - total).toFixed(2);

    const bar = document.getElementById('progressBar');
    bar.style.width = Math.min(total, 100) + '%';
    bar.classList.toggle('over', total > 100);

    const over = document.getElementById('overLimitWarning');
    const save = document.getElementById('saveSplitBtn');
    over.style.display = total > 100 ? 'block' : 'none';
    save.style.display  = total > 100 || total < 1 ? 'none' : 'inline-flex';
}

function validateSplit() {
    const total = parseFloat(document.getElementById('totalPercent').innerText);
    if (total > 100) { alert('Total percentage cannot exceed 100%'); return false; }
    if (total < 1)   { alert('Please assign at least 1% to a category'); return false; }
    return true;
}
</script>
</body>
</html>
