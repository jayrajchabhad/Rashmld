<?php
session_start();
require 'db.php';

// --- FETCH THEME SETTINGS ---
// (Redundant as header.php also fetches these, but keeping search-specific ones if needed before header)
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#b08a2e'; 
$secondary = $theme['secondary_color'] ?? '#111111'; 

// Get search query
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Fetch products matching the search
if ($search != "") {
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR category LIKE ? OR description LIKE ? ORDER BY id DESC");
    $like = "%".$search."%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // If no search, show all products
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results | Rashmld Jewellery</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --brand-primary: <?php echo $primary; ?>;
            --brand-secondary: <?php echo $secondary; ?>;
        }

        body { 
            background-color: #fcfbf7; 
            font-family: 'Lato', sans-serif; 
            margin: 0;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 { 
            font-family: 'Playfair Display', serif; 
            text-align: center; 
            color: var(--brand-secondary); 
            font-size: 32px;
            margin-bottom: 40px;
            position: relative;
            padding-bottom: 15px;
        }

        /* Luxury Underline */
        h2::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--brand-primary);
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .product-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .product-card {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, border-color 0.3s ease;
            border: 1px solid #eee;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            border-color: var(--brand-primary);
        }

        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
            text-align: center;
            flex-grow: 1;
        }

        .product-info h3 {
            font-family: 'Playfair Display', serif;
            margin: 10px 0;
            font-size: 20px;
            color: var(--brand-secondary);
        }

        .category-tag {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--brand-primary);
            font-weight: 700;
            display: block;
            margin-bottom: 5px;
        }

        .description {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .price {
            font-size: 18px;
            font-weight: 700;
            color: var(--brand-secondary);
            border-top: 1px solid #f1f1f1;
            padding-top: 15px;
            margin-top: auto;
        }

        .no-results {
            text-align: center;
            padding: 50px;
            font-size: 18px;
            color: #888;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h2>
            <?php echo ($search != "") ? "Search Results for: '".htmlspecialchars($search)."'" : "Our Collection"; ?>
        </h2>

        <?php if($result->num_rows > 0): ?>
            <div class="product-grid">
                <?php while($row = $result->fetch_assoc()): ?>
                    <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="product-link">
                        <div class="product-card">
                            <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <div class="product-info">
                                <span class="category-tag"><?php echo htmlspecialchars($row['category']); ?></span>
                                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                <p class="description"><?php echo htmlspecialchars($row['description']); ?></p>
                                <p class="price">₹<?php echo number_format($row['price']); ?></p>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <p>No products found matching your criteria.</p>
                <a href="index.php" style="color: var(--brand-primary); text-decoration: none; font-weight: bold;">View All Products</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>