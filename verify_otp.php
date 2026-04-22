<?php
session_start();
require_once "db.php";
date_default_timezone_set('Asia/Kolkata'); 

// --- FETCH THEME COLORS FROM DATABASE ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#d4af37'; 
$secondary = $theme['secondary_color'] ?? '#0b1c2d';
$accent    = $theme['accent_color']    ?? '#d4af37';

$message = "";
$email = $_POST['email'] ?? $_GET['email'] ?? '';

if (isset($_POST['verify_reset'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $user_otp = mysqli_real_escape_string($conn, $_POST['otp']);
    $new_pass = $_POST['password'];

    $query = "SELECT * FROM password_resets WHERE email = '$email' AND otp = '$user_otp'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
        
        $update = mysqli_prepare($conn, "UPDATE users SET password=? WHERE email=?");
        mysqli_stmt_bind_param($update, "ss", $hashed_pass, $email);
        
        if (mysqli_stmt_execute($update)) {
            mysqli_query($conn, "DELETE FROM password_resets WHERE email='$email'");
            header("Location: login.php?reset=success");
            exit();
        } else {
            $message = "Database error: Could not update password.";
        }
    } else {
        $message = "Invalid OTP. Please check your email and try again.";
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

    .resend-link {
        display: block;
        margin-top: 25px;
        text-align: center;
        font-size: 14px;
        color: var(--brand-secondary);
        text-decoration: none;
        font-weight: 600;
    }

    .resend-link:hover {
        color: var(--brand-primary);
        text-decoration: underline;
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
                    <h2>Verify Account</h2>
                    <p>Protecting your account with secure verification</p>
                </div>
            </div>
            <div class="login-form">
                <div class="w-100">
                    <h3 class="mb-2 fw-bold" style="font-family: 'Playfair Display', serif; color: var(--brand-secondary);">OTP Verification</h3>
                    <h6>Please enter the 6-digit code sent to your email and set your new password.</h6>
                    
                    <form method="POST" id="otpForm">

                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-uppercase text-muted mb-2">6-Digit OTP</label>
                            <input type="text" name="otp" id="otp" class="form-control" placeholder="000000" maxlength="6">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-uppercase text-muted mb-2">New Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••">
                        </div>
                        
                        <button type="submit" name="verify_reset" class="btn-submit">Update Password</button>
                        
                        <a href="forgot_password.php" class="resend-link">Didn't get a code? Resend OTP</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#otpForm").on("submit", function(e){
        // Reset errors
        $(".error").remove();
        $(".form-control").removeClass("error");
        let isValid = true;

        let otp = $("#otp").val().trim();
        let password = $("#password").val();

        if(otp === "" || otp.length !== 6) {
            $("#otp").addClass("error");
            $("#otp").closest(".mb-3").append('<span class="error">Please enter 6-digit OTP</span>');
            isValid = false;
        }

        if(password === "" || password.length < 8) {
            $("#password").addClass("error");
            $("#password").closest(".mb-4").append('<span class="error">Password must be at least 8 characters</span>');
            isValid = false;
        }

        if(!isValid) {
            e.preventDefault();
        }
    });

    // Clear error on input
    $(document).on("input", ".form-control", function(){
        $(this).removeClass("error");
        $(this).closest(".mb-3, .mb-4").find(".error").remove();
    });
});
</script>


<?php include 'footer.php'; ?>