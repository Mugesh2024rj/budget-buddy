<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('❌ Access Denied! Only Admin can access this page.'); window.location.href='dashboard.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Custom Income Split</title>
    <style>
        .warning {
            color: red;
            font-weight: bold;
            display: none;
        }
        .category-block {
            margin-bottom: 10px;
        }
        #saveBtn {
            float: right;
            background: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 5px;
        }
        #saveInfo {
            font-weight: bold;
            margin-bottom: 10px;
            color: #007bff;
        }
        #saveSplitBtn {
            display: none;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class='main'>
    <div class='sub_main_rounded'>
        <h2 style="display:flex; justify-content:space-between; align-items:center;">
            Custom Income Split
            <button id="saveBtn" onclick="toggleSaving()">Enable 20% Saving</button>
        </h2>
        <form method="POST" action="save_income_split.php" onsubmit="return validateSplit();">
            <input type="hidden" name="mode" value="custom">
            <input type="hidden" name="auto_saving_enabled" id="auto_saving_enabled" value="0">

            <label>Total Income:</label>
            <input type="number" name="income" id="income" required oninput="updateTotal()" class='standard_form'><br><br>

            <div id="saveInfo" style="display:none;">
                <p>20% Saved: ₹<span id="savedAmount">0</span></p>
                <p>Budget Split Base: ₹<span id="baseIncome">0</span></p>
            </div>

            <div id="categoryBlocks">
                <div class="category-block">
                    <label>Category:</label>
                    <input type="text" name="categories[]" required class='standard_form'>
                    <label>Percentage:</label>
                    <input type="number" name="percentages[]" class="percent-input" required oninput="updateTotal()" class='standard_form'>
                </div>
            </div>

            <button type="button" id="addCategoryBtn" onclick="addCategoryInput()" class='standard_button filter_button'>+ Add Category</button><br><br>

            <p><strong>Total Assigned:</strong> <span id="totalPercent">0</span>%</p>
            <p><strong>NOTE: remaining % of income is stored as savings</strong></p>
            <p class="warning" id="overLimitWarning">❌ Total percentage cannot exceed 100%!</p>
            <p class="warning" id="underLimitWarning">❌ You must allocate at least 1% to save!</p>

            <input type="submit" value="Save Split" id="saveSplitBtn" class="standard_button save_button">
            <a href="category_list.php"><button type="button" class='standard_button cancel_button'>Back</button></a>
        </form>
    </div>
</div>

<script>
let savingEnabled = false;

function toggleSaving() {
    savingEnabled = !savingEnabled;
    document.getElementById("saveInfo").style.display = savingEnabled ? "block" : "none";
    document.getElementById("saveBtn").innerText = savingEnabled ? "Disable Saving" : "Enable 20% Saving";
    document.getElementById("auto_saving_enabled").value = savingEnabled ? "1" : "0";
    updateTotal();
}

function addCategoryInput() {
    const container = document.getElementById("categoryBlocks");
    const block = document.createElement("div");
    block.classList.add("category-block");
    block.innerHTML = `
        <label>Category:</label>
        <input type="text" name="categories[]" required class='standard_form'>
        <label>Percentage:</label>
        <input type="number" name="percentages[]" class="percent-input" required oninput="updateTotal()" class='standard_form'>
    `;
    container.appendChild(block);
    updateTotal();
}

function updateTotal() {
    const income = parseFloat(document.getElementById("income").value) || 0;
    let base = income;
    let saved = 0;

    if (savingEnabled && income > 0) {
        saved = income * 0.20;
        base = income - saved;
    }

    document.getElementById("savedAmount").innerText = saved.toFixed(2);
    document.getElementById("baseIncome").innerText = base.toFixed(2);

    let total = 0;
    const inputs = document.querySelectorAll(".percent-input");
    inputs.forEach(input => {
        total += parseFloat(input.value) || 0;
    });

    document.getElementById("totalPercent").innerText = total.toFixed(2);

    const overWarning = document.getElementById("overLimitWarning");
    const underWarning = document.getElementById("underLimitWarning");
    const addBtn = document.getElementById("addCategoryBtn");
    const saveBtn = document.getElementById("saveSplitBtn");

    if (total > 100) {
        overWarning.style.display = "block";
        saveBtn.style.display = "none";
        addBtn.style.display = "none";
    } else {
        overWarning.style.display = "none";
        addBtn.style.display = "inline-block";

        if (total < 1) {
            underWarning.style.display = "block";
            saveBtn.style.display = "none";
        } else {
            underWarning.style.display = "none";
            saveBtn.style.display = "inline-block";
        }
    }
}

function validateSplit() {
    const total = parseFloat(document.getElementById("totalPercent").innerText);
    if (total > 100) {
        alert("❌ Cannot submit. Total exceeds 100%");
        return false;
    }
    return true;
}
</script>

</body>
</html>
