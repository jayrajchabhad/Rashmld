<?php
// Include database connection
require 'db.php';

// --- 1. FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

// Fallbacks if database is empty
$primary   = $theme['primary_color']   ?? '#b08a2e'; // Color 1: Gold/Brand
$secondary = $theme['secondary_color'] ?? '#1a1a1a'; // Color 2: Deep Dark
$accent    = $theme['accent_color']    ?? '#22c55e'; // Color 3: Interactive Accent
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Rashmld Jewellery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --brand-gold: <?php echo $primary; ?>;
            --brand-dark: <?php echo $secondary; ?>;
            --brand-accent: <?php echo $accent; ?>;
        }

        /* Hero Section - Professional & Moody */
        .about-hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.5)), 
                        url('images/necklace4.jpg');
            background-size: cover;
            background-position: center;
            height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            border-bottom: 4px solid var(--brand-gold);
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        /* Divider Design - Fixed with Primary Color */
        .divider {
            width: 70px;
            height: 3px;
            background: var(--brand-gold);
            margin: 20px auto;
        }

        /* Card Section - Using Accent Color for Icons */
        .feature-card {
            border: none;
            background: #ffffff;
            transition: all 0.4s ease;
            border-bottom: 3px solid transparent;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-bottom: 3px solid var(--brand-accent); /* Color 3 */
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--brand-gold); /* Icons start with Color 1 */
            transition: 0.3s;
        }

        .feature-card:hover .feature-icon {
            color: var(--brand-accent); /* Change to Color 3 on hover */
        }

        /* Philosophy Section - Professional Layout */
        .philosophy-section {
            background-color: #fdfdfd;
            padding: 80px 0;
            border-top: 1px solid #eee;
        }

        .section-tagline {
            color: var(--brand-gold);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1.5px;
            font-size: 0.9rem;
        }

        .text-dark-custom {
            color: var(--brand-dark);
        }

        /* Image Shadow Styling */
        .img-premium {
            border-left: 10px solid var(--brand-gold);
            padding-left: 15px;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="about-hero">
    <div class="container">
        <h1 class="display-3 fw-bold hero-title">Our Legacy</h1>
        <div class="divider"></div>
        <p class="lead opacity-75">Crafting emotions into gold since 1976</p>
    </div>
</div>

<div class="container my-5 py-4">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <span class="section-tagline">Excellence in Craft</span>
            <h2 class="display-5 fw-bold text-dark-custom mt-2">The Rashmld Philosophy</h2>
            <p class="mt-4 fs-5 text-muted leading-relaxed">
                At Rashmld Jewellery, we believe jewellery is more than an accessory—it is a piece of your history. 
                Our journey began with a simple promise: to provide <strong style="color: var(--brand-gold);">purity that shines</strong> and 
                <strong style="color: var(--brand-dark);">designs that resonate</strong>.
            </p>
            <p class="fs-6 text-muted">
                Every curve, stone, and polish is overseen by master artisans who blend traditional 
                Vedic techniques with contemporary aesthetics.
            </p>
        </div>
        <div class="col-lg-6 text-center">
            <img src="images/necklace.jpg" 
                 alt="Craftsmanship" class="img-fluid rounded shadow-lg img-premium" style="height: 500px; object-fit: cover;">
        </div>
    </div>
</div>

<div class="philosophy-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark-custom">The Three Pillars</h2>
            <div class="divider"></div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 feature-card p-4">
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <span class="feature-icon">✦</span>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: var(--brand-dark);">24K Purity</h4>
                        <p class="text-muted small">BIS Hallmarked gold ensuring your investment is as real as your memories.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 feature-card p-4">
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <span class="feature-icon">✎</span>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: var(--brand-dark);">Bespoke Art</h4>
                        <p class="text-muted small">From sketch to reality, we create custom pieces tailored to your unique story.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 feature-card p-4">
                    <div class="card-body text-center">
                        <div class="mb-4">
                            <span class="feature-icon">♥</span>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: var(--brand-dark);">Ethical Sourcing</h4>
                        <p class="text-muted small">Conflict-free gems and responsibly sourced metals for a beautiful future.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-5"></div>

<?php include 'footer.php'; ?>

</body>
</html>