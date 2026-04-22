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

    /* Wishlist Table Card */
    .wishlist-container {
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
        padding: 1.2rem 1rem;
        border-top: none;
    }

    .table tbody td {
        padding: 1.2rem 1rem;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Wishlist Icons */
    .user-pill {
        display: inline-flex;
        align-items: center;
        background: #f1f5f9;
        padding: 6px 12px;
        border-radius: 10px;
        color: #475569;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .product-pill {
        display: inline-flex;
        align-items: center;
        background: #ebf4ff;
        padding: 6px 12px;
        border-radius: 10px;
        color: #3182ce;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .heart-icon {
        color: #f87171;
        margin: 0 15px;
        font-size: 1.1rem;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .table tbody tr:hover {
        background-color: #fcfcfd;
    }
</style>

<div class="page-header">
    <h2 class="page-title"><i class="fas fa-heart me-2"></i>Wishlist Analytics</h2>
    <p class="text-muted">See which products your users are currently loving.</p>
</div>

<div class="wishlist-container">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>User (Customer Email)</th>
                    <th class="text-center">Connection</th>
                    <th class="text-end">Desired Product</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT u.email, p.name FROM likes l
                        JOIN users u ON l.user_id = u.id
                        JOIN products p ON l.product_id = p.id
                        ORDER BY l.id DESC";

                $result = $conn->query($sql);
                
                if($result && $result->num_rows > 0):
                    while($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td>
                        <div class="user-pill">
                            <i class="fas fa-user-circle me-2"></i>
                            <?= htmlspecialchars($row['email']) ?>
                        </div>
                    </td>
                    <td class="text-center">
                        <i class="fas fa-heart heart-icon"></i>
                    </td>
                    <td class="text-end">
                        <div class="product-pill">
                            <i class="fas fa-shopping-bag me-2"></i>
                            <?= htmlspecialchars($row['name']) ?>
                        </div>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                else:
                ?>
                <tr>
                    <td colspan="3" class="text-center py-5">
                        <div class="text-muted">
                            <i class="far fa-heart fa-3x mb-3"></i>
                            <p>No wishlist items found yet.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>