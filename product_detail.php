<?php
session_start();
require 'db.php';

// --- FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#b08a2e'; 
$secondary = $theme['secondary_color'] ?? '#000000'; 

/* ===============================
   GET PRODUCT ID
================================ */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = (int) $_GET['id'];

/* ===============================
   CHECK IF LIKED
================================ */
$is_liked = false;
if (isset($_SESSION['user_id'])) {
    $likeCheck = $conn->prepare("SELECT id FROM likes WHERE user_id = ? AND product_id = ?");
    $likeCheck->bind_param("ii", $_SESSION['user_id'], $id);
    $likeCheck->execute();
    if ($likeCheck->get_result()->num_rows > 0) {
        $is_liked = true;
    }
}

/* ===============================
   FETCH PRODUCT
================================ */
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "Product not found!";
    exit;
}

/* ===============================
   ADD TO CART
================================ */
if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php?redirect=product_detail.php?id=" . $id);
        exit;
    }
    $qty = max(1, intval($_POST['quantity']));
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
    $cartMsg = "Product added to cart successfully!";
}

/* ===============================
   ADD REVIEW
================================ */
if (isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php?redirect=product_detail.php?id=" . $id);
        exit;
    }
    $user   = trim($_POST['user_name']);
    $rating = intval($_POST['rating']);
    $review = trim($_POST['review']);

    if ($rating >= 1 && $rating <= 5 && $user && $review) {
        $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_name, rating, review) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $id, $user, $rating, $review);
        $stmt->execute();
        $reviewMsg = "Thank you for your review!";
    }
}

/* ===============================
   FETCH REVIEWS & RATINGS
================================ */
$revStmt = $conn->prepare("SELECT * FROM reviews WHERE product_id = ? ORDER BY created_at DESC");
$revStmt->bind_param("i", $id);
$revStmt->execute();
$reviews = $revStmt->get_result();

$avgStmt = $conn->prepare("SELECT AVG(rating) AS avg_rating, COUNT(*) AS total FROM reviews WHERE product_id = ?");
$avgStmt->bind_param("i", $id);
$avgStmt->execute();
$ratingData = $avgStmt->get_result()->fetch_assoc();

/* ===============================
   MORE PRODUCTS
================================ */
$cat = $product['category'];
$more = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 6");
$more->bind_param("si", $cat, $id);
$more->execute();
$moreProducts = $more->get_result();

/* ===============================
   CHECK IF PURCHASED (FOR REVIEW)
================================ */
$canReview = false;
if (isset($_SESSION['user_id'])) {
    $checkPurchase = $conn->prepare("
        SELECT o.id 
        FROM orders o 
        JOIN order_items oi ON o.id = oi.order_id 
        WHERE o.user_id = ? 
        AND oi.product_id = ? 
        AND o.status = 'Delivered'
        LIMIT 1
    ");
    $checkPurchase->bind_param("ii", $_SESSION['user_id'], $id);
    $checkPurchase->execute();
    if ($checkPurchase->get_result()->num_rows > 0) {
        $canReview = true;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> | Rashmld Jewellery</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="product.css">

    <style>
        :root {
            --brand-primary: <?php echo $primary; ?>;
            --brand-secondary: <?php echo $secondary; ?>;
        }

        .error { color: #e74c3c; font-size: 13px; display: block; margin-top: 4px; font-weight: 600; }
        
        .success { 
            background: #fffdf9; color: var(--brand-primary); padding: 15px; 
            text-align: center; border: 1px solid var(--brand-primary); border-radius: 4px; 
            margin: 20px auto; max-width: 1100px; font-weight: 600; 
        }

        /* PREMIUM WISHLIST BUTTON */
        .product-info { position: relative; padding-top: 20px; }
        .product-info h1 { font-family: 'Playfair Display', serif; color: var(--brand-secondary); }
        .product-info .price { color: var(--brand-primary); font-size: 24px; font-weight: 700; }
        
        .heart-icon-only {
            position: absolute;
            top: 10px;
            right: 0;
            background: #fff;
            border: 1px solid #eee;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            outline: none;
            text-decoration: none;
            font-size: 20px;
            color: #ccc;
        }

        .heart-icon-only:hover {
            transform: scale(1.1);
            border-color: var(--brand-primary);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .heart-icon-only.liked {
            color: #e74c3c;
            border-color: #fceae9;
        }
/* --- UPDATED ADD TO CART SECTION --- */
        .product-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 30px;
            justify-content: flex-start; /* Ensures everything starts from the left */
        }

        .quantity-wrapper {
            display: flex;
            align-items: center;
            border: 1px solid #e0e0e0;
            background: #fff;
            height: 48px;
            flex-shrink: 0; /* Prevents the box from being squeezed */
        }

        .qty-btn {
            background: none;
            border: none;
            width: 40px;
            height: 100%;
            cursor: pointer;
            font-size: 18px;
            color: var(--brand-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .qty-btn:hover { background: #f9f9f9; color: var(--brand-primary); }

        .qty-input {
            width: 50px;
            height: 100%;
            border: none;
            border-left: 1px solid #e0e0e0;
            border-right: 1px solid #e0e0e0;
            text-align: center;
            font-weight: 600;
            font-size: 15px;
            color: var(--brand-secondary) !important;
            background: #fff;
        }

        .btn-cart-luxury {
            background: var(--brand-secondary);
            color: #fff;
            border: none;
            padding: 0 40px;
            height: 48px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600; /* Made slightly bolder for premium feel */
            font-size: 13px;
            cursor: pointer;
            transition: 0.3s;
            border-radius: 4px; /* Added slight radius to match review button */
            
            /* FIX: Set a standard width instead of filling the screen */
            flex-grow: 0; 
            width: fit-content;
            min-width: 200px; 
        }

        .btn-cart-luxury:hover { 
            background: var(--brand-primary); 
            transform: translateY(-2px); /* Subtle lift effect */
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* REVIEWS */
      /* --- CUSTOMER REVIEWS FIX --- */
.reviews h2 { 
    font-family: 'Playfair Display', serif; 
    text-align: center; /* Center the text */
    color: var(--brand-secondary);
    position: relative;
    padding-bottom: 20px;
    margin-bottom: 30px;
}

/* Perfect Centered Underline */
.reviews h2::after {
    content: ""; 
    position: absolute; 
    bottom: 0; 
    left: 50%; /* Position at middle */
    transform: translateX(-50%); /* Offset by half width to center perfectly */
    width: 60px; 
    height: 3px; 
    background: var(--brand-primary);
}

/* Elegant Button Size (Not too big) */
.review-form button {
    background: var(--brand-secondary);
    color: white;
    padding: 12px 40px; /* Reduced width padding */
    border: none;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: 0.3s;
    display: block;
    margin: 20px auto 0; /* Centers the button and gives it space */
    width: fit-content; /* Prevents button from stretching full width */
    border-radius: 4px;
}

.review-form button:hover { 
    background: var(--brand-primary);
    transform: translateY(-2px);
}
        .review-form button:hover { background: var(--brand-primary); }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<?php if(isset($cartMsg)): ?>
    <div class="success"><?= $cartMsg ?></div>
<?php endif; ?>

<section class="product-detail">
    <div class="product-detail-container">
        <div class="product-image">
            <img src="images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        </div>

        <div class="product-info">
            <?php if(isset($_SESSION['user_id'])): ?>
                <button type="button" id="likeBtn" class="heart-icon-only <?= $is_liked ? 'liked' : '' ?>" onclick="toggleLike(<?= $id ?>)">
                    <i class="<?= $is_liked ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                </button>
            <?php else: ?>
                <a href="login.php?redirect=product_detail.php?id=<?= $id ?>" class="heart-icon-only">
                    <i class="fa-regular fa-heart"></i>
                </a>
            <?php endif; ?>

            <h1><?= htmlspecialchars($product['name']) ?></h1>
            <p class="price">₹<?= number_format($product['price']) ?></p>

            <?php if ($ratingData['total'] > 0): ?>
                <p class="rating">
                    <span style="color: var(--brand-primary);">★</span> <?= number_format($ratingData['avg_rating'], 1) ?>/5
                    <span style="color: #777; font-size: 13px;">(<?= $ratingData['total'] ?> reviews)</span>
                </p>
            <?php endif; ?>

            <p class="description"><?= htmlspecialchars($product['description']) ?></p>

            <form method="POST">
                <div class="product-actions">
                    <div class="quantity-wrapper">
                        <button type="button" class="qty-btn minus">−</button>
                        <input type="number" name="quantity" value="1" min="1" class="qty-input" readonly>
                        <button type="button" class="qty-btn plus">+</button>
                    </div>
                    <button type="submit" class="btn-cart-luxury" name="add_to_cart">Add to Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="more-products">
    <h2>You May Also Like</h2>
    <div class="more-container">
        <?php while($m = $moreProducts->fetch_assoc()): ?>
        <a href="product_detail.php?id=<?= $m['id'] ?>" class="more-card" style="text-decoration:none;">
            <img src="images/<?= htmlspecialchars($m['image']) ?>" alt="">
            <h4 style="color: var(--brand-secondary);"><?= htmlspecialchars($m['name']) ?></h4>
            <p style="color: var(--brand-primary); font-weight: bold;">₹<?= number_format($m['price']) ?></p>
        </a>
        <?php endwhile; ?>
    </div>
</section>

<section class="reviews">
    <h2>Customer Reviews</h2>
    <?php if(isset($reviewMsg)): ?>
        <p class="success"><?= $reviewMsg ?></p>
    <?php endif; ?>

    <?php if(isset($_SESSION['user_id'])): ?>
        <?php if($canReview): ?>
            <form method="POST" class="review-form" id="reviewForm">
                <input type="text" name="user_name" id="user_name" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" placeholder="Your Name">
                <span class="error" id="nameError"></span>

                <select name="rating" id="rating">
                    <option value="">Select Rating</option>
                    <option value="5">★★★★★ (5)</option>
                    <option value="4">★★★★☆ (4)</option>
                    <option value="3">★★★☆☆ (3)</option>
                    <option value="2">★★☆☆☆ (2)</option>
                    <option value="1">★☆☆☆☆ (1)</option>
                </select>
                <span class="error" id="ratingError"></span>

                <textarea name="review" id="review" placeholder="Share your experience..."></textarea>
                <span class="error" id="reviewError"></span>

                <button type="submit" name="submit_review">Submit Review</button>
            </form>
        <?php else: ?>
            <div class="text-center mt-4 p-4 border rounded bg-light">
                <i class="fa-solid fa-circle-info text-muted mb-2" style="font-size: 24px;"></i>
                <p class="text-muted mb-0">Only verified purchasers of this item can leave a review.</p>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="text-center mt-4">
            <a href="login.php?redirect=product_detail.php?id=<?= $id ?>" class="btn-cart-luxury" style="display:inline-block; text-align:center; text-decoration:none; line-height: 48px;">Login to Review</a>
        </div>
    <?php endif; ?>
</section>

<?php include 'footer.php'; ?>

<script>
    document.querySelector(".plus").addEventListener("click", function() {
        let input = document.querySelector(".qty-input");
        input.value = parseInt(input.value) + 1;
    });

    document.querySelector(".minus").addEventListener("click", function() {
        let input = document.querySelector(".qty-input");
        if (input.value > 1) {
            input.value = parseInt(input.value) - 1;
        }
    });

    $(document).ready(function(){
        $("#reviewForm").submit(function(e){
            let valid = true;
            let name = $("#user_name").val().trim();
            let rating = $("#rating").val();
            let review = $("#review").val().trim();

            $(".error").text("");

            if(name === "" || name.length < 3){
                $("#nameError").text("Name must be at least 3 characters");
                valid = false;
            }
            if(rating === ""){
                $("#ratingError").text("Please select a rating");
                valid = false;
            }
            if(review === "" || review.length < 10){
                $("#reviewError").text("Review must be at least 10 characters");
                valid = false;
            }

            if(!valid) e.preventDefault();
        });
    });

    function toggleLike(productId) {
        const btn = $("#likeBtn");
        const icon = btn.find('i');

        $.ajax({
            url: 'handle_like.php',
            type: 'POST',
            data: { product_id: productId },
            success: function(response) {
                let res = JSON.parse(response);
                if(res.status === 'success') {
                    if(res.action === 'liked') {
                        btn.addClass('liked');
                        icon.removeClass('fa-regular').addClass('fa-solid');
                    } else {
                        btn.removeClass('liked');
                        icon.removeClass('fa-solid').addClass('fa-regular');
                    }
                }
            }
        });
    }
</script>

</body>
</html>