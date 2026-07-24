<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access Denied! Only Admin can access this page.'); window.location.href='dashboard.php';</script>";
    exit();
}
require('../../database/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category List - Budget Buddy</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">
    <script src="../assets/js/script.js"></script>
    <style>
        /* ── Category Table Action Buttons ── */
        .action-btns { display: flex; gap: 8px; }
        .btn-icon {
            border: none; cursor: pointer; border-radius: 6px;
            padding: 7px 12px; font-size: 13px; font-weight: 600;
            display: inline-flex; align-items: center; gap: 5px;
            transition: 0.2s; color: #fff;
        }
        .btn-edit   { background: #0B60B0; }
        .btn-toggle-off { background: #e37227; }
        .btn-toggle-on  { background: #57C84D; }
        .btn-delete { background: #EA4C46; }
        .btn-icon:hover { opacity: 0.85; transform: translateY(-1px); }

        /* ── Status Badge ── */
        .badge {
            display: inline-block; padding: 4px 12px; border-radius: 20px;
            font-size: 12px; font-weight: 700; letter-spacing: 0.5px;
        }
        .badge-active   { background: #d4edda; color: #155724; }
        .badge-inactive { background: #f8d7da; color: #721c24; }

        /* ── Budget Mode Banners ── */
        .mode-banners {
            display:grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .mode-banner {
            flex:1; min-width:240px; border-radius:18px; overflow:hidden;
            text-decoration:none; color:inherit; position:relative;
            box-shadow:0 10px 28px rgba(15, 23, 42, 0.10);
            transition:0.3s ease;
            display:flex; flex-direction:column;
            border:1px solid rgba(148, 163, 184, 0.18);
            background:#fff;
        }
        .mode-banner::before {
            content:'';
            position:absolute;
            inset:0;
            background:linear-gradient(135deg, rgba(255,255,255,0.35), transparent 40%);
            pointer-events:none;
        }
        .mode-banner:hover {
            transform:translateY(-8px) scale(1.01);
            box-shadow:0 20px 46px rgba(0,0,0,0.18);
            border-color: rgba(37, 99, 235, 0.28);
        }
        .mode-banner:hover .banner-cta { opacity:1; transform:translateY(0); }
        .mode-banner:hover .banner-illustration svg { transform:scale(1.08) rotate(-1deg); }

        /* illustration area */
        .banner-illustration {
            height:180px; display:flex; align-items:center; justify-content:center;
            position:relative; overflow:hidden;
        }
        .banner-illustration svg { transition:transform 0.45s ease; }
        .banner-illustration::after {
            content:'';
            position:absolute;
            width:150px;
            height:150px;
            border-radius:50%;
            background:rgba(255,255,255,0.10);
            top:-30px;
            right:-30px;
            filter:blur(5px);
        }
        .banner-illustration .bg-circle {
            position:absolute; border-radius:50%; opacity:0.18;
        }

        /* content area */
        .banner-body { padding:20px 22px 22px; flex:1; display:flex; flex-direction:column; background:#fff; }
        .banner-tag {
            display:inline-flex; align-items:center; gap:6px;
            font-size:11px; font-weight:700; text-transform:uppercase;
            letter-spacing:1px; padding:4px 10px; border-radius:20px;
            margin-bottom:12px; width:fit-content;
        }
        .banner-body h3 { margin:0 0 8px; font-size:18px; font-weight:800; color:#1A1F2E; }
        .banner-body p  { margin:0 0 14px; font-size:13px; color:#6B7280; line-height:1.6; flex:1; }
        .banner-features { list-style:none; padding:0; margin:0 0 18px; }
        .banner-features li {
            font-size:12px; color:#6B7280; padding:3px 0;
            display:flex; align-items:center; gap:7px;
        }
        .banner-features li i { font-size:10px; }
        .banner-cta {
            display:inline-flex; align-items:center; gap:8px;
            padding:11px 20px; border-radius:10px; font-size:13px;
            font-weight:700; border:none; cursor:pointer; width:100%;
            justify-content:center; transition:0.25s;
            opacity:0.9; transform:translateY(4px);
            box-shadow: inset 0 -2px 0 rgba(0,0,0,0.12);
        }
        .banner-cta:hover { opacity:1; transform:translateY(0); }

        /* Manual — Blue */
        .banner-manual .banner-illustration { background:linear-gradient(135deg,#1565C0,#1976D2,#42A5F5); }
        .banner-manual .banner-tag { background:#E3F2FD; color:#1565C0; }
        .banner-manual .banner-features li i { color:#1565C0; }
        .banner-manual .banner-cta { background:linear-gradient(to right,#1565C0,#1976D2); color:#fff; }

        /* Customized — Orange */
        .banner-custom .banner-illustration { background:linear-gradient(135deg,#E65100,#F57C00,#FFB74D); }
        .banner-custom .banner-tag { background:#FFF3E0; color:#E65100; }
        .banner-custom .banner-features li i { color:#E65100; }
        .banner-custom .banner-cta { background:linear-gradient(to right,#E65100,#F57C00); color:#fff; }

        /* Automate — Green */
        .banner-auto .banner-illustration { background:linear-gradient(135deg,#1B5E20,#2E7D32,#66BB6A); }
        .banner-auto .banner-tag { background:#E8F5E9; color:#2E7D32; }
        .banner-auto .banner-features li i { color:#2E7D32; }
        .banner-auto .banner-cta { background:linear-gradient(to right,#1B5E20,#2E7D32); color:#fff; }

        /* ── Section Header ── */
        .section-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 16px; flex-wrap: wrap; gap: 10px;
        }
        .section-header h2 { margin: 0; }

        /* ── Search box inline ── */
        .search-inline {
            padding: 9px 14px; border-radius: 6px; border: 1px solid #ccc;
            font-size: 15px; width: 260px; outline: none; transition: 0.3s;
        }
        .search-inline:focus { border-color: var(--subcolor); }

        /* ── Table row hover ── */
        .standard_table tbody tr:hover { background: #eaf4ff !important; }

        /* ── Mode section title ── */
        .mode-section-title {
            font-size: 18px; font-weight: 700; color: #333;
            margin-bottom: 6px; display: flex; align-items: center; gap: 8px;
        }
        .mode-section-subtitle { font-size: 13px; color: #888; margin-bottom: 20px; }

        @media (max-width: 980px) {
            .mode-banners { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class='main'>

    <?php if (isset($_GET['created'])): ?>
    <div style="background:#d4edda;color:#155724;border:1px solid #28a745;border-radius:8px;padding:12px 16px;margin:0 12px 12px;font-weight:600;display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-circle-check"></i> Category created successfully!</div>
    <?php elseif (isset($_GET['updated'])): ?>
    <div style="background:#d4edda;color:#155724;border:1px solid #28a745;border-radius:8px;padding:12px 16px;margin:0 12px 12px;font-weight:600;display:flex;align-items:center;gap:10px;"><i class="fa-solid fa-circle-check"></i> Category updated successfully!</div>
    <?php endif; ?>

    <!-- ── Category Table Section ── -->
    <div class='sub_main_rounded'>
        <div class="section-header">
            <h2><i class="fa-solid fa-layer-group" style="color:var(--subcolor)"></i> List of Categories</h2>
            <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <input type="text" class="search-inline" id="catSearch" onkeyup="searchCategoryTable()" placeholder="🔍 Search categories...">
                <button onclick="window.location.href='create_new_category.php'" class='standard_button add_button' style="min-width:unset; padding:10px 18px;">
                    <i class="fa-solid fa-plus"></i> Add Category
                </button>
            </div>
        </div>
        <hr>
        <table class="standard_table" id="categoryTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th><i class="fa-solid fa-calendar"></i> Date</th>
                    <th><i class="fa-solid fa-tag"></i> Category</th>
                    <th><i class="fa-solid fa-align-left"></i> Description</th>
                    <th><i class="fa-solid fa-circle-dot"></i> Status</th>
                    <th><i class="fa-solid fa-sliders"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $query = mysqli_query($conn, "SELECT * FROM category_list ORDER BY id DESC");
            $srn = 1;
            while ($row = mysqli_fetch_assoc($query)):
                $id          = $row['id'];
                $status      = $row['status'];
                $category    = htmlspecialchars($row['category']);
                $desc        = htmlspecialchars($row['description']);
                $toggleLabel = $status ? 'Deactivate' : 'Activate';
                $toggleIcon  = $status ? 'fa-toggle-off' : 'fa-toggle-on';
                $toggleClass = $status ? 'btn-toggle-off' : 'btn-toggle-on';
                $badgeClass  = $status ? 'badge-active' : 'badge-inactive';
                $badgeText   = $status ? 'Active' : 'Inactive';
            ?>
            <tr>
                <td><?php echo $srn++; ?></td>
                <td><?php echo $row['datecreated']; ?></td>
                <td><strong><?php echo $category; ?></strong></td>
                <td style="max-width:220px; color:#555;"><?php echo $desc ?: '<em style="color:#bbb">No description</em>'; ?></td>
                <td><span class="badge <?php echo $badgeClass; ?>"><?php echo $badgeText; ?></span></td>
                <td>
                    <div class="action-btns">
                        <!-- Edit -->
                        <button class="btn-icon btn-edit" onclick="window.location.href='update_category.php?id=<?php echo $id; ?>'">
                            <i class="fa-solid fa-pen"></i> Edit
                        </button>
                        <!-- Toggle Status -->
                        <form method="POST" action="toggle_category_status.php" style="display:inline">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="hidden" name="current_status" value="<?php echo $status; ?>">
                            <input type="hidden" name="action" value="toggle">
                            <button type="submit" class="btn-icon <?php echo $toggleClass; ?>">
                                <i class="fa-solid <?php echo $toggleIcon; ?>"></i> <?php echo $toggleLabel; ?>
                            </button>
                        </form>
                        <!-- Delete -->
                        <button class="btn-icon btn-delete" onclick="confirmDeleteCategory(<?php echo $id; ?>)">
                            <i class="fa-solid fa-trash"></i> Delete
                        </button>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- ── Budget Input Mode Section ── -->
    <div class='sub_main_rounded'>
        <div class="mode-section-title">
            <i class="fa-solid fa-sliders" style="color:var(--subcolor)"></i>
            Select Budget Input Mode
        </div>
        <p class="mode-section-subtitle">Choose how you want to allocate your budget across categories.</p>

        <div class="mode-banners">

            <!-- ── Manual ── -->
            <a href="add_new_budget.php" class="mode-banner banner-manual">
                <div class="banner-illustration">
                    <div class="bg-circle" style="width:180px;height:180px;background:#fff;top:-40px;right:-40px;"></div>
                    <div class="bg-circle" style="width:100px;height:100px;background:#fff;bottom:-20px;left:10px;"></div>
                    <svg width="110" height="110" viewBox="0 0 110 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- notebook -->
                        <rect x="18" y="12" width="64" height="82" rx="6" fill="rgba(255,255,255,0.25)" stroke="rgba(255,255,255,0.7)" stroke-width="2"/>
                        <rect x="18" y="12" width="12" height="82" rx="4" fill="rgba(255,255,255,0.4)"/>
                        <!-- lines -->
                        <line x1="38" y1="34" x2="72" y2="34" stroke="rgba(255,255,255,0.8)" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="38" y1="46" x2="72" y2="46" stroke="rgba(255,255,255,0.8)" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="38" y1="58" x2="60" y2="58" stroke="rgba(255,255,255,0.8)" stroke-width="2.5" stroke-linecap="round"/>
                        <!-- pen -->
                        <rect x="62" y="62" width="10" height="30" rx="3" transform="rotate(-40 62 62)" fill="rgba(255,255,255,0.9)"/>
                        <polygon points="74,88 68,96 80,92" fill="rgba(255,255,255,0.9)"/>
                        <rect x="62" y="62" width="10" height="8" rx="2" transform="rotate(-40 62 62)" fill="rgba(255,255,255,0.5)"/>
                    </svg>
                </div>
                <div class="banner-body">
                    <span class="banner-tag"><i class="fa-solid fa-pen"></i> Manual Entry</span>
                    <h3>Manual Budget</h3>
                    <p>Create categories and set budget amounts one by one with full control over every entry.</p>
                    <ul class="banner-features">
                        <li><i class="fa-solid fa-check"></i> Full control over each category</li>
                        <li><i class="fa-solid fa-check"></i> Add custom descriptions</li>
                        <li><i class="fa-solid fa-check"></i> Best for precise budgeting</li>
                    </ul>
                    <div class="banner-cta"><i class="fa-solid fa-plus"></i> Add Budget Manually</div>
                </div>
            </a>

            <!-- ── Customized Income Split ── -->
            <a href="customized_mode.php" class="mode-banner banner-custom">
                <div class="banner-illustration">
                    <div class="bg-circle" style="width:160px;height:160px;background:#fff;top:-30px;left:-30px;"></div>
                    <div class="bg-circle" style="width:80px;height:80px;background:#fff;bottom:-10px;right:20px;"></div>
                    <svg width="110" height="110" viewBox="0 0 110 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- pie chart -->
                        <circle cx="55" cy="52" r="34" fill="rgba(255,255,255,0.15)" stroke="rgba(255,255,255,0.5)" stroke-width="2"/>
                        <!-- pie slices -->
                        <path d="M55 52 L55 18 A34 34 0 0 1 89 52 Z" fill="rgba(255,255,255,0.7)"/>
                        <path d="M55 52 L89 52 A34 34 0 0 1 38 82 Z" fill="rgba(255,255,255,0.45)"/>
                        <path d="M55 52 L38 82 A34 34 0 0 1 21 38 Z" fill="rgba(255,255,255,0.25)"/>
                        <path d="M55 52 L21 38 A34 34 0 0 1 55 18 Z" fill="rgba(255,255,255,0.55)"/>
                        <!-- center dot -->
                        <circle cx="55" cy="52" r="8" fill="rgba(255,255,255,0.9)"/>
                        <!-- percent labels -->
                        <text x="68" y="38" font-size="9" fill="rgba(255,255,255,0.95)" font-weight="bold">30%</text>
                        <text x="72" y="68" font-size="9" fill="rgba(255,255,255,0.95)" font-weight="bold">25%</text>
                        <text x="26" y="72" font-size="9" fill="rgba(255,255,255,0.95)" font-weight="bold">25%</text>
                        <text x="28" y="40" font-size="9" fill="rgba(255,255,255,0.95)" font-weight="bold">20%</text>
                    </svg>
                </div>
                <div class="banner-body">
                    <span class="banner-tag"><i class="fa-solid fa-chart-pie"></i> Smart Split</span>
                    <h3>Customized Income Split</h3>
                    <p>Enter your total income and split it across categories by percentage — remaining goes to Savings automatically.</p>
                    <ul class="banner-features">
                        <li><i class="fa-solid fa-check"></i> Percentage-based allocation</li>
                        <li><i class="fa-solid fa-check"></i> Auto-saves remainder to Savings</li>
                        <li><i class="fa-solid fa-check"></i> Saves as reusable template</li>
                    </ul>
                    <div class="banner-cta"><i class="fa-solid fa-chart-pie"></i> Start Custom Split</div>
                </div>
            </a>

            <!-- ── Automate ── -->
            <a href="automate_mode.php" class="mode-banner banner-auto">
                <div class="banner-illustration">
                    <div class="bg-circle" style="width:200px;height:200px;background:#fff;top:-60px;right:-60px;"></div>
                    <svg width="110" height="110" viewBox="0 0 110 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- gear -->
                        <circle cx="55" cy="52" r="14" fill="rgba(255,255,255,0.9)"/>
                        <circle cx="55" cy="52" r="7" fill="rgba(255,255,255,0.3)" stroke="rgba(255,255,255,0.6)" stroke-width="1.5"/>
                        <!-- gear teeth -->
                        <rect x="51" y="22" width="8" height="12" rx="3" fill="rgba(255,255,255,0.8)"/>
                        <rect x="51" y="70" width="8" height="12" rx="3" fill="rgba(255,255,255,0.8)"/>
                        <rect x="22" y="48" width="12" height="8" rx="3" fill="rgba(255,255,255,0.8)"/>
                        <rect x="76" y="48" width="12" height="8" rx="3" fill="rgba(255,255,255,0.8)"/>
                        <rect x="30" y="30" width="8" height="12" rx="3" transform="rotate(45 30 30)" fill="rgba(255,255,255,0.8)"/>
                        <rect x="68" y="62" width="8" height="12" rx="3" transform="rotate(45 68 62)" fill="rgba(255,255,255,0.8)"/>
                        <rect x="30" y="62" width="8" height="12" rx="3" transform="rotate(-45 30 62)" fill="rgba(255,255,255,0.8)"/>
                        <rect x="68" y="30" width="8" height="12" rx="3" transform="rotate(-45 68 30)" fill="rgba(255,255,255,0.8)"/>
                        <!-- lightning bolt -->
                        <polygon points="60,38 50,56 57,56 50,72 66,50 58,50" fill="rgba(255,255,255,0.95)"/>
                    </svg>
                </div>
                <div class="banner-body">
                    <span class="banner-tag"><i class="fa-solid fa-bolt"></i> Auto Mode</span>
                    <h3>Automate from Previous</h3>
                    <p>Pick a saved split template, enter your income, and your entire budget is filled instantly in one click.</p>
                    <ul class="banner-features">
                        <li><i class="fa-solid fa-check"></i> One-click budget setup</li>
                        <li><i class="fa-solid fa-check"></i> Reuse past templates</li>
                        <li><i class="fa-solid fa-check"></i> Saves time every month</li>
                    </ul>
                    <div class="banner-cta"><i class="fa-solid fa-bolt"></i> Apply a Template</div>
                </div>
            </a>

        </div>
    </div>

</div>

<script>
function searchCategoryTable() {
    const filter = document.getElementById('catSearch').value.toUpperCase();
    const rows   = document.querySelectorAll('#categoryTable tbody tr');
    rows.forEach(row => {
        const text = row.textContent || row.innerText;
        row.style.display = text.toUpperCase().includes(filter) ? '' : 'none';
    });
}

function confirmDeleteCategory(id) {
    if (confirm('Are you sure you want to delete this category?\nThis cannot be undone.')) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'delete_category.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                window.location.reload();
            }
        };
        xhr.send('id=' + id);
    }
}
</script>
</body>
</html>
