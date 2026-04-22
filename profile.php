<?php
session_start();
require_once "db.php";   // safer than include

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// --- FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#b08a2e'; // Color 1
$secondary = $theme['secondary_color'] ?? '#1a2a40'; // Color 2
$accent    = $theme['accent_color']    ?? '#22c55e'; // Color 3

$user_id = $_SESSION['user_id'];

// Use prepared statement (SECURE)
$stmt = mysqli_prepare($conn, "SELECT full_name, email, mobile, birthdate, gender FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
} else {
    header("Location: logout.php");
    exit();
}
?>

<?php include 'header.php'; ?>

<style>
    :root {
        --brand-gold: <?php echo $primary; ?>;
        --brand-dark: <?php echo $secondary; ?>;
        --brand-accent: <?php echo $accent; ?>;
    }
    body {
        background: #fcfbf7;
        font-family: 'Inter', sans-serif;
    }
    .profile-card-unified {
        max-width: 600px;
        margin: 60px auto;
        padding: 40px;
        background: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border-radius: 8px;
        border-top: 4px solid var(--brand-gold);
    }
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 25px;
        color: var(--brand-dark);
        border-left: 4px solid var(--brand-accent);
        padding-left: 12px;
        line-height: 1;
    }
    .info-group {
        margin-bottom: 20px;
    }
    .info-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #888;
        letter-spacing: 1px;
        margin-bottom: 4px;
        display: block;
    }
    .info-value {
        font-size: 1rem;
        color: #333;
        font-weight: 500;
        padding-bottom: 8px;
        border-bottom: 1px solid #f8f9fa;
        display: block;
    }
    .btn-unified {
        background-color: var(--brand-dark);
        color: #ffffff;
        border: none;
        padding: 12px 25px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        border-radius: 4px;
    }
    .btn-unified:hover {
        background-color: var(--brand-gold);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .btn-logout-unified {
        background: transparent;
        color: #dc3545;
        border: 1px solid #dc3545;
        font-size: 13px;
        padding: 8px 18px;
    }
    .btn-logout-unified:hover {
        background: #dc3545;
        color: #fff;
    }
</style>

<div class="container">
    <div class="profile-card-unified">
        <h3 class="text-center mb-5" style="color: var(--brand-dark); font-family: 'Playfair Display', serif;">My Profile</h3>

        <div class="section-title">Personal Information</div>
        
        <div class="row">
            <div class="col-12 info-group">
                <span class="info-label">Full Name</span>
                <span class="info-value"><?= htmlspecialchars($user['full_name']); ?></span>
            </div>
            <div class="col-md-6 info-group">
                <span class="info-label">Email Address</span>
                <span class="info-value"><?= htmlspecialchars($user['email']); ?></span>
            </div>
            <div class="col-md-6 info-group">
                <span class="info-label">Mobile Number</span>
                <span class="info-value"><?= htmlspecialchars($user['mobile']); ?></span>
            </div>
            <div class="col-md-6 info-group">
                <span class="info-label">Date of Birth</span>
                <span class="info-value"><?= htmlspecialchars($user['birthdate'] ?: 'Not Provided'); ?></span>
            </div>
            <div class="col-md-6 info-group">
                <span class="info-label">Gender</span>
                <span class="info-value"><?= htmlspecialchars($user['gender'] ?: 'Not Provided'); ?></span>
            </div>
        </div>

        <div class="mt-5 d-flex justify-content-between align-items-center">
            <a href="logout.php" class="btn-unified btn-logout-unified">Logout Account</a>
            <a href="edit_profile.php" class="btn-unified">Edit Profile</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>