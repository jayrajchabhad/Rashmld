<?php
session_start();
require 'db.php';

// --- FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#b08a2e'; 
$secondary = $theme['secondary_color'] ?? '#111'; 
$accent    = $theme['accent_color']    ?? '#22c55e';    

$msg = "";
if (isset($_POST['send_message'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    if (mysqli_query($conn, $sql)) {
        $msg = "<div class='alert alert-success'>Thank you! Your message has been sent.</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Something went wrong. Please try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Professional Jewelry Boutique</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root { 
            --gold: <?php echo $primary; ?>; 
            --dark: <?php echo $secondary; ?>;
            --accent: <?php echo $accent; ?>;
        }

        body { background-color: #fdfdfd; font-family: 'Lato', sans-serif; }

        .contact-header {
            background: #fff;
            padding: 80px 0;
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
        }

        .contact-card {
            background: #fff;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid #eee;
        }

        /* Form Styling */
        .form-control {
            border: 1.5px solid #eee;
            padding: 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: none;
        }

        /* Error Message Styling for jQuery Validation */
        label.error {
            color: #e74c3c;
            font-size: 12px;
            font-weight: 600;
            margin-top: 5px;
            display: block;
        }

        input.error, textarea.error {
            border-color: #e74c3c !important;
        }

        .btn-send {
            background: var(--dark);
            color: #fff;
            border: none;
            padding: 15px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 2px;
            transition: 0.4s;
            width: 100%;
        }

        .btn-send:hover {
            background: var(--gold);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .info-icon {
            color: var(--gold);
            font-size: 24px;
            margin-bottom: 15px;
            display: block;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="contact-header">
    <div class="container">
        <h1 style="font-family: 'Playfair Display', serif; font-size: 50px;">Connect With Us</h1>
        <p style="color: var(--gold); letter-spacing: 4px; font-weight: 700;">TRUSTED PURITY SINCE 1976</p>
    </div>
</section>

<div class="container my-5 pb-5">
    <div class="row g-5">
        <div class="col-lg-4">
            <div class="p-4 rounded h-100" style="background: var(--dark); color: #fff;">
                <h4 class="mb-4" style="color: var(--gold);">Visit Our Showroom</h4>
                <div class="mb-4">
                    <i class="fa-solid fa-location-dot info-icon"></i>
                    <p class="small opacity-75">123 Luxury Lane, Gold Souk Sector,<br>Mumbai, Maharashtra, India</p>
                </div>
                <div class="mb-4">
                    <i class="fa-solid fa-phone info-icon"></i>
                    <p class="small opacity-75">+91 98765 43210</p>
                </div>
                <div class="mb-4">
                    <i class="fa-solid fa-envelope info-icon"></i>
                    <p class="small opacity-75">support@rashmld.com</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="contact-card">
                <?= $msg ?>
                <form id="contactForm" action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Full Name*">
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email Address*">
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="subject" class="form-control" placeholder="Subject (Optional)">
                    </div>
                    <div class="mb-4">
                        <textarea name="message" class="form-control" rows="5" placeholder="Message*"></textarea>
                    </div>
                    <button type="submit" name="send_message" class="btn-send">Send Inquiry</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script>
$(document).ready(function() {
    $("#contactForm").validate({
        rules: {
            name: {
                required: true,
                minlength: 3
            },
            email: {
                required: true,
                email: true
            },
            message: {
                required: true,
                minlength: 10
            }
        },
        messages: {
            name: {
                required: "Please enter your name",
                minlength: "Name must be at least 3 characters"
            },
            email: {
                required: "We need your email to reply",
                email: "Please enter a valid email address"
            },
            message: {
                required: "Please type your message",
                minlength: "Your message is too short"
            }
        },
        submitHandler: function(form) {
            form.submit();
        }
    });
});
</script>

</body>
</html>