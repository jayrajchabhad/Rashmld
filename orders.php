<?php
session_start();
require 'db.php';

// --- FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#b08a2e'; 
$secondary = $theme['secondary_color'] ?? '#1a2a40'; 
$accent    = $theme['accent_color']    ?? '#22c55e';    

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders using prepared statements for security
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Rashmld Jewellery</title>
    <link rel="stylesheet" href="order.css">    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Lato&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --brand-gold: <?php echo $primary; ?>;
            --brand-dark: <?php echo $secondary; ?>;
            --brand-accent: <?php echo $accent; ?>;
        }

        body { background: #fafafa; font-family: 'Lato', sans-serif; }
        
        /* Heading Styles */
        .display-6 { 
            font-family: 'Playfair Display', serif; 
            color: var(--brand-dark); 
        }

        /* Table Header using Secondary Color */
        .table-dark {
            background-color: var(--brand-dark) !important;
            border-color: var(--brand-dark) !important;
        }

        /* Order ID and Links using Primary Color */
        .order-id-text {
            color: var(--brand-gold);
            font-weight: bold;
        }

        .text-gold {
            color: var(--brand-gold) !important;
            font-weight: 600;
        }

        /* Status Badge - Modern Soft Style */
        .badge-status {
            padding: 6px 14px; 
            border-radius: 100px; 
            font-size: 11px; 
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }
        .badge-status.pending { background-color: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-status.shipped { background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-status.delivered { background-color: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-status.cancelled { background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        /* Action Buttons */
        .btn-outline-primary {
            color: var(--brand-dark);
            border-color: var(--brand-dark);
        }
        .btn-outline-primary:hover {
            background-color: var(--brand-dark);
            color: #fff;
        }

        .btn-outline-dark {
            border-color: var(--brand-gold);
            color: var(--brand-gold);
        }
        .btn-outline-dark:hover {
            background-color: var(--brand-gold);
            color: #fff;
        }

        /* Hover Effect for Table */
        .table-hover tbody tr:hover {
            background-color: rgba(<?php echo hexdec(substr($primary, 1, 2)).','.hexdec(substr($primary, 3, 2)).','.hexdec(substr($primary, 5, 2)); ?>, 0.03);
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container my-5">
    <div class="order-header mb-4 border-start border-4 ps-3" style="border-color: var(--brand-gold) !important;">
        <h2 class="display-6">My Orders</h2>
        <p class="text-muted">Track and manage your luxury purchases.</p>
    </div>

    <?php if ($result->num_rows == 0): ?>
        <div class="alert alert-light text-center border">
            <p>You haven't placed any orders yet.</p>
            <a href="index.php" class="btn btn-outline-dark">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-hover align-middle bg-white">
                <thead class="table-dark text-white">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

            <?php while ($order = $result->fetch_assoc()): ?>
                <tr>
                    <td class="order-id-text"><?= $order['id']; ?></td>
                    <td><?= date("d M Y h:i A", strtotime($order['order_date'])); ?></td>
                    <td class="fw-bold">₹<?= number_format($order['total_amount'], 2); ?></td>
                    <td>
                        <span class="badge-status <?= strtolower($order['status']); ?>">
                            <?= $order['status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="view_order.php?id=<?= $order['id']; ?>" 
                           class="btn btn-sm btn-outline-primary">
                           View Details
                        </a>

                        <?php if ($order['status'] == 'Pending'): ?>
                            <a href="cancel_order.php?id=<?= $order['id']; ?>" 
                               class="btn btn-sm btn-outline-danger ms-1"
                               onclick="return confirm('Are you sure you want to cancel this order?');">
                               Cancel
                            </a>
                        <?php endif; ?>

                    </td>
                </tr>
            <?php endwhile; ?>

            </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="mt-4">
        <a href="index.php" class="text-decoration-none text-gold">← Back to Boutique</a>
    </div>
</div>

<br><br><br><br><br><br>
<?php include 'footer.php'; ?>

</body>
</html>