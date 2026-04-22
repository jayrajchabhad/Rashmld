<?php 
include 'header.php'; 
require __DIR__ . '/../db.php'; 
?>

<style>
    .page-header {
        margin-bottom: 2rem;
    }

    .page-title {
        font-weight: 800;
        color: #1e293b;
        letter-spacing: -1px;
    }

    /* Card Styling */
    .table-container {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border: 1px solid #edf2f7;
        overflow: hidden;
        padding: 1.5rem;
    }

    .table {
        vertical-align: middle;
        margin-bottom: 0;
    }

    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        padding: 1rem;
        border-top: none;
    }

    .table tbody td {
        padding: 1.25rem 1rem;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Status Badge Styling */
    .status-pill {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-pending { background: #fffbeb; color: #92400e; border: 1px solid #fef3c7; }
    .status-delivered { background: #f0fdf4; color: #166534; border: 1px solid #dcfce7; }
    .status-cancelled { background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2; }

    /* Compact Update Form */
    .update-group {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .select-sm {
        font-size: 0.85rem;
        border-radius: 10px;
        padding: 0.4rem 2rem 0.4rem 0.8rem;
        border-color: #e2e8f0;
    }

    .btn-update {
        background: #667eea;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-update:hover {
        background: #5a67d8;
        transform: scale(1.05);
        color: white;
    }

    .amount-bold {
        font-weight: 700;
        color: #1e293b;
    }
</style>

<div class="page-header">
    <h2 class="page-title"><i class="fas fa-shopping-cart me-2"></i>Order Management</h2>
    <p class="text-muted">Track and process your incoming customer sales.</p>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
                while($row = $result->fetch_assoc()):
                    
                    // Logic to determine badge style
                    $currentStatus = strtolower($row['status']);
                    $badgeClass = 'status-pending';
                    if($currentStatus == 'delivered') $badgeClass = 'status-delivered';
                    if($currentStatus == 'cancelled') $badgeClass = 'status-cancelled';
                ?>
                <tr>
                    <td><span class="text-muted fw-bold">#<?= $row['id'] ?></span></td>
                    <td><strong><?= htmlspecialchars($row['customer_name']) ?></strong></td>
                    <td><span class="amount-bold">$<?= number_format($row['total_amount'], 2) ?></span></td>
                    <td>
                        <span class="status-pill <?= $badgeClass ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="update_status.php" class="update-group justify-content-center">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            
                            <select name="status" class="form-select form-select-sm select-sm">
                                <option value="Pending" <?= ($row['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                                <option value="Delivered" <?= ($row['status'] == 'Delivered') ? 'selected' : '' ?>>Delivered</option>
                                <option value="Cancelled" <?= ($row['status'] == 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
                            </select>

                            <button type="submit" class="btn-update shadow-sm">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>