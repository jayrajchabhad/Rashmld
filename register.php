<?php
session_start();
include "db.php";
include "mailer.php";

$error = "";

// --- ADD THIS TO FETCH THE THEME COLORS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#d4af37'; // Fallback to gold
$secondary = $theme['secondary_color'] ?? '#ffffff'; // Fallback to white



if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name      = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $mobile    = trim($_POST['mobile']);
    $password  = $_POST['password'];
    $repass    = $_POST['repassword'];
    $gender    = $_POST['gender'] ?? '';
    $birthdate = $_POST['birthdate'];

    // SERVER VALIDATION
    if (empty($name) || strlen($name) < 3) {
        $error = "Full Name must be at least 3 characters";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid Email Address";
    }
    elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $error = "Mobile number must be 10 digits";
    }
    elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    }
    elseif ($password !== $repass) {
        $error = "Passwords do not match";
    }
    elseif (empty($gender)) {
        $error = "Please select Gender";
    }
    elseif (empty($birthdate) || strtotime($birthdate) > time()) {
        $error = "Invalid Birth Date";
    }
    else {

        // CHECK DUPLICATE EMAIL OR MOBILE
        $stmt = $conn->prepare("SELECT email,mobile FROM users WHERE email=? OR mobile=?");
        $stmt->bind_param("ss", $email, $mobile);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {

            if ($row['email'] == $email) {
                $error = "This Email is already registered";
            } 
            elseif ($row['mobile'] == $mobile) {
                $error = "This Mobile number is already registered";
            }

    } else {
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
        $token = bin2hex(random_bytes(50)); 
        $status = "inactive"; // Matches your enum

        // Use the exact column names from your database
        $stmt = $conn->prepare("
            INSERT INTO users (full_name, email, mobile, password, gender, birthdate, status, verification_token)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("ssssssss", $name, $email, $mobile, $hashed_pass, $gender, $birthdate, $status, $token);

        if ($stmt->execute()) {
            // Call the PHPMailer function
            if (sendActivationEmail($email, $name, $token)) {
                echo "<script>alert('Activation link sent to your email!'); window.location='login.php';</script>";
            } else {
                echo "<script>alert('Registered, but failed to send email. Contact support.'); window.location='login.php';</script>";
            }
            exit();
        } else {
            $error = "Registration failed! Error: " . $stmt->error;
        }
    }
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
        padding: 60px 0;
        background: linear-gradient(135deg, rgba(11, 28, 45, 0.05), rgba(176, 138, 46, 0.05));
        min-height: 80vh;
        display: flex;
        align-items: center;
    }

    .register-wrapper {
        display: flex;
        flex-wrap: wrap;
        width: 1100px;
        max-width: 100%;
        margin: 0 auto;
        border-radius: 30px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .register-image {
        flex: 1;
        min-width: 350px;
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

    .register-image::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(11, 28, 45, 0.8), rgba(11, 28, 45, 0.4));
    }

    .image-content {
        position: relative;
        z-index: 2;
    }

    .image-content h2 {
        font-family: 'Playfair Display', serif;
        font-size: 42px;
        color: var(--brand-primary);
        margin-bottom: 15px;
        letter-spacing: 2px;
    }

    .image-content p {
        font-size: 18px;
        opacity: 0.9;
        font-weight: 300;
        letter-spacing: 1px;
    }

    .register-form-container {
        flex: 1.5;
        min-width: 400px;
        padding: 50px;
        background: #ffffff;
    }

    .register-card h3 {
        font-family: 'Playfair Display', serif;
        color: var(--brand-secondary);
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 30px;
        text-align: center;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #888;
        margin-bottom: 8px;
        display: block;
    }

    .form-control {
        padding: 12px 16px;
        border-radius: 10px;
        border: 1px solid #eee;
        background: #fcfcfc;
        font-size: 14px;
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 4px rgba(176, 138, 46, 0.1);
        background: #fff;
    }

    .gender-options {
        display: flex;
        gap: 25px;
        padding: 10px 0;
    }

    .gender-options label {
        font-size: 14px;
        color: #555;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .gender-options input[type="radio"] {
        accent-color: var(--brand-primary);
        width: 18px;
        height: 18px;
    }

    .btn-register {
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
        margin-top: 20px;
    }

    .btn-register:hover {
        background: var(--brand-primary);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(176, 138, 46, 0.2);
    }

    .login-link {
        margin-top: 25px;
        text-align: center;
        font-size: 14px;
        color: #777;
    }

    .login-link a {
        color: var(--brand-secondary);
        text-decoration: none;
        font-weight: 700;
    }

    .error-text {
        color: #dc3545;
        font-size: 11px;
        margin-top: 4px;
        display: block;
    }

    .input-error {
        border-color: #dc3545 !important;
    }

    @media (max-width: 991px) {
        .register-wrapper { flex-direction: column; }
        .register-image { min-height: 250px; width: 100%; }
        .register-form-container { width: 100%; padding: 40px 25px; }
    }
</style>

<div class="auth-section">
    <div class="container">
        <div class="register-wrapper">
            <div class="register-image">
                <div class="image-content">
                    <h2>Join Excellence</h2>
                    <p>Experience the finest collection of premium jewellery</p>
                </div>
            </div>

            <div class="register-form-container">
                <div class="register-card">
                    <h3>Create Account</h3>

                    <form method="POST" id="registerForm">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" id="name" class="form-control" placeholder="Enter your name">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="example@mail.com">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="form-label">Mobile Number</label>
                                <input type="text" name="mobile" id="mobile" class="form-control" placeholder="10-digit number">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="form-label">Birth Date</label>
                                <input type="date" name="birthdate" id="birthdate" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="Min. 8 characters">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="repassword" id="repassword" class="form-control" placeholder="Re-enter password">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Gender</label>
                            <div class="gender-options">
                                <label><input type="radio" name="gender" value="Male"> Male</label>
                                <label><input type="radio" name="gender" value="Female"> Female</label>
                                <label><input type="radio" name="gender" value="Other"> Other</label>
                            </div>
                        </div>

                        <?php if(!empty($error)): ?>
                            <div class="alert alert-danger py-2 text-center mb-3" style="border-radius: 10px; font-size: 13px;">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <button type="submit" class="btn-register">Create Account</button>

                        <p class="login-link">
                            Already have an account? <a href="login.php">Login Now</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $("#registerForm").on("submit", function(e){
        // Reset errors
        $(".error-text").remove();
        $(".form-control").removeClass("input-error");
        let isValid = true;

        // Validation Functions
        function showError(elementId, message) {
            let element = $("#" + elementId);
            element.addClass("input-error");
            element.closest(".form-group").append('<span class="error-text">' + message + '</span>');
            isValid = false;
        }

        // Get values
        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let mobile = $("#mobile").val().trim();
        let birthdate = $("#birthdate").val();
        let password = $("#password").val();
        let repass = $("#repassword").val();
        let gender = $("input[name='gender']:checked").val();

        // Check Full Name
        if(name === "" || name.length < 3) {
            showError("name", "Full Name must be at least 3 characters");
        }

        // Check Email
        let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        if(email === "" || !email.match(emailPattern)) {
            showError("email", "Please enter a valid email address");
        }

        // Check Mobile
        if(!/^[0-9]{10}$/.test(mobile)) {
            showError("mobile", "Mobile number must be exactly 10 digits");
        }

        // Check Birthdate
        if(birthdate === "") {
            showError("birthdate", "Birth date is required");
        }

        // Check Password
        if(password === "" || password.length < 8) {
            showError("password", "Password must be at least 8 characters");
        }

        // Check Repassword
        if(repass === "") {
            showError("repassword", "Please confirm your password");
        } else if(password !== repass) {
            showError("repassword", "Passwords do not match");
        }

        // Check Gender
        if(!gender) {
            $("input[name='gender']").closest(".form-group").append('<span class="error-text">Please select your gender</span>');
            isValid = false;
        }

        if(!isValid) {
            e.preventDefault(); // Stop form submission
        }
    });

    // Clear error on input
    $(document).on("input change", ".form-control, input[name='gender']", function(){
        $(this).removeClass("input-error");
        $(this).closest(".form-group").find(".error-text").fadeOut(300, function(){ $(this).remove(); });
    });
});
</script>



<?php include 'footer.php'; ?>