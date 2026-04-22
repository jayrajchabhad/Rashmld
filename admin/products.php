<?php 
include 'header.php'; 
require __DIR__ . '/../db.php'; 
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #2af598 0%, #009efd 100%);
        --body-bg: #f4f7f6;
    }

    body {
        background-color: var(--body-bg);
        font-family: 'Inter', sans-serif;
        color: #2d3748;
    }

    .page-title {
        font-weight: 800;
        color: #2d3748;
        letter-spacing: -1px;
        margin: 0;
    }

    /* Container for the table */
    .table-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.07);
        border: none;
        overflow: hidden;
        padding: 1rem;
        margin-top: 1rem;
    }

    /* Table Styling */
    .table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .table thead th {
        background-color: #f8fafc;
        border-bottom: 2px solid #edf2f7;
        color: #718096;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        font-weight: 700;
        padding: 1.2rem 1rem;
    }

    .table tbody td {
        padding: 1.2rem 1rem;
        border-bottom: 1px solid #edf2f7;
        color: #4a5568;
    }

    .table tbody tr:hover {
        background-color: #fcfcfd;
    }

    /* Price Styling */
    .price-tag {
        font-weight: 700;
        color: #2d3748;
        font-size: 1.1rem;
    }

    /* Category Badge */
    .category-badge {
        background-color: #ebf4ff;
        color: #4299e1;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    /* Custom Buttons */
    .btn-custom-add {
        background: var(--success-gradient);
        color: white;
        border: none;
        font-weight: 700;
        padding: 0.6rem 1.5rem;
        border-radius: 12px;
        transition: transform 0.2s;
        box-shadow: 0 4px 6px rgba(42, 245, 152, 0.2);
    }

    .btn-custom-add:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(42, 245, 152, 0.3);
    }

    .action-btn {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.2s;
        margin-left: 5px;
    }

    .btn-edit {
        background-color: #ebf4ff;
        color: #3182ce;
    }

    .btn-edit:hover {
        background-color: #3182ce;
        color: white;
    }

    .btn-delete {
        background-color: #fff5f5;
        color: #e53e3e;
    }

    .btn-delete:hover {
        background-color: #e53e3e;
        color: white;
    }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title"><i class="fas fa-boxes me-2"></i>Product Inventory</h2>
            <p class="text-muted mb-0">Manage your store products and pricing.</p>
        </div>
        <a href="add_product.php" class="btn btn-custom-add">
            <i class="fas fa-plus me-2"></i>Add Product
        </a>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Details</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
                    if($result->num_rows > 0):
                        while($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><span class="text-muted fw-bold">#<?= $row['id'] ?></span></td>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['name']) ?></div>
                        </td>
                        <td>
                            <span class="category-badge">
                                <?= htmlspecialchars($row['category']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="price-tag">$<?= number_format($row['price'], 2) ?></span>
                        </td>
                        <td class="text-end">
                            <a href="edit_product.php?id=<?= $row['id'] ?>" class="action-btn btn-edit" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="delete_product.php?id=<?= $row['id'] ?>" class="action-btn btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else:
                    ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-folder-open fa-3x mb-3"></i>
                            <p>No products found in the database.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>