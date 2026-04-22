<?php 
include 'header.php'; 
require __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Handle image upload to your specific XAMPP path
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Your local XAMPP directory
        $target_dir = "C:/xampp/htdocs/Phoprojject/images/";
        
        // Create folder if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Generate unique filename to prevent overwriting
        $file_ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $image_name = time() . "_" . uniqid() . "." . $file_ext;
        $target_file = $target_dir . $image_name;

        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    // Prepared statement matching jewellery_db: products (name, category, price, image, description)
    $stmt = $conn->prepare("INSERT INTO products(name, category, price, image, description) VALUES(?,?,?,?,?)");
    $stmt->bind_param("ssdss", $name, $cat, $price, $image_name, $description);
    $stmt->execute();

    echo "<script>window.location='products.php';</script>";
}
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    body {
        background-color: #f1f5f9;
        font-family: 'Inter', sans-serif;
    }

    .form-wrapper {
        max-width: 600px;
        margin: 50px auto;
        background: #ffffff;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }

    h3 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: 700;
        color: #1e293b;
        letter-spacing: -1px;
    }

    .form-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control {
        width: 100%;
        padding: 12px 18px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        background-color: #f8fafc;
        box-sizing: border-box;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #667eea;
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    /* Image Preview */
    #preview-img {
        width: 100%;
        max-height: 200px;
        object-fit: contain;
        border-radius: 12px;
        margin-bottom: 20px;
        display: none;
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
    }

    .btn-save {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 15px;
        font-size: 16px;
        font-weight: 700;
        border-radius: 12px;
        cursor: pointer;
        width: 100%;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(118, 75, 162, 0.3);
    }
</style>

<div class="form-wrapper">
    <h3>Add New Jewellery</h3>
    <form method="POST" enctype="multipart/form-data">
        
        <label class="form-label">Product Name</label>
        <input class="form-control" name="name" placeholder="Enter name (e.g. Gold Ring)" required>

        <label class="form-label">Category</label>
        <input class="form-control" name="category" placeholder="e.g. Ring, Necklace, Bangle" required>

        <label class="form-label">Price (₹)</label>
        <input class="form-control" name="price" placeholder="0.00" type="number" step="0.01" required>

        <label class="form-label">Product Image</label>
        <img id="preview-img" src="#" alt="Preview">
        <input class="form-control" type="file" name="image" id="file-input" accept="image/*" required>

        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" placeholder="Describe the jewellery craftsmanship..." rows="4" required></textarea>

        <button type="submit" class="btn-save">Add Product to Inventory</button>
    </form>
</div>

<script>
    // Live image preview logic
    const fileInput = document.getElementById('file-input');
    const previewImg = document.getElementById('preview-img');

    fileInput.onchange = evt => {
        const [file] = fileInput.files;
        if (file) {
            previewImg.src = URL.createObjectURL(file);
            previewImg.style.display = 'block';
        }
    }
</script>

<?php include 'footer.php'; ?>