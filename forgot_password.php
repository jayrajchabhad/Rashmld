<?php
session_start();
require_once "db.php"; // Ensure this matches your filename

// PHPMailer Files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/PHPMailer.php';

date_default_timezone_set('Asia/Kolkata');

$message = "";

$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#d4af37'; 
$secondary = $theme['secondary_color'] ?? '#0b1c2d';

if (isset($_POST['send_otp'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Check if email exists in users table
    $checkEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($checkEmail) > 0) {
        $otp = rand(100000, 999999);
        $expires = date("Y-m-d H:i:s", strtotime("+60 minutes"));
        // Store OTP in database
        mysqli_query($conn, "REPLACE INTO password_resets (email, otp, expires_at) VALUES ('$email', '$otp', '$expires')");
        // Send Email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'jchabhad7@gmail.com';
            $mail->Password   = 'amff qncr kvku elkj'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom('jchabhad7@gmail.com', 'Login System');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Verify Your OTP - Rashmld Jewellery';
            
            // Modern Styled Body
            $mail->Body = "
            <div style='background-color: #f4f4f4; padding: 20px; font-family: Arial, sans-serif;'>
                <div style='max-width: 500px; margin: 0 auto; background: #ffffff; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
                    <div style='background: #0b1c2d; padding: 25px; text-align: center;'>
                        <h1 style='color: #d4af37; margin: 0; font-size: 24px; letter-spacing: 1px;'>RASHMLD JEWELLERY</h1>
                    </div>
                    
                    <div style='padding: 30px; text-align: center;'>
                        <h2 style='color: #333; margin-bottom: 10px;'>Password Reset</h2>
                        <p style='color: #666; font-size: 16px; line-height: 1.5;'>
                            We received a request to reset your password. Use the verification code below to proceed.
                        </p>
                        
                        <div style='margin: 30px 0; padding: 20px; background: #f9f9f9; border: 1px dashed #d4af37; border-radius: 10px;'>
                            <span style='font-size: 36px; font-weight: bold; color: #0b1c2d; letter-spacing: 8px;'>$otp</span>
                        </div>
                        
                        <p style='color: #999; font-size: 13px;'>
                            This code is valid for <b>60 minutes</b>. If you didn't request this, please ignore this email.
                        </p>
                    </div>
                    
                    <div style='background: #f1f1f1; padding: 15px; text-align: center; color: #888; font-size: 12px;'>
                        &copy; " . date('Y') . " Rashmld Jewellery. All rights reserved.
                    </div>
                </div>
            </div>";

            $mail->send();
            header("Location: verify_otp.php?email=" . urlencode($email));
            exit();
        } catch (Exception $e) {
            $message = "Mail could not be sent. Error: {$mail->ErrorInfo}";
        }
    } else {
        $message = "Email address not found!";
    }
}
?>

<?php include 'header.php'; ?>

<style>
    :root {
        --brand-primary: <?php echo $primary; ?>;
        --brand-secondary: <?php echo $secondary; ?>;
    }

    .auth-section {
        padding: 80px 0;
        background: linear-gradient(135deg, rgba(11, 28, 45, 0.05), rgba(176, 138, 46, 0.05));
        min-height: 80vh;
        display: flex;
        align-items: center;
    }

    .login-wrapper {
        display: flex;
        flex-wrap: wrap;
        width: 1000px;
        max-width: 100%;
        margin: 0 auto;
        border-radius: 30px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .login-image {
        flex: 1.2;
        min-width: 400px;
        position: relative;
        background: url("images/ring.jpg") center/cover no-repeat;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: white;
        padding: 40px;
    }

    .login-image::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(11, 28, 45, 0.8), rgba(11, 28, 45, 0.4));
    }

    .overlay {
        position: relative;
        z-index: 2;
    }

    .overlay h2 {
        font-family: 'Playfair Display', serif;
        font-size: 42px;
        color: var(--brand-primary);
        margin-bottom: 15px;
        letter-spacing: 2px;
    }

    .overlay p {
        font-size: 18px;
        opacity: 0.9;
        font-weight: 300;
        letter-spacing: 1px;
    }

    .login-form {
        flex: 1;
        min-width: 350px;
        padding: 60px 50px;
        background: #ffffff;
    }

    .login-form h6 {
        font-family: 'Poppins', sans-serif;
        color: #666;
        font-size: 15px;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .form-control {
        padding: 14px 18px;
        border-radius: 12px;
        border: 1px solid #eee;
        background: #fcfcfc;
        font-size: 15px;
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 4px rgba(176, 138, 46, 0.1);
        background: #fff;
    }

    .btn-submit {
        width: 100%;
        padding: 16px;
        background: var(--brand-secondary);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: 0.3s;
        margin-top: 10px;
    }

    .btn-submit:hover {
        background: var(--brand-primary);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(176, 138, 46, 0.2);
    }

    .extra {
        margin-top: 30px;
        text-align: center;
        font-size: 14px;
        color: #777;
    }

    .extra a {
        color: var(--brand-secondary);
        text-decoration: none;
        font-weight: 700;
    }

    .error {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }

    input.error {
        border-color: #dc3545 !important;
    }

    @media (max-width: 991px) {
        .login-wrapper { flex-direction: column; }
        .login-image { min-height: 250px; width: 100%; }
        .login-form { width: 100%; padding: 40px 30px; }
    }
</style>

<div class="auth-section">
    <div class="container">
        <div class="login-wrapper">
            <div class="login-image">
                <div class="overlay">
                    <h2>Recover Access</h2>
                    <p>We will help you reset your password safely</p>
                </div>
            </div>
            <div class="login-form">
                <div class="w-100">
                    <h3 class="mb-2 fw-bold" style="font-family: 'Playfair Display', serif; color: var(--brand-secondary);">Forgot Password</h3>
                    <h6>Enter your email address below and we'll send you a 6-digit OTP to reset your password.</h6>
                    
                    <form method="POST" id="forgotForm">

                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-uppercase text-muted mb-2">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="example@mail.com">
                        </div>
                        <button type="submit" name="send_otp" class="btn-submit">Send Verification Code</button>
                        <p class="extra">Remembered your password? <a href="login.php">Login Now</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#forgotForm").on("submit", function(e){
        // Reset errors
        $(".error").remove();
        $(".form-control").removeClass("error");
        let isValid = true;

        let email = $("#email").val().trim();
        if(email === "") {
            $("#email").addClass("error");
            $("#email").closest(".mb-4").append('<span class="error">Please enter your email</span>');
            isValid = false;
        } else {
            let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if(!email.match(emailPattern)) {
                $("#email").addClass("error");
                $("#email").closest(".mb-4").append('<span class="error">Please enter a valid email address</span>');
                isValid = false;
            }
        }

        if(!isValid) {
            e.preventDefault();
        }
    });

    // Clear error on input
    $(document).on("input", ".form-control", function(){
        $(this).removeClass("error");
        $(this).closest(".mb-4").find(".error").remove();
    });
});
</script>


<?php include 'footer.php'; ?>