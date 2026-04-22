<?php
// 1. Start the session to access cart data
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Fetch Theme Colors from Database (Optional: If this is an included file, ensure $primary/$secondary are available)
require_once 'db.php';
$theme_res = $conn->query("SELECT * FROM site_settings WHERE id=1");
$theme = $theme_res->fetch_assoc();

$primary = $theme['primary_color'] ?? '#b08a2e';   // Gold
$secondary = $theme['secondary_color'] ?? '#111111'; // Dark/Navy
$accent = $theme['accent_color'] ?? '#f1f1f1';    // Light BG/Hover

$count = 0;
if (isset($_SESSION['cart'])) {
    $count = count($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <style>
        :root {
            --primary-theme: <?php echo $primary; ?>;
            --secondary-theme: <?php echo $secondary; ?>;
            --accent-theme: <?php echo $accent; ?>;
        }

        body { margin: 0; background: #fafafa; font-family: 'Poppins', system-ui; }
        
        /* PREMIUM HEADER SHADOW */
        header { 
            background: white; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.08); 
            position: sticky; 
            top: 0; 
            z-index: 999; 
        }
        
        .top-msg {
            background: var(--secondary-theme); 
            color: #fff; 
            text-align: center;
            padding: 8px; 
            font-size: 11px; 
            letter-spacing: 2px;
            font-weight: 500;
        }

        /* LOGO SECTION */
        .logo-section { text-align: center; padding: 20px 0 10px; }
        .logo-section h1 { 
            margin: 0; 
            font-size: 32px; 
            font-weight: 800; 
            letter-spacing: 3px; 
            text-transform: uppercase; 
            color: var(--secondary-theme);
        }
        .logo-section span { 
            font-size: 11px; 
            letter-spacing: 6px; 
            color: var(--primary-theme); 
            font-weight: 600;
        }

        /* NAVBAR & HOVER LINE ANIMATION */
        .navbar { border-top: 1px solid #f0f0f0; border-bottom: 1px solid #f0f0f0; padding: 0; }
        
        .nav-link {
            color: var(--secondary-theme) !important; 
            font-weight: 600; 
            font-size: 13px;
            letter-spacing: 1px; 
            text-transform: uppercase; 
            padding: 15px 20px !important;
            position: relative;
            transition: 0.3s;
        }

        /* The animated line under nav items */
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 10px;
            left: 50%;
            background-color: var(--primary-theme);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 60%;
        }

        .nav-link:hover { color: var(--primary-theme) !important; }

        /* ICONS STYLING */
        .icon-link { 
            color: var(--secondary-theme); 
            font-size: 19px; 
            position: relative; 
            margin-left: 20px; 
            text-decoration: none; 
            transition: transform 0.2s;
            display: inline-block;
        }
        .icon-link:hover { 
            color: var(--primary-theme); 
            transform: translateY(-2px);
        }
        
        .badge-cart {
            position: absolute; top: -8px; right: -10px;
            background: var(--primary-theme); 
            color: white; font-size: 10px;
            padding: 2px 6px; border-radius: 50%; 
            font-weight: bold;
        }

        /* LUXURY SEARCH BOX */
        .search-box { padding: 12px 0; background: #fff; border-bottom: 1px solid #eee; }
        .search-box input { 
            border: 1px solid #eee; 
            border-radius: 30px; 
            padding: 8px 20px;
            text-align: center; 
            font-size: 14px; 
            background: #fdfdfd;
            transition: 0.3s;
        }
        .search-box input:focus { 
            box-shadow: 0 0 10px rgba(0,0,0,0.05); 
            border-color: var(--primary-theme); 
            background: #fff;
        }

        /* LIVE SEARCH DROPDOWN */
        .search-results-dropdown {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 500px;
            background: #fff;
            border: 1px solid #eee;
            border-top: none;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            z-index: 1000;
            display: none;
            border-radius: 0 0 15px 15px;
            overflow: hidden;
            text-align: left;
        }

        .search-result-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            text-decoration: none;
            color: #333;
            transition: 0.2s;
            border-bottom: 1px solid #f9f9f9;
        }

        .search-result-item:last-child { border-bottom: none; }

        .search-result-item:hover {
            background: #f9f9f9;
        }

        .search-result-item img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 15px;
        }

        .search-result-info {
            display: flex;
            flex-direction: column;
        }

        .search-result-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--secondary-theme);
        }

        .search-result-price {
            font-size: 12px;
            color: var(--primary-theme);
            font-weight: bold;
        }

        .view-all-link {
            display: block;
            padding: 12px;
            text-align: center;
            background: #fdfdfd;
            border-top: 1px solid #eee;
            color: var(--primary-theme);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .view-all-link:hover {
            background: var(--primary-theme);
            color: #fff;
        }

        /* Mobile Fixes */
        @media (max-width: 991px) {
            .navbar-collapse { text-align: center; padding: 20px 0; }
            .nav-link::after { display: none; }
            .order-lg-last { margin-top: 15px; justify-content: center; width: 100%; border-top: 1px solid #eee; padding-top: 10px; }
        }
    </style>
</head>

<body>

<header>
    <div class="top-msg">LUXURY & PREMIUM GOLD JEWELLERY</div>

    <div class="logo-section">
        <h1>Rashmld</h1>
        <span>JEWELLERY</span>
    </div>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="mainMenu">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="rings.php">Rings</a></li>
                    <li class="nav-item"><a class="nav-link" href="bangles.php">Bangles</a></li>
                    <li class="nav-item"><a class="nav-link" href="necklaces.php">Necklaces</a></li>
                    <li class="nav-item"><a class="nav-link" href="earrings.php">Earrings</a></li>
                    <li class="nav-item"><a class="nav-link" href="bracelets.php">Bracelets</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <div class="d-flex align-items-center order-lg-last">
                <a href="profile.php" class="icon-link" title="Profile"><i class="fa-regular fa-user"></i></a>
                <a href="orders.php" class="icon-link" title="Orders"><i class="fa-solid fa-bag-shopping"></i></a>
                <a href="wishlist.php" class="icon-link" title="Wishlist"><i class="fa-regular fa-heart"></i></a>
                <a href="cart.php" class="icon-link" title="Cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php if($count > 0): ?>
                        <span class="badge-cart"><?php echo $count; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <div class="search-box">
        <div class="container text-center position-relative">
            <form method="GET" action="search.php" class="d-inline-block w-100" style="max-width:500px;">
                <input type="text" name="search" id="live_search" class="form-control" placeholder="Search for your next masterpiece..." autocomplete="off" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" required>
            </form>
            <div id="search_results" class="search-results-dropdown"></div>
        </div>
    </div>

    <script>
    $(document).ready(function(){
        $("#live_search").keyup(function(){
            var input = $(this).val();
            if(input.length >= 2){
                $.ajax({
                    url: "ajax_search.php",
                    method: "POST",
                    data: {search: input},
                    success: function(data){
                        $("#search_results").html(data).fadeIn();
                    }
                });
            } else {
                $("#search_results").fadeOut();
            }
        });

        $(document).click(function(e){
            if (!$(e.target).closest('.search-box').length) {
                $("#search_results").fadeOut();
            }
        });
    });
    </script>
</header>