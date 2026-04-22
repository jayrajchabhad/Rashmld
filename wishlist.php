<?php
session_start();
require 'db.php'; 

// --- FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#b08d57'; 
$secondary = $theme['secondary_color'] ?? '#1a1a1a'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = $_SESSION['user_id']; 

$sql = "SELECT p.*, l.id as like_id 
        FROM products p 
        JOIN likes l ON p.id = l.product_id 
        WHERE l.user_id = ? 
        ORDER BY l.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist | Rashmld Jewellery</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    :root {
        --brand-primary: <?php echo $primary; ?>;
        --brand-secondary: <?php echo $secondary; ?>;
    }

    .wishlist-wrapper { 
        background-color: #f9f9f9; 
        padding: 80px 0; 
        font-family: 'Lato', sans-serif;
        min-height: 60vh;
    }
    
    .wishlist-container { 
        max-width: 1200px; 
        margin: 0 auto; 
        padding: 0 20px; 
    }
    
    .wishlist-title { 
        font-family: 'Playfair Display', serif; 
        text-align: center; 
        color: var(--brand-secondary); 
        margin-bottom: 40px; 
        font-size: 32px;
    }
    
    .wishlist-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
        gap: 25px; 
    }
    
    .wishlist-item { 
        background: #fff; 
        border-radius: 8px; 
        overflow: hidden; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
        transition: 0.3s; 
        border: 1px solid #eee;
    }

    .wishlist-item:hover {
        border-color: var(--brand-primary);
    }

    .wishlist-img { width: 100%; height: 250px; object-fit: cover; border: none; }
    .wishlist-info { padding: 20px; text-align: center; }
    
    .wishlist-cat { 
        font-size: 11px; 
        color: var(--brand-primary); 
        text-transform: uppercase; 
        letter-spacing: 1px; 
        display: block; 
        margin-bottom: 5px; 
    }
    
    .wishlist-name { 
        font-size: 18px; 
        margin: 5px 0; 
        color: var(--brand-secondary); 
        font-family: 'Playfair Display', serif; 
    }
    
    .wishlist-prc { 
        font-size: 16px; 
        color: var(--brand-secondary); 
        font-weight: bold; 
    }
    
    /* REMOVE BUTTON: Now using Secondary Color instead of Red/Accent */
    .remove-wish-btn { 
        display: block; width: 100%; padding: 12px 0; 
        background: #fff; border: none; border-top: 1px solid #eee; 
        color: var(--brand-secondary); cursor: pointer; font-size: 13px; font-weight: bold;
        transition: 0.3s;
    }

    .remove-wish-btn:hover {
        background: var(--brand-primary);
        color: #fff;
    }

    /* EMPTY STATE BUTTON: Now using Primary Color */
    .btn-shop-more { 
        display: inline-block; 
        color: #fff; 
        background: var(--brand-primary);
        text-decoration: none; 
        font-weight: bold;
        font-size: 15px;
        padding: 12px 30px;
        border-radius: 4px;
        transition: 0.3s;
    }

    .btn-shop-more:hover {
        background: var(--brand-secondary);
        color: #fff;
    }

    .wishlist-empty { 
        text-align: center; 
        padding: 60px 40px; 
        background: white; 
        border-radius: 4px; 
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        max-width: 800px;
        margin: 0 auto;
        border-top: 4px solid var(--brand-primary);
    }

    .empty-icon {
        font-size: 60px;
        color: var(--brand-primary);
        margin-bottom: 20px;
        display: block;
    }

    .wishlist-title { 
        font-family: 'Playfair Display', serif; 
        text-align: center; 
        color: var(--brand-secondary); 
        margin-bottom: 40px; 
        font-size: 32px;
        position: relative;
        padding-bottom: 15px;
    }

    /* Professional Underline using Primary Color */
    .wishlist-title::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px; /* Length of the underline */
        height: 3px; /* Thickness of the underline */
        background-color: var(--brand-primary);
    }
</style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="wishlist-wrapper">
    <div class="wishlist-container">
        <h1 class="wishlist-title">Your Wishlist</h1>
        
        <?php if ($result->num_rows > 0): ?>
            <div class="wishlist-grid">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="wishlist-item" id="item-<?php echo $row['id']; ?>">
                        <a href="product_detail.php?id=<?php echo $row['id']; ?>" style="text-decoration:none;">
                            <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="" class="wishlist-img">
                            <div class="wishlist-info">
                                <span class="wishlist-cat"><?php echo htmlspecialchars($row['category']); ?></span>
                                <h3 class="wishlist-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                                <p class="wishlist-prc">₹<?php echo number_format($row['price']); ?></p>
                            </div>
                        </a>
                        <button class="remove-wish-btn" onclick="removeFromWishlist(<?php echo $row['id']; ?>)">
                            ✕ Remove from Wishlist
                        </button>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="wishlist-empty">
                <span class="empty-icon"><i class="fa-regular fa-heart"></i></span>
                <p>Your wishlist is currently empty.</p>
                <a href="index.php" class="btn-shop-more">Start Shopping</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include 'footer.php'; ?>

<script>
function removeFromWishlist(productId) {
    if(confirm('Remove this item from your wishlist?')) {
        $.ajax({
            url: 'handle_like.php',
            type: 'POST',
            data: { product_id: productId },
            success: function(response) {
                $("#item-" + productId).fadeOut(300, function() {
                    $(this).remove();
                    if($(".wishlist-item").length == 0) {
                        location.reload();
                    }
                });
            }
        });
    }
}
</script>

</body>
</html>