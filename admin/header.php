<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
// Get current page name for active links
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Modern Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --sidebar-bg: #1a1c23;
            --sidebar-active: #667eea;
            --sidebar-hover: rgba(255, 255, 255, 0.05);
            --body-bg: #f4f7f6;
            --text-gray: #94a3b8;
        }

        body {
            background-color: var(--body-bg);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* --- Sidebar Styling --- */
        .sidebar {
            height: 100vh;
            background: var(--sidebar-bg);
            color: white;
            padding: 0;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-header h4 {
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.5px;
            font-size: 1.25rem;
            background: linear-gradient(135deg, #fff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-menu {
            padding: 0 0.8rem;
        }

        .nav-label {
            color: #4b5563;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            margin: 1.5rem 0 0.5rem 1rem;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: var(--text-gray);
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .sidebar a i {
            width: 24px;
            font-size: 1.1rem;
            margin-right: 12px;
        }

        .sidebar a:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        /* Active Link Styling */
        .sidebar a.active {
            background: var(--sidebar-active);
            color: #fff;
            box-shadow: 0 10px 15px -3px rgba(102, 126, 234, 0.4);
        }

        /* --- Main Content Area --- */
        .main-content {
            margin-left: 16.666667%; /* This matches col-2 */
            min-height: 100vh;
            padding: 2rem;
        }

        /* Logout button at bottom */
        .logout-box {
            position: absolute;
            bottom: 20px;
            width: 100%;
            padding: 0 0.8rem;
        }

        .btn-logout {
            color: #f87171 !important;
        }

        .btn-logout:hover {
            background: rgba(248, 113, 113, 0.1) !important;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar { width: 80px; text-align: center; }
            .sidebar h4, .sidebar span, .nav-label { display: none; }
            .main-content { margin-left: 80px; }
            .sidebar a i { margin: 0; width: 100%; }
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">

        <div class="col-lg-2 sidebar">
            <div class="sidebar-header">
                <div style="width: 35px; height: 35px; background: var(--sidebar-active); border-radius: 8px; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-bolt text-white"></i>
                </div>
                <h4>Rashmld JEWELLERY</h4>
            </div>

            <div class="sidebar-menu">
                <div class="nav-label">Main</div>
                <a href="dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
                    <i class="fas fa-th-large"></i> <span>Dashboard</span>
                </a>
                
                
                <div class="nav-label">Inventory</div>
                <a href="products.php" class="<?= ($current_page == 'products.php') ? 'active' : '' ?>">
                    <i class="fas fa-boxes"></i> <span>Products</span>
                </a>
                <a href="orders.php" class="<?= ($current_page == 'orders.php') ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> <span>Orders</span>
                </a>

                <div class="nav-label">Community</div>
                <a href="users.php" class="<?= ($current_page == 'users.php') ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> <span>Users</span>
                </a>
                <a href="messages.php" class="<?= ($current_page == 'messages.php') ? 'active' : '' ?>">
                    <i class="fas fa-envelope"></i> <span>Messages</span>
                </a>
                <a href="wishlist.php" class="<?= ($current_page == 'wishlist.php') ? 'active' : '' ?>">
                    <i class="fas fa-heart"></i> <span>Wishlist</span>
                </a>
                <a href="edit_profile.php" class="<?= ($current_page == 'edit_profile.php') ? 'active' : '' ?>">
                    <i class="fas fa-user-cog"></i> <span>Edit Profile</span>
                </a>

                <div class="logout-box">
                    <a href="logout.php" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-10 main-content">

