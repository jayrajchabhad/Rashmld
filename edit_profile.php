<?php
session_start();
require_once "db.php";

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// --- FETCH THEME SETTINGS ---
$theme_query = "SELECT * FROM site_settings WHERE id=1";
$theme_result = mysqli_query($conn, $theme_query);
$theme = mysqli_fetch_assoc($theme_result);

$primary   = $theme['primary_color']   ?? '#b08a2e'; 
$secondary = $theme['secondary_color'] ?? '#1a2a40'; 
$accent    = $theme['accent_color']    ?? '#22c55e';    

$user_id = $_SESSION['user_id'];
$success_msg = "";

// 2. Fetch current user data to pre-fill the form
$stmt = mysqli_prepare($conn, "SELECT full_name, email, mobile, birthdate, gender FROM users WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// 3. Handle Form Submission
if (isset($_POST['update'])) {
    $full_name = $_POST['full_name'];
    $mobile = $_POST['mobile'];
    $birthdate = $_POST['birthdate'];
    $gender = $_POST['gender'];
    $new_password = $_POST['new_password'];

    if (!empty($new_password)) {
        // Update with Password Change
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = mysqli_prepare($conn, "UPDATE users SET full_name=?, mobile=?, birthdate=?, gender=?, password=? WHERE id=?");
        mysqli_stmt_bind_param($update, "sssssi", $full_name, $mobile, $birthdate, $gender, $hashed_password, $user_id);
    } else {
        // Update without changing password
        $update = mysqli_prepare($conn, "UPDATE users SET full_name=?, mobile=?, birthdate=?, gender=? WHERE id=?");
        mysqli_stmt_bind_param($update, "ssssi", $full_name, $mobile, $birthdate, $gender, $user_id);
    }

    if (mysqli_stmt_execute($update)) {
        header("Location: profile.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile & Security</title>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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
        .edit-card {
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-radius: 8px;
            border-top: 4px solid var(--brand-gold); /* Using Primary Color */
        }
        .form-control:focus {
            border-color: var(--brand-gold);
            box-shadow: 0 0 0 0.25 cold rgba(<?php echo hexdec(substr($primary, 1, 2)).','.hexdec(substr($primary, 3, 2)).','.hexdec(substr($primary, 5, 2)); ?>, 0.1);
        }
        .error {
            font-size: 13px;
            color: #dc3545;
            margin-top: 5px;
            display: block;
        }
        hr {
            margin: 30px 0;
            opacity: 0.2;
            border-color: var(--brand-gold);
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--brand-dark); /* Using Secondary Color */
            border-left: 4px solid var(--brand-accent); /* Using Accent Color */
            padding-left: 10px;
        }
      /* Professional Update Profile Button Styling */
        .btn-update {
            background-color: var(--brand-dark) !important; /* Base color: Secondary (Dark) */
            color: #ffffff !important;
            border: none !important;
            padding: 12px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 1.5px !important;
            transition: all 0.3s ease !important;
            width: 100% !important;
            margin-top: 20px !important;
            cursor: pointer !important;
        }

        .btn-update:hover {
            background-color: var(--brand-gold) !important; /* Hover color: Primary (Gold) */
            transform: translateY(-2px) !important;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2) !important;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <div class="edit-card">
        <h3 class="text-center mb-4" style="color: var(--brand-dark);">Edit Profile</h3>

        <form method="POST" id="editProfileForm">
            
            <div class="section-title">Personal Information</div>

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" id="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>">
                <span class="error" id="nameError"></span>
            </div>

            <div class="mb-3">
                <label class="form-label">Email (Read Only)</label>
                <input type="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background-color: #f8f9fa;">
            </div>

            <div class="mb-3">
                <label class="form-label">Mobile</label>
                <input type="text" name="mobile" id="mobile" class="form-control" value="<?php echo htmlspecialchars($user['mobile']); ?>">
                <span class="error" id="mobileError"></span>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Birthdate</label>
                    <input type="date" name="birthdate" id="birthdate" class="form-control" value="<?php echo $user['birthdate']; ?>">
                    <span class="error" id="birthdateError"></span>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" id="gender" class="form-control">
                        <option value="">Select</option>
                        <option value="Male" <?php if($user['gender']=="Male") echo "selected"; ?>>Male</option>
                        <option value="Female" <?php if($user['gender']=="Female") echo "selected"; ?>>Female</option>
                        <option value="Other" <?php if($user['gender']=="Other") echo "selected"; ?>>Other</option>
                    </select>
                    <span class="error" id="genderError"></span>
                </div>
            </div>

            <hr>
            <div class="section-title">Security (Change Password)</div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Leave blank to keep current">
                <span class="error" id="passError"></span>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" id="confirm_password" class="form-control" placeholder="Repeat new password">
                <span class="error" id="confirmPassError"></span>
            </div>

            <button type="submit" name="update" class="btn btn-update w-100 mt-3">Update Profile</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    $(document).ready(function(){
        $("#editProfileForm").submit(function(e){
            $(".error").text(""); 
            let valid = true;

            let name = $("#full_name").val().trim();
            let mobile = $("#mobile").val().trim();
            let birthdate = $("#birthdate").val();
            let gender = $("#gender").val();
            let password = $("#new_password").val();
            let confirmPass = $("#confirm_password").val();

            if(name.length < 3){
                $("#nameError").text("Full Name must be at least 3 characters");
                valid = false;
            }

            if(!/^[0-9]{10}$/.test(mobile)){
                $("#mobileError").text("Mobile must be 10 digits");
                valid = false;
            }

            if(birthdate === ""){
                $("#birthdateError").text("Select birth date");
                valid = false;
            }

            if(gender === ""){
                $("#genderError").text("Select gender");
                valid = false;
            }

            if(password.length > 0) {
                if(password.length < 6) {
                    $("#passError").text("Password must be at least 6 characters");
                    valid = false;
                }
                if(password !== confirmPass) {
                    $("#confirmPassError").text("Passwords do not match");
                    valid = false;
                }
            }

            if(!valid){
                e.preventDefault(); 
                $('html, body').animate({
                    scrollTop: ($(".error:not(:empty)").first().offset().top - 100)
                }, 500);
            }
        });
    });
</script>

</body>
</html>