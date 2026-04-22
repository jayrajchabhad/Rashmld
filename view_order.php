<?php
session_start();
require 'db.php';

// --- FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#d4af37'; 
$secondary = $theme['secondary_color'] ?? '#0d2235'; 
$accent    = $theme['accent_color']    ?? '#c6a55c'; 

/* ===============================
   CHECK ORDER ID
================================ */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Order ID");
}
$order_id = (int) $_GET['id'];

/* ===============================
   FETCH ORDER DETAILS
================================ */
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param("i",$order_id);
$stmt->execute();
$order_result=$stmt->get_result();

if($order_result->num_rows==0){
    die("Order not found");
}
$order=$order_result->fetch_assoc();

/* ===============================
   FETCH ORDER ITEMS
================================ */
$item_stmt=$conn->prepare("
SELECT oi.product_id, oi.quantity, oi.price, p.name AS product_name, p.image AS product_image
FROM order_items oi
LEFT JOIN products p ON oi.product_id=p.id
WHERE oi.order_id=?
");
$item_stmt->bind_param("i",$order_id);
$item_stmt->execute();
$items_result=$item_stmt->get_result();
?>

<?php include 'header.php'; ?>

<style>
    :root {
        --brand-gold: <?php echo $primary; ?>;
        --brand-dark: <?php echo $secondary; ?>;
        --brand-accent: <?php echo $accent; ?>;
        --border-color: #eee;
    }
    body {
        background: #fcfbf7;
        font-family: 'Inter', sans-serif;
    }
    .order-details-card {
        max-width: 900px;
        margin: 60px auto;
        padding: 40px;
        background: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border-radius: 12px;
        border-top: 4px solid var(--brand-gold);
    }
    .order-header-main {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 25px;
        margin-bottom: 30px;
    }
    .order-title h2 {
        font-family: 'Playfair Display', serif;
        color: var(--brand-dark);
        margin: 0;
        font-size: 26px;
    }
    .order-title p {
        color: #888;
        margin: 5px 0 0;
        font-size: 14px;
    }
    .status-highlight {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .status-pending { background: #fff8e1; color: #ff8f00; }
    .status-shipped { background: #e3f2fd; color: #1e88e5; }
    .status-delivered { background: #e8f5e9; color: var(--brand-accent); }
    .status-cancelled { background: #ffebee; color: #d32f2f; }

    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 40px;
    }
    .details-section h4 {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #aaa;
        font-weight: 700;
        margin-bottom: 15px;
        border-left: 3px solid var(--brand-gold);
        padding-left: 10px;
    }
    .info-item {
        margin-bottom: 12px;
        font-size: 14px;
    }
    .info-item span {
        color: #888;
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 2px;
    }
    .info-item p {
        color: var(--brand-dark);
        margin: 0;
        font-weight: 500;
    }

    .items-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 30px;
    }
    .items-table th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #aaa;
        padding: 15px 10px;
        border-bottom: 1px solid var(--border-color);
        font-weight: 700;
    }
    .items-table td {
        padding: 20px 10px;
        border-bottom: 1px solid #f9f9f9;
        vertical-align: middle;
    }
    .item-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #eee;
    }
    .item-name {
        font-weight: 600;
        color: var(--brand-dark);
        margin: 0;
        font-size: 14px;
        transition: 0.2s;
    }
    .item-name:hover {
        color: var(--brand-gold);
    }
    .item-meta {
        font-size: 12px;
        color: #888;
    }

    .order-summary-box {
        background: #fcfbf7;
        padding: 25px;
        border-radius: 8px;
        margin-left: auto;
        max-width: 300px;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 14px;
    }
    .summary-row.total {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #ddd;
        font-weight: 700;
        color: var(--brand-dark);
        font-size: 18px;
    }
    .summary-row.total span:last-child {
        color: var(--brand-gold);
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #888;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }
    .btn-back:hover {
        color: var(--brand-gold);
    }
</style>

<div class="container">
    <div class="order-details-card">
        <div class="order-header-main">
            <div class="order-title">
                <h2>Order <?= $order['id'] ?></h2>
                <p>Placed on <?= date("F j, Y", strtotime($order['order_date'])) ?></p>
            </div>
            <?php 
                $status = strtolower($order['status']);
                $statusClass = "status-" . $status;
            ?>
            <div class="status-highlight <?= $statusClass ?>">
                <?= $order['status'] ?>
            </div>
        </div>

        <div class="details-grid">
            <div class="details-section">
                <h4>Shipping Details</h4>
                <div class="info-item">
                    <span>Customer Name</span>
                    <p><?= htmlspecialchars($order['customer_name'] ?: 'N/A') ?></p>
                </div>
                <div class="info-item">
                    <span>Contact Number</span>
                    <p><?= htmlspecialchars($order['mobile']) ?></p>
                </div>
                <div class="info-item">
                    <span>Delivery Address</span>
                    <p><?= nl2br(htmlspecialchars($order['address'])) ?></p>
                </div>
            </div>
            <div class="details-section">
                <h4>Payment Information</h4>
                <div class="info-item">
                    <span>Payment Method</span>
                    <p><?= htmlspecialchars($order['payment_type']) ?></p>
                </div>
                <div class="info-item">
                    <span>Payment Status</span>
                    <p><?= $order['payment_type'] == 'COD' ? 'Pay on Delivery' : 'Paid' ?></p>
                </div>
            </div>
        </div>

        <div class="details-section">
            <h4>Ordered Items</h4>
            <div class="table-responsive">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th width="80">Item</th>
                            <th>Product Details</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($item = $items_result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <a href="product_detail.php?id=<?= $item['product_id'] ?>">
                                    <img src="images/<?= htmlspecialchars($item['product_image'] ?: 'no-image.png') ?>" class="item-image">
                                </a>
                            </td>
                            <td>
                                <a href="product_detail.php?id=<?= $item['product_id'] ?>" style="text-decoration:none;">
                                    <p class="item-name"><?= htmlspecialchars($item['product_name']) ?></p>
                                </a>
                                <p class="item-meta">Unit Price: ₹<?= number_format($item['price'], 2) ?></p>
                            </td>
                            <td class="text-center"><?= $item['quantity'] ?></td>
                            <td class="text-end fw-bold">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                        </tr>
                        <?php endwhile; ?>

                    </tbody>
                </table>
            </div>
        </div>

        <div class="order-summary-box">
            <div class="summary-row">
                <span>Subtotal</span>
                <span>₹<?= number_format($order['total_amount'], 2) ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping</span>
                <span>FREE</span>
            </div>
            <div class="summary-row total">
                <span>Total Amount</span>
                <span>₹<?= number_format($order['total_amount'], 2) ?></span>
            </div>
        </div>

        <div class="mt-5">
            <a href="orders.php" class="btn-back">
                <i class="fa-solid fa-arrow-left-long"></i> Back to My Orders
            </a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
