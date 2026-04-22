<?php
session_start();
require 'db.php';

// --- FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#b08d57'; 
$secondary = $theme['secondary_color'] ?? '#1a1a1a'; 

/* ===============================
   1. QUANTITY & REMOVE LOGIC
================================ */
if (isset($_GET['update']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['update'];
    if (isset($_SESSION['cart'][$id])) {
        if ($action === 'inc') {
            $_SESSION['cart'][$id]++;
        } elseif ($action === 'dec' && $_SESSION['cart'][$id] > 1) {
            $_SESSION['cart'][$id]--;
        }
    }
    header("Location: cart.php");
    exit();
}

if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit();
}

/* ===============================
   2. FETCH DATA
================================ */
$cart_items = [];
$total_price = 0;

if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $qty = $_SESSION['cart'][$row['id']];
            if (is_array($qty)) {
                $qty = $qty['quantity'] ?? 1;
                $_SESSION['cart'][$row['id']] = $qty; // Update session to correct format
            }
            $row['quantity'] = $qty;
            $row['total'] = $row['price'] * $qty;
            $total_price += $row['total'];
            $cart_items[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Rashmld Jewellery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-primary: <?php echo $primary; ?>;
            --brand-secondary: <?php echo $secondary; ?>;
        }

        /* --- General Page Style --- */
        .cart-wrapper { 
            background-color: #fcfbf7; 
            padding: 80px 0; 
            font-family: 'Lato', sans-serif;
            min-height: 60vh;
        }
        
        .cart-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        .cart-title { 
            font-family: 'Playfair Display', serif; 
            text-align: center; 
            color: var(--brand-secondary); 
            margin-bottom: 40px; 
            font-size: 32px;
            position: relative;
            padding-bottom: 15px;
        }

        /* Luxury Underline */
        .cart-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--brand-primary);
        }

        /* --- Empty State --- */
        .cart-empty-box { 
            text-align: center; 
            padding: 60px 40px; 
            background: white; 
            border-radius: 4px; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.03);
            max-width: 800px;
            margin: 0 auto;
            border-top: 4px solid var(--brand-primary);
        }
        .empty-icon { font-size: 50px; color: var(--brand-primary); margin-bottom: 20px; display: block; }
        .cart-empty-box p { font-size: 16px; color: #555; margin-bottom: 15px; }
        
        .btn-start-shopping { 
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
        .btn-start-shopping:hover { background: var(--brand-secondary); color: #fff; }

        /* --- Table Styling --- */
        .table-card { background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #eee; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .cart-img { width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #eee; }
        
        .qty-stepper { display: flex; border: 1px solid #ddd; border-radius: 4px; width: fit-content; background: #fff; overflow: hidden; }
        .qty-stepper a { padding: 5px 15px; background: #f8f8f8; color: var(--brand-secondary); text-decoration: none; font-weight: bold; transition: 0.2s; }
        .qty-stepper a:hover { background: var(--brand-primary); color: #fff; }
        .qty-stepper span { padding: 5px 15px; min-width: 40px; text-align: center; font-weight: bold; color: var(--brand-secondary); }
        .disabled-link { pointer-events: none; opacity: 0.4; }

        /* --- Checkout Section --- */
        .grand-total-price { font-size: 32px; color: var(--brand-secondary); font-family: 'Playfair Display', serif; display: block; }
        
        .btn-checkout {
            background-color: var(--brand-primary); 
            color: #fff; 
            border: none; 
            padding: 15px 45px;
            font-size: 14px; 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 2px;
            transition: 0.4s; 
            text-decoration: none; 
            display: inline-block;
            border-radius: 4px;
        }
        .btn-checkout:hover { background-color: var(--brand-secondary); color: #fff; transform: translateY(-2px); }
        
        .text-primary-theme { color: var(--brand-primary) !important; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="cart-wrapper">
    <div class="cart-container">
        
        <h1 class="cart-title">Your Shopping Cart</h1>

        <?php if (empty($cart_items)): ?>
            <div class="cart-empty-box">
                <span class="empty-icon"><i class="fa-solid fa-cart-shopping"></i></span>
                <p>Your cart is currently empty.</p>
                <a href="index.php" class="btn-start-shopping">Start Shopping</a>
            </div>

        <?php else: ?>
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-uppercase" style="font-size: 12px; letter-spacing: 1px; color: #888; border-bottom: 2px solid #f4f4f4;">
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="images/<?= $item['image'] ?>" class="cart-img me-3">
                                        <div>
                                            <span class="fw-bold d-block" style="color: var(--brand-secondary);"><?= htmlspecialchars($item['name']) ?></span>
                                            <small class="text-primary-theme text-uppercase" style="font-size: 10px; font-weight: bold;"><?= htmlspecialchars($item['category']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>₹<?= number_format($item['price']) ?></td>
                                <td>
                                    <div class="qty-stepper">
                                        <a href="cart.php?update=dec&id=<?= $item['id'] ?>" 
                                           class="<?= ($item['quantity'] <= 1) ? 'disabled-link' : '' ?>">-</a>
                                        <span><?= $item['quantity'] ?></span>
                                        <a href="cart.php?update=inc&id=<?= $item['id'] ?>">+</a>
                                    </div>
                                </td>
                                <td class="fw-bold" style="color: var(--brand-secondary);">₹<?= number_format($item['total']) ?></td>
                                <td class="text-end">
                                    <a href="cart.php?remove=<?= $item['id'] ?>" style="color: #ccc; transition: 0.3s;" onmouseover="this.style.color='var(--brand-primary)'" onmouseout="this.style.color='#ccc'" onclick="return confirm('Remove item?')">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-5 align-items-end">
                    <div class="col-md-6">
                        <a href="index.php" class="text-muted text-decoration-none small" style="transition: 0.3s;" onmouseover="this.style.color='var(--brand-primary)'" onmouseout="this.style.color='#6c757d'">
                            <i class="fa-solid fa-arrow-left me-2"></i> Continue Shopping
                        </a>
                    </div>
                    <div class="col-md-6 text-end">
                        <span class="text-muted text-uppercase small letter-spacing-1">Estimated Total</span>
                        <span class="grand-total-price mb-3">₹<?= number_format($total_price) ?></span>
                        <a href="checkout.php" class="btn-checkout">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>