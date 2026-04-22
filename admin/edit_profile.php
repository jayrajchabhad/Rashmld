<?php
include 'header.php';
require __DIR__ . '/../db.php';

$alertType = '';
$alertText = '';

$adminId = 0;
$adminEmail = '';
$currentPasswordFromDb = '';

if (isset($_SESSION['admin']) && filter_var($_SESSION['admin'], FILTER_VALIDATE_EMAIL)) {
    $adminEmail = $_SESSION['admin'];
} elseif (isset($_SESSION['admin_email']) && filter_var($_SESSION['admin_email'], FILTER_VALIDATE_EMAIL)) {
    $adminEmail = $_SESSION['admin_email'];
}

if ($adminEmail !== '') {
    $stmt = $conn->prepare('SELECT id, email, password FROM admins WHERE email = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('s', $adminEmail);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            $adminId = (int) $admin['id'];
            $adminEmail = $admin['email'];
            $currentPasswordFromDb = (string) $admin['password'];
        }
        $stmt->close();
    }
}

if ($adminId === 0 && isset($_SESSION['admin_id'])) {
    $adminIdFromSession = (int) $_SESSION['admin_id'];
    if ($adminIdFromSession > 0) {
        $stmt = $conn->prepare('SELECT id, email, password FROM admins WHERE id = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('i', $adminIdFromSession);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result && $result->num_rows === 1) {
                $admin = $result->fetch_assoc();
                $adminId = (int) $admin['id'];
                $adminEmail = $admin['email'];
                $currentPasswordFromDb = (string) $admin['password'];
            }
            $stmt->close();
        }
    }
}

if ($adminId === 0) {
    $alertType = 'danger';
    $alertText = 'Admin profile could not be loaded. Please login again.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $adminId > 0) {
    if (isset($_POST['update_profile'])) {
        $newEmail = trim($_POST['email'] ?? '');

        if ($newEmail === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $alertType = 'danger';
            $alertText = 'Please enter a valid email address.';
        } else {
            $checkStmt = $conn->prepare('SELECT id FROM admins WHERE email = ? AND id <> ? LIMIT 1');
            if ($checkStmt) {
                $checkStmt->bind_param('si', $newEmail, $adminId);
                $checkStmt->execute();
                $existing = $checkStmt->get_result();

                if ($existing && $existing->num_rows > 0) {
                    $alertType = 'danger';
                    $alertText = 'That email is already used by another admin.';
                } else {
                    $updateStmt = $conn->prepare('UPDATE admins SET email = ? WHERE id = ?');
                    if ($updateStmt) {
                        $updateStmt->bind_param('si', $newEmail, $adminId);
                        if ($updateStmt->execute()) {
                            $adminEmail = $newEmail;
                            $_SESSION['admin'] = $newEmail;
                            $_SESSION['admin_email'] = $newEmail;
                            $alertType = 'success';
                            $alertText = 'Basic profile information updated successfully.';
                        } else {
                            $alertType = 'danger';
                            $alertText = 'Could not update profile right now. Please try again.';
                        }
                        $updateStmt->close();
                    } else {
                        $alertType = 'danger';
                        $alertText = 'Failed to prepare profile update query.';
                    }
                }

                $checkStmt->close();
            } else {
                $alertType = 'danger';
                $alertText = 'Failed to prepare duplicate email check.';
            }
        }
    }

    if (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $alertType = 'danger';
            $alertText = 'Please fill in all password fields.';
        } elseif ($newPassword !== $confirmPassword) {
            $alertType = 'danger';
            $alertText = 'New password and confirm password do not match.';
        } elseif (strlen($newPassword) < 6) {
            $alertType = 'danger';
            $alertText = 'New password must be at least 6 characters long.';
        } else {
            $passwordMatches = false;

            if ($currentPasswordFromDb !== '' && password_verify($currentPassword, $currentPasswordFromDb)) {
                $passwordMatches = true;
            } elseif ($currentPasswordFromDb !== '' && hash_equals($currentPasswordFromDb, $currentPassword)) {
                $passwordMatches = true;
            }

            if (!$passwordMatches) {
                $alertType = 'danger';
                $alertText = 'Current password is incorrect.';
            } else {
                $updatePasswordStmt = $conn->prepare('UPDATE admins SET password = ? WHERE id = ?');
                if ($updatePasswordStmt) {
                    // Keep plain text for compatibility with existing admin login flow.
                    $updatePasswordStmt->bind_param('si', $newPassword, $adminId);
                    if ($updatePasswordStmt->execute()) {
                        $currentPasswordFromDb = $newPassword;
                        $alertType = 'success';
                        $alertText = 'Password changed successfully.';
                    } else {
                        $alertType = 'danger';
                        $alertText = 'Could not update password right now. Please try again.';
                    }
                    $updatePasswordStmt->close();
                } else {
                    $alertType = 'danger';
                    $alertText = 'Failed to prepare password update query.';
                }
            }
        }
    }
}
?>

<style>
    .page-header {
        margin-bottom: 2rem;
    }

    .page-title {
        font-weight: 800;
        color: #1e293b;
        letter-spacing: -1px;
    }

    .profile-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border: 1px solid #edf2f7;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .card-title {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 1rem;
    }

    .btn-primary-custom {
        background: #667eea;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        padding: 0.6rem 1.2rem;
    }

    .btn-primary-custom:hover {
        background: #5567c8;
    }

    .helper-text {
        color: #64748b;
        font-size: 0.9rem;
    }
</style>

<div class="page-header">
    <h2 class="page-title"><i class="fas fa-user-shield me-2"></i>Admin Profile Settings</h2>
    <p class="text-muted">Update your basic details and change your password.</p>
</div>

<?php if ($alertText !== ''): ?>
<div class="alert alert-<?= htmlspecialchars($alertType) ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($alertText) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-6">
        <div class="profile-card">
            <h4 class="card-title"><i class="fas fa-id-badge me-2"></i>Basic Info</h4>
            <p class="helper-text mb-4">You can update your admin email here.</p>

            <form method="POST" action="">
                <input type="hidden" name="update_profile" value="1">

                <div class="mb-3">
                    <label for="email" class="form-label">Admin Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($adminEmail) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary-custom text-white">
                    <i class="fas fa-save me-2"></i>Save Basic Info
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="profile-card">
            <h4 class="card-title"><i class="fas fa-key me-2"></i>Change Password</h4>
            <p class="helper-text mb-4">Use your current password and set a new one.</p>

            <form method="POST" action="">
                <input type="hidden" name="change_password" value="1">

                <div class="mb-3">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary-custom text-white">
                    <i class="fas fa-lock me-2"></i>Update Password
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
