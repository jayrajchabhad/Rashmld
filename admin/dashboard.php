<?php 
session_start();

// Security: If admin is not logged in, send them to login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Include your files
include 'header.php'; 
require __DIR__ . '/../db.php'; 

// --- UPDATED THEME LOGIC START ---
$message = "";
if (isset($_POST['update_theme'])) {
    $primary = $_POST['primary_color'];
    $secondary = $_POST['secondary_color'];
    $accent = $_POST['accent_color'];

    // Check if the setting row already exists
    $check_exists = $conn->query("SELECT id FROM site_settings WHERE id=1");

    if ($check_exists && $check_exists->num_rows > 0) {
        // Row exists, use UPDATE
        $sql = "UPDATE site_settings SET 
                primary_color='$primary', 
                secondary_color='$secondary', 
                accent_color='$accent' 
                WHERE id=1";
    } else {
        // Table is empty, use INSERT
        $sql = "INSERT INTO site_settings (id, primary_color, secondary_color, accent_color) 
                VALUES (1, '$primary', '$secondary', '$accent')";
    }

    if ($conn->query($sql) === TRUE) {
        $message = "✨ Theme updated and saved successfully!";
    } else {
        $message = "❌ Error saving to database: " . $conn->error;
    }
}

// Fetch current colors (with fallback defaults if table is still empty)
$color_res = $conn->query("SELECT * FROM site_settings WHERE id=1");
$colors = $color_res->fetch_assoc();

if (!$colors) {
    $colors = [
        'primary_color' => '#1d4ed8', 
        'secondary_color' => '#0f172a', 
        'accent_color' => '#22c55e'
    ];
}
// --- UPDATED THEME LOGIC END ---

// ... Rest of your existing count queries ...
$users = $conn->query("SELECT COUNT(*) as t FROM users")->fetch_assoc()['t'];
// ... (keep all the code below as is)

// Fetch counts
$users = $conn->query("SELECT COUNT(*) as t FROM users")->fetch_assoc()['t'];
$products = $conn->query("SELECT COUNT(*) as t FROM products")->fetch_assoc()['t'];
$orders = $conn->query("SELECT COUNT(*) as t FROM orders")->fetch_assoc()['t'];
$messages = $conn->query("SELECT COUNT(*) as t FROM contact_messages")->fetch_assoc()['t'];
$wishlists = $conn->query("SELECT COUNT(*) as t FROM likes")->fetch_assoc()['t'];
$pendingOrders = $conn->query("SELECT COUNT(*) AS t FROM orders WHERE status = 'Pending'")->fetch_assoc()['t'];
$deliveredOrders = $conn->query("SELECT COUNT(*) AS t FROM orders WHERE status = 'Delivered'")->fetch_assoc()['t'];
$cancelledOrders = $conn->query("SELECT COUNT(*) AS t FROM orders WHERE status = 'Cancelled'")->fetch_assoc()['t'];
$todayOrders = $conn->query("SELECT COUNT(*) AS t FROM orders WHERE DATE(order_date) = CURDATE()")->fetch_assoc()['t'];
$totalRevenue = $conn->query("SELECT COALESCE(SUM(total_amount), 0) AS t FROM orders WHERE status <> 'Cancelled'")->fetch_assoc()['t'];
$monthRevenue = $conn->query("SELECT COALESCE(SUM(total_amount), 0) AS t FROM orders WHERE status <> 'Cancelled' AND YEAR(order_date) = YEAR(CURDATE()) AND MONTH(order_date) = MONTH(CURDATE())")->fetch_assoc()['t'];

$recentOrders = $conn->query("SELECT id, customer_name, total_amount, status, order_date FROM orders ORDER BY order_date DESC LIMIT 5");
$recentMessages = $conn->query("SELECT id, name, email, message, created_at FROM contact_messages ORDER BY created_at DESC LIMIT 5");
$adminName = $_SESSION['admin_name'] ?? $_SESSION['admin_email'] ?? $_SESSION['admin'] ?? 'Admin';
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --bg-soft: #f1f5f9;
        --ink: #0f172a;
        --muted: #64748b;
        --panel: #ffffff;
    }

    body {
        background:
            radial-gradient(circle at 20% 10%, rgba(37, 99, 235, 0.16), transparent 32%),
            radial-gradient(circle at 80% 0%, rgba(16, 185, 129, 0.12), transparent 30%),
            var(--bg-soft);
        font-family: 'Inter', sans-serif;
    }

    /* --- POPUP MODAL STYLES --- */
    .theme-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        backdrop-filter: blur(4px);
        z-index: 9999;
    }
    .theme-modal {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 30px;
        border-radius: 20px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    .modal-close {
        float: right; cursor: pointer; font-size: 20px; color: var(--muted);
    }
    .setting-row {
        margin-bottom: 15px;
        display: flex; justify-content: space-between; align-items: center;
    }
    input[type="color"] {
        border: none; width: 45px; height: 45px; cursor: pointer; background: none;
    }
    /* --- END MODAL STYLES --- */

    .dashboard-header {
        margin-bottom: 1.6rem;
        margin-top: 0.7rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .dashboard-header h2 {
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -0.8px;
        margin: 0;
    }

    .hero-panel {
        background: linear-gradient(125deg, #0f172a 0%, #1d4ed8 60%, #22c55e 100%);
        color: #fff;
        border-radius: 22px;
        padding: 1.4rem;
        box-shadow: 0 18px 35px rgba(15, 23, 42, 0.25);
    }

    .hero-title { font-size: 1.2rem; font-weight: 700; }
    .hero-kpi { font-size: 1.8rem; font-weight: 800; line-height: 1; }
    .hero-sub { font-size: 0.88rem; opacity: 0.88; }
    .chip {
        border-radius: 999px; font-size: 0.75rem; font-weight: 700; padding: 0.35rem 0.7rem;
        background: rgba(255, 255, 255, 0.18); display: inline-flex; align-items: center; gap: 6px;
    }

    .card { border: 0; border-radius: 18px; box-shadow: 0 12px 25px rgba(15, 23, 42, 0.08); overflow: hidden; }
    .stat-card { min-height: 138px; transition: transform 0.25s ease, box-shadow 0.25s ease; }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 18px 30px rgba(15, 23, 42, 0.15); }
    .card-content h5 { font-size: 0.78rem; letter-spacing: 1.2px; text-transform: uppercase; opacity: 0.9; margin-bottom: 0.4rem; }
    .card-content h3 { font-size: 2.05rem; margin: 0; font-weight: 800; }
    .stat-icon { position: absolute; top: 14px; right: 16px; font-size: 1.6rem; opacity: 0.32; }
    .status-tile { border-radius: 16px; padding: 0.95rem; background: var(--panel); }
    .status-count { font-size: 1.6rem; font-weight: 800; margin: 0; line-height: 1; color: var(--ink); }
    .section-title { margin: 0; font-size: 1rem; color: var(--ink); font-weight: 700; }
    .table th { color: var(--muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
    .table td { vertical-align: middle; }
    .msg-snippet { color: var(--muted); font-size: 0.84rem; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .quick-btn { border-radius: 12px; font-weight: 600; padding: 0.58rem 0.9rem; }

    @media (max-width: 768px) {
        .hero-panel { padding: 1rem; }
        .dashboard-header { margin-top: 0.2rem; }
    }
</style>

<div class="theme-overlay" id="themePopup">
    <div class="theme-modal">
        <i class="fas fa-times modal-close" onclick="closeTheme()"></i>
        <h4 class="mb-4">🎨 Appearance Settings</h4>
        <form method="POST">
            <div class="setting-row">
                <label>Primary (Buttons/Gold)</label>
                <input type="color" name="primary_color" value="<?= $colors['primary_color'] ?>">
            </div>
            <div class="setting-row">
                <label>Secondary (Backgrounds)</label>
                <input type="color" name="secondary_color" value="<?= $colors['secondary_color'] ?>">
            </div>
            <div class="setting-row">
                <label>Accent (Highlights)</label>
                <input type="color" name="accent_color" value="<?= $colors['accent_color'] ?>">
            </div>
            <button type="submit" name="update_theme" class="btn btn-dark w-100 mt-3 py-2" style="border-radius:10px">Save Settings</button>
        </form>
    </div>
</div>

<div class="container py-4">
    <div class="dashboard-header">
        <div>
            <h2><i class="fas fa-chart-line me-2"></i>Dashboard Overview</h2>
            <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($adminName) ?> — here’s a snapshot.</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button onclick="openTheme()" class="btn btn-outline-dark quick-btn"><i class="fas fa-palette me-2"></i>Theme Settings</button>
            <a href="add_product.php" class="btn btn-light quick-btn">Add Product</a>
            <a href="orders.php" class="btn btn-dark quick-btn"><i class="fas fa-shopping-cart me-2"></i>Orders</a>
        </div>
    </div>

    <?php if($message): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius:12px">
            <?= $message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="hero-panel mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-5">
                <div class="chip mb-2"><i class="fas fa-fire"></i> Live Performance</div>
                <div class="hero-title">Store Momentum This Month</div>
                <div class="hero-sub mt-1">Track what matters and take action quickly from one screen.</div>
            </div>
            <div class="col-lg-7">
                <div class="row g-2">
                    <div class="col-md-4 col-6">
                        <div class="bg-white text-dark rounded-3 p-2 h-100">
                            <div class="small text-muted">Month Revenue</div>
                            <div class="hero-kpi">₹<?= number_format((float) $monthRevenue, 0) ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <div class="bg-white text-dark rounded-3 p-2 h-100">
                            <div class="small text-muted">Today Orders</div>
                            <div class="hero-kpi"><?= (int) $todayOrders ?></div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="bg-white text-dark rounded-3 p-2 h-100">
                            <div class="small text-muted">Wishlisted Items</div>
                            <div class="hero-kpi"><?= (int) $wishlists ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <a href="users.php" class="text-decoration-none">
                <div class="card stat-card p-4 text-white" style="background: linear-gradient(135deg,#667eea,#7c86ff);">
                    <div class="card-content">
                        <h5>Total Users</h5>
                        <h3><?= number_format($users) ?></h3>
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="products.php" class="text-decoration-none">
                <div class="card stat-card p-4 text-white" style="background: linear-gradient(135deg,#2af598,#009efd);">
                    <div class="card-content">
                        <h5>Inventory</h5>
                        <h3><?= number_format($products) ?></h3>
                        <div class="stat-icon"><i class="fas fa-box-open"></i></div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="orders.php" class="text-decoration-none">
                <div class="card stat-card p-4 text-white" style="background: linear-gradient(135deg,#f6d365,#fda085);">
                    <div class="card-content">
                        <h5>Orders</h5>
                        <h3><?= number_format($orders) ?></h3>
                        <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3 mb-4">
            <a href="messages.php" class="text-decoration-none">
                <div class="card stat-card p-4 text-dark" style="background: linear-gradient(135deg,#ff9a9e,#fecfef);">
                    <div class="card-content">
                        <h5>Messages</h5>
                        <h3><?= number_format($messages) ?></h3>
                        <div class="stat-icon"><i class="fas fa-envelope"></i></div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="status-tile"><p class="mb-1 text-muted">Pending</p><p class="status-count"><?= $pendingOrders ?></p></div></div>
        <div class="col-md-3"><div class="status-tile"><p class="mb-1 text-muted">Delivered</p><p class="status-count"><?= $deliveredOrders ?></p></div></div>
        <div class="col-md-3"><div class="status-tile"><p class="mb-1 text-muted">Cancelled</p><p class="status-count"><?= $cancelledOrders ?></p></div></div>
        <div class="col-md-3"><div class="status-tile"><p class="mb-1 text-muted">Net Revenue</p><p class="status-count">₹<?= number_format($totalRevenue) ?></p></div></div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-8 mb-4">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="section-title">Recent Orders</h5>
                    <a href="orders.php" class="btn btn-sm btn-outline-dark">View all</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
                        <tbody>
                        <?php if ($recentOrders->num_rows > 0): while($o = $recentOrders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $o['id'] ?></td>
                                <td><?= htmlspecialchars($o['customer_name'] ?: 'Guest') ?></td>
                                <td>₹<?= number_format($o['total_amount'], 2) ?></td>
                                <td><span class="badge bg-secondary"><?= $o['status'] ?></span></td>
                                <td><?= $o['order_date'] ?></td>
                            </tr>
                        <?php endwhile; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card p-3 mb-3">
                <h5 class="section-title mb-3">Quick Actions</h5>
                <div class="d-grid gap-2">
                    <a href="add_product.php" class="btn btn-primary quick-btn">Add Product</a>
                    <a href="products.php" class="btn btn-outline-secondary quick-btn">Manage Products</a>
                    <a href="orders.php" class="btn btn-outline-secondary quick-btn">Track Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openTheme() { document.getElementById('themePopup').style.display = 'block'; }
    function closeTheme() { document.getElementById('themePopup').style.display = 'none'; }
    window.onclick = function(e) { if(e.target == document.getElementById('themePopup')) closeTheme(); }
</script>

<?php include 'footer.php'; ?>