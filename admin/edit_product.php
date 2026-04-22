<?php 
include 'header.php'; 
require __DIR__ . '/../db.php'; 

// Get ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch existing product data
$query = $conn->query("SELECT * FROM products WHERE id=$id");
$data = $query->fetch_assoc();

if (!$data) {
    echo "<div class='alert alert-danger'>Product not found.</div>";
    exit;
}

// Update Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cat  = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Image Handling
    $image_name = $data['image']; // Keep old image by default
    
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../uploads/";
        $file_ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $image_name = time() . "_" . uniqid() . "." . $file_ext;
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Optional: Delete old image file from server to save space
            if (!empty($data['image']) && file_exists($target_dir . $data['image'])) {
                @unlink($target_dir . $data['image']);
            }
        }
    }

    $sql = "UPDATE products SET 
            name='$name', 
            category='$cat', 
            price='$price', 
            description='$desc', 
            image='$image_name' 
            WHERE id=$id";

    if ($conn->query($sql)) {
        echo "<script>window.location='products.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    body {
        background-color: #f8fafc;
        font-family: 'Inter', sans-serif;
        color: #1e293b;
    }

    .edit-wrapper {
        max-width: 800px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .card {
        border: none;
        border-radius: 24px;
        background: #ffffff;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    .card-header {
        background: white;
        padding: 30px 40px 10px;
        border: none;
    }

    .card-header h2 {
        font-weight: 700;
        letter-spacing: -1px;
    }

    .card-body {
        padding: 20px 40px 40px;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.9rem;
        color: #475569;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 12px;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        background-color: #fff;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    /* Image Preview Container */
    .img-preview-box {
        display: flex;
        align-items: center;
        gap: 20px;
        background: #f1f5f9;
        padding: 15px;
        border-radius: 16px;
        margin-bottom: 10px;
    }

    .current-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .btn-save {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-weight: 700;
        width: 100%;
        margin-top: 20px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .btn-back {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #64748b;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .btn-back:hover {
        color: #1e293b;
    }
</style>

<div class="edit-wrapper">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-pen-nib text-primary me-2"></i>Edit Product</h2>
            <p class="text-muted">Modify the details of your inventory item below.</p>
        </div>
        
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-7 mb-4">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($data['name']) ?>" required>
                    </div>
                    
                    <div class="col-md-5 mb-4">
                        <label class="form-label">Category</label>
                        <input type="text" class="form-control" name="category" value="<?= htmlspecialchars($data['category']) ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-4">
                        <label class="form-label">Price (INR)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;">$</span>
                            <input type="number" step="0.01" class="form-control border-start-0" name="price" value="<?= htmlspecialchars($data['price']) ?>" required style="border-radius: 0 12px 12px 0;">
                        </div>
                    </div>

                    <div class="col-md-8 mb-4">
                        <label class="form-label">Update Product Image</label>
                        <div class="img-preview-box">
                            <?php if(!empty($data['image'])): ?>
                                <img src="../images/<?= $data['image'] ?>" class="current-img" alt="Current Image">
                            <?php else: ?>
                                <div class="current-img d-flex align-items-center justify-content-center bg-secondary-soft text-muted">No Image</div>
                            <?php endif; ?>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                        <small class="text-muted">Keep empty to retain existing image.</small>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="5" placeholder="Enter detailed product description..." required><?= htmlspecialchars($data['description']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-save">
                    <i class="fas fa-check-circle me-2"></i> Update Product Details
                </button>

                <a href="products.php" class="btn-back">
                    <i class="fas fa-arrow-left me-1"></i> Back to Product List
                </a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>