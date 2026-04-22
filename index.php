<?php
session_start();
require 'db.php'; 

// --- 1. FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

// Fallbacks if the database table is empty
$primary = $theme['primary_color'] ?? '#d4af37';   // Gold/Main
$secondary = $theme['secondary_color'] ?? '#0b1c2d'; // Navy/Backgrounds
$accent = $theme['accent_color'] ?? '#22c55e';    // Highlights/Details Button

// --- 2. FETCH PRODUCTS ---
$query = "SELECT * FROM products ORDER BY id DESC LIMIT 8";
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
    <title>Rashmld Jewellery | Luxury Collections</title>
    
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: <?php echo $secondary; ?>;
            --gold: <?php echo $primary; ?>;
            --accent: <?php echo $accent; ?>;
        }

        /* Applying the Secondary color to the header/footer */
        .header, .footer {
            background: var(--navy) !important;
        }

        /* Applying the Primary color to prices and titles */
        .product-card p {
            color: var(--gold) !important;
        }

        /* --- APPLYING ACCENT COLOR TO THE DETAIL BUTTON/VIEW --- */
        /* This targets the "View Details" box that pops up on hover */
        .product-card::before {
            background: <?php echo $accent; ?>e6 !important; /* Adding 'e6' for 90% opacity */
            color: #fff !important;
        }

        /* Border hover effect using Accent Color */
        .product-card:hover {
            border-color: var(--accent) !important;
            box-shadow: 0 15px 30px <?php echo $accent; ?>33 !important; /* '33' is 20% opacity */
        }

        /* Applying Accent to the bottom "See All" button hover */
        .btn-cart:hover {
            background: var(--accent) !important;
            border-color: var(--accent) !important;
            color: #fff !important;
        }

        /* Heading underlines using Primary color */
        .products h2::after {
            background: var(--gold) !important;
        }

        /* General search form styling */
        .search-form button {
            background: var(--navy) !important;
            color: var(--gold) !important;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="products">
    <h2 style="text-align:center;">Gold Jewellery</h2>

    <div class="product-container">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($product = mysqli_fetch_assoc($result)) : ?>
                <a href="product_detail.php?id=<?= $product['id']; ?>" class="product-card">
                    <div class="product-img-wrapper">
                        <img src="images/<?= htmlspecialchars($product['image']); ?>" 
                             alt="<?= htmlspecialchars($product['name']); ?>">
                    </div>
                    <h3><?= htmlspecialchars($product['name']); ?></h3>
                    <p>₹<?= number_format($product['price']); ?></p>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; grid-column: 1 / -1;">No products found.</p>
        <?php endif; ?>
    </div>

    <div style="text-align:center; margin-top:50px;">
        <a href="all_products.php" class="btn-cart">See All Products</a>
    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>