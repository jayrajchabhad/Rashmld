<?php
session_start();
require "db.php";

// Fetch dynamic theme colors from your database
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#d4af37'; 
$secondary = $theme['secondary_color'] ?? '#ffffff'; 

$message = "";
$error = "";

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
} elseif (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit();
}

// Handle login
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT 'user' AS role, id, full_name, email, mobile, password, status FROM users WHERE email = ?
                            UNION
                            SELECT 'admin' AS role, id, NULL, email, NULL, password, 'active' FROM admins WHERE email = ?");
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $account = $result->fetch_assoc();
        $role = $account['role'];

        if ($role === "user") {
            if ($account['status'] === 'inactive') {
                $error = "Please activate your account via email first.";
            } elseif (password_verify($password, $account['password'])) {
                $_SESSION['user_id']     = $account['id'];
                $_SESSION['user_name']   = $account['full_name'];
                $_SESSION['user_email']  = $account['email'];
                $_SESSION['user_mobile'] = $account['mobile'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            if ($password === $account['password']) {
                $_SESSION['admin_id'] = $account['id'];
                $_SESSION['admin_email'] = $account['email'];
                header("Location: admin/dashboard.php");
                exit();
            } else {
                $error = "Invalid admin password.";
            }
        }
    } else {
        $error = "No account found with this email.";
    }
}
?>

<?php include 'header.php'; ?>

<style>
    :root {
        --brand-primary: <?php echo $primary; ?>;
        --brand-secondary: <?php echo $secondary; ?>;
        --input-bg: rgba(255, 255, 255, 0.05);
        --input-border: rgba(255, 255, 255, 0.15);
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

    .login-form-container {
        flex: 1;
        min-width: 350px;
        padding: 60px 50px;
        background: #ffffff;
    }

    .login-card h3 {
        font-family: 'Playfair Display', serif;
        color: var(--brand-secondary);
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .login-card p.subtitle {
        color: #666;
        margin-bottom: 40px;
        font-size: 15px;
    }

    .form-label {
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #888;
        margin-bottom: 8px;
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

    .btn-login {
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

    .btn-login:hover {
        background: var(--brand-primary);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(176, 138, 46, 0.2);
    }

    .extra-links {
        margin-top: 30px;
        text-align: center;
    }

    .extra-links a {
        color: var(--brand-secondary);
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
    }

    .extra-links a:hover {
        color: var(--brand-primary);
    }

    .divider {
        height: 1px;
        background: #eee;
        margin: 25px 0;
        position: relative;
    }

    .divider span {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        padding: 0 15px;
        color: #999;
        font-size: 12px;
        text-transform: uppercase;
    }

    @media (max-width: 991px) {
        .login-wrapper { flex-direction: column; }
        .login-image { min-height: 300px; width: 100%; }
        .login-form-container { width: 100%; padding: 40px 30px; }
    }
</style>

<div class="auth-section">
    <div class="container">
        <div class="login-wrapper">
            <div class="login-image">
                <div class="overlay">
                    <h2>Welcome Back</h2>
                    <p>Enter your details to access your account</p>
                </div>
            </div>

            <div class="login-form-container">
                <div class="login-card">
                    <h3>Login</h3>
                    <p class="subtitle">Please enter your credentials</p>

                    <form method="POST" id="loginForm">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger py-2 mb-3 text-center" style="border-radius: 10px; font-size: 13px;"><?= $error; ?></div>
                        <?php endif; ?>

                        <button type="submit" class="btn-login">Login Account</button>

                        <div class="extra-links">
                            <a href="forgot_password.php">Forgot password?</a>
                            <div class="divider"><span>OR</span></div>
                            <p class="mb-0 text-muted" style="font-size: 14px;">
                                Don't have an account? <a href="register.php" class="fw-bold">Register Now</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Fade out alerts
    setTimeout(function(){
        $(".alert").fadeOut();
    }, 5000);

    $("#loginForm").on("submit", function(e){
        // Reset errors
        $(".text-danger.small").remove();
        $(".form-control").removeClass("is-invalid");
        let isValid = true;

        // Validation Functions
        function showError(element, message) {
            $(element).addClass("is-invalid");
            $(element).closest(".mb-3, .mb-4").append('<span class="text-danger small mt-1 d-block">' + message + '</span>');
            isValid = false;
        }

        // Get values
        let email = $("input[name='email']").val().trim();
        let password = $("input[name='password']").val();

        // Check Email
        if(email === "") {
            showError("input[name='email']", "Email is required");
        } else {
            let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if(!email.match(emailPattern)) {
                showError("input[name='email']", "Please enter a valid email address");
            }
        }

        // Check Password
        if(password === "") {
            showError("input[name='password']", "Password is required");
        }

        if(!isValid) {
            e.preventDefault(); // Stop form submission
        }
    });

    // Clear error on input
    $(document).on("input", ".form-control", function(){
        $(this).removeClass("is-invalid");
        $(this).closest(".mb-3, .mb-4").find(".text-danger.small").remove();
    });
});
</script>



<?php include 'footer.php'; ?>