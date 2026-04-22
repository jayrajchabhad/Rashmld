<?php
// Include database connection
require 'db.php';

// --- 1. FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

// Fallbacks if database is empty
$primary = $theme['primary_color'] ?? '#d4af37';   
$secondary = $theme['secondary_color'] ?? '#0b1c2d'; 
$accent = $theme['accent_color'] ?? '#22c55e';    

// Fetch all necklaces from the database
$stmt = $conn->prepare("SELECT * FROM products WHERE category='Necklaces'");
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gold Necklaces - Rashmld Jewellery</title>
    <link rel="stylesheet" href="rings.css">

    <style>
        /* ONLY CHANGING COLORS - NO LAYOUT OR HEADER CHANGES */
        
        /* 1. Page Title - Using Secondary Color */
        .page-title h2 {
            color: <?php echo $secondary; ?> !important;
            text-align: center;
            margin-top: 40px;
            font-family: 'Playfair Display', serif;
            position: relative;
        }

        /* 2. FIXING THE UNDERLINE COLOR - Using Primary Color */
        .page-title h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background-color: <?php echo $primary; ?> !important;
            margin: 10px auto;
        }

        /* 3. Product Name - Using Secondary Color */
        .product-card h3 {
            color: <?php echo $secondary; ?> !important;
            font-weight: 600;
        }

        /* 4. Price - Using Primary Color */
        .product-card p:last-child {
            color: <?php echo $primary; ?> !important;
            font-weight: bold;
        }

        /* 5. Hover Overlay (View Details) - Using Accent Color */
        .product-card::before {
            background: <?php echo $accent; ?>e6 !important; 
            color: #ffffff !important;
        }

        /* 6. Card Border on Hover - Using Accent Color */
        .product-link:hover .product-card {
            border-color: <?php echo $accent; ?> !important;
        }

        /* Ensure links remain clean and don't turn blue */
        .product-link {
            text-decoration: none !important;
            color: inherit !important;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="page-title">
    <h2>All Gold Necklaces</h2>
</div>

<section class="products">
    <div class="product-container">
         <?php while ($product = $products->fetch_assoc()): ?>
            <a href="product_detail.php?id=<?= $product['id'] ?>" class="product-link">
                <div class="product-card">
                    <img src="images/<?= htmlspecialchars($product['image']) ?>" 
                        alt="<?= htmlspecialchars($product['name']) ?>">
                        
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <p><?= htmlspecialchars($product['description']) ?></p>
                    <p>Price: ₹<?= number_format($product['price']) ?></p>
                </div>
            </a>
            <?php endwhile; ?>
    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>