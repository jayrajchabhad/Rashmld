<?php
// --- FETCH THEME SETTINGS ---
// Only fetch if $conn is available, otherwise use defaults
if (isset($conn)) {
    $theme_res = $conn->query("SELECT * FROM site_settings WHERE id=1");
    $theme = $theme_res->fetch_assoc();
}

$primary = $theme['primary_color'] ?? '#b08a2e';   // Gold
$secondary = $theme['secondary_color'] ?? '#111111'; // Navy/Dark
?>

<style>
    :root {
        --footer-bg: <?php echo $secondary; ?>;
        --footer-text: #ffffff;
        --footer-accent: <?php echo $primary; ?>;
    }

    .custom-footer {
        background-color: var(--footer-bg);
        color: var(--footer-text);
        border-top: 3px solid var(--footer-accent);
        padding: 60px 0 30px;
        margin-top: 80px;
    }

    .footer-brand h4 {
        color: var(--footer-accent);
        font-family: 'Playfair Display', serif;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 700;
    }

    .footer-title {
        color: #ffffff;
        font-size: 1.1rem;
        position: relative;
        padding-bottom: 10px;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 2px;
        background: var(--footer-accent);
    }

    .footer-link {
        transition: 0.3s;
        display: block;
        margin-bottom: 10px;
        color: rgba(255,255,255,0.7) !important;
        font-size: 14px;
    }

    .footer-link:hover {
        color: var(--footer-accent) !important;
        padding-left: 8px;
    }

    .contact-info p {
        color: rgba(255,255,255,0.7);
        font-size: 14px;
        margin-bottom: 12px;
    }

    .contact-info i {
        color: var(--footer-accent);
        width: 25px;
    }

    .social-icons a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        background: rgba(255,255,255,0.1);
        color: white;
        border-radius: 50%;
        margin-right: 10px;
        transition: 0.3s;
        text-decoration: none;
    }

    .social-icons a:hover {
        background: var(--footer-accent);
        color: white;
        transform: translateY(-3px);
    }

    .copyright {
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 25px;
        margin-top: 40px;
        font-size: 13px;
        color: rgba(255,255,255,0.5);
    }
</style>

<footer class="custom-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4 footer-brand">
                <h4 class="mb-3">Rashmld Jewellery</h4>
                <p class="small opacity-75">Crafting timeless elegance and luxury gold masterpieces for your most precious moments.</p>
                <div class="social-icons mt-4">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>

            <div class="col-md-3 offset-md-1 mb-4">
                <h5 class="footer-title">Quick Navigation</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="footer-link text-decoration-none">Home Collection</a></li>
                    <li><a href="profile.php" class="footer-link text-decoration-none">My Account</a></li>
                    <li><a href="orders.php" class="footer-link text-decoration-none">Track Orders</a></li>
                    <li><a href="cart.php" class="footer-link text-decoration-none">Shopping Cart</a></li>
                    <li><a href="wishlist.php" class="footer-link text-decoration-none">My Wishlist</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4 contact-info">
                <h5 class="footer-title">Get In Touch</h5>
                <p><i class="fa-solid fa-location-dot"></i> Rajkot, Gujarat, India</p>
                <p><i class="fa-solid fa-phone"></i> +91 11111 22222</p>
                <p><i class="fa-solid fa-envelope"></i> rashmldjewellery@gmail.com</p>
                <p><i class="fa-solid fa-clock"></i> Mon - Sat: 10:00 AM - 08:00 PM</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12 text-center copyright">
                <p>&copy; <?php echo date("2026"); ?> <strong>Rashmld Jewellery</strong>. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>