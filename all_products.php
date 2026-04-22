<?php
session_start();
require 'db.php'; 

// --- 1. FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

// Fallbacks if the database table is empty
$primary = $theme['primary_color'] ?? '#d4af37';   // Gold
$secondary = $theme['secondary_color'] ?? '#0b1c2d'; // Navy
$accent = $theme['accent_color'] ?? '#22c55e';    // Highlights/Details Button

// --- 2. FETCH ALL PRODUCTS ---
$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - Rashmld Jewellery</title>
    
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: <?php echo $secondary; ?>;
            --gold: <?php echo $primary; ?>;
            --accent: <?php echo $accent; ?>;
        }

        body {
            background-color: #fff; 
            font-family: 'Poppins', sans-serif;
        }

        .products {
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .products h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #000;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 50px;
            text-align: center;
        }

        .products h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: var(--gold) !important;
        }

        .product-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            text-decoration: none;
            text-align: center;
            transition: 0.4s ease;
            background: #fff;
            padding: 0 0 20px 0;
            display: block;
            border: 1px solid transparent;
        }

        .product-img-wrapper {
            position: relative;
            overflow: hidden;
            background: #f9f9f9;
            margin-bottom: 20px;
            aspect-ratio: 1 / 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        /* --- SINGLE VIEW DETAILS BUTTON STYLE --- */
        .view-details-btn {
            position: absolute;
            bottom: -50px; /* Hidden by default */
            left: 50%;
            transform: translateX(-50%);
            background: var(--accent) !important; /* Uses your Accent Color */
            color: #fff !important;
            padding: 10px 20px;
            font-size: 12px;
            font-weight: 500;
            transition: 0.4s;
            text-transform: uppercase;
            border-radius: 4px;
            z-index: 2;
            white-space: nowrap;
        }

        .product-card:hover .view-details-btn {
            bottom: 20px; /* Slides up on hover */
        }

        /* Removed any ::before or ::after overlays that were creating extra buttons */
        .product-card::before, .product-card::after {
            display: none !important;
        }

        .product-card:hover img {
            transform: scale(1.1);
            filter: brightness(0.8);
        }

        .product-card h3 {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .product-card p {
            font-size: 1.2rem;
            color: var(--gold) !important;
            font-weight: 600;
            margin: 0;
        }

        .product-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: 1px solid #eee;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="products">
    <h2>Our Collection</h2>

    <div class="product-container">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($product = mysqli_fetch_assoc($result)): ?>
                <a href="product_detail.php?id=<?= $product['id']; ?>" class="product-card">
                    <div class="product-img-wrapper">
                        <img src="images/<?= htmlspecialchars($product['image']); ?>"
                             alt="<?= htmlspecialchars($product['name']); ?>">
                        <span class="view-details-btn">View Details</span>
                    </div>

                    <h3><?= htmlspecialchars($product['name']); ?></h3>
                    <p>₹<?= number_format($product['price']); ?></p>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; grid-column: 1 / -1;">No products found.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>