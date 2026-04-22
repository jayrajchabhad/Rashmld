<?php
session_start();
require 'db.php';

/* ===============================
   GET SEARCH & CATEGORY
================================ */
$category = isset($_GET['category']) ? $_GET['category'] : '';
$search   = isset($_GET['search']) ? trim($_GET['search']) : '';

/* ===============================
   MAIN PRODUCTS QUERY
================================ */
$sql = "SELECT * FROM products WHERE 1";
$params = [];
$types = "";

if ($category != "") {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

if ($search != "") {
    $sql .= " AND (name LIKE ? OR category LIKE ? OR description LIKE ?)";
    $like = "%$search%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= "sss";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

/* ===============================
   MORE PRODUCTS (AMAZON STYLE)
================================ */
$more = $conn->query("SELECT * FROM products ORDER BY RAND() LIMIT 8");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Products | Rashmld Jewellery</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="product.css">


</head>

<body>

<header class="header">
    <h1>Rashmld Jewellery</h1>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>
    </div>
</header>

<!-- SEARCH -->
<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search jewellery...">
        <button>Search</button>
    </form>
</div>

<!-- PRODUCTS -->
<div class="product-container">
<?php while($p = $result->fetch_assoc()): ?>
    <div class="product-card">
        <a href="product_detail.php?id=<?= $p['id'] ?>">
            <img src="images/<?= $p['image'] ?>">
        </a>
        <h3><?= $p['name'] ?></h3>
        <p>₹<?= number_format($p['price'],2) ?></p>
        <button class="btn add-to-cart" data-id="<?= $p['id'] ?>">Add to Cart</button>
    </div>
<?php endwhile; ?>
</div>

<!-- MORE PRODUCTS -->
<section class="more-products">
<h2>You May Also Like</h2>
<div class="more-container">
<?php while($m = $more->fetch_assoc()): ?>
    <a href="product_detail.php?id=<?= $m['id'] ?>" class="more-card">
        <img src="images/<?= $m['image'] ?>">
        <h4><?= $m['name'] ?></h4>
        <p>₹<?= number_format($m['price'],2) ?></p>
    </a>
<?php endwhile; ?>
</div>
</section>

<script>
$('.add-to-cart').click(function(){
    let id = $(this).data('id');
    $.post('ajax_add_to_cart.php',{id:id},function(){
        alert('Product added to cart!');
    });
});
</script>

</body>
</html>
