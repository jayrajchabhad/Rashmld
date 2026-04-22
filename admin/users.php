<?php 
include 'header.php'; 
require __DIR__ . '/../db.php'; 
?>

<style>
    .page-header { margin-bottom: 2rem; }
    .page-title { font-weight: 800; color: #1e293b; letter-spacing: -1px; }

    /* Card Styling */
    .user-card-container {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border: 1px solid #edf2f7;
        overflow: hidden;
        padding: 1.5rem;
    }

    .table { vertical-align: middle; margin-bottom: 0; }
    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        padding: 1.2rem 1rem;
        border-top: none;
    }

    .table tbody td { padding: 1.2rem 1rem; color: #334155; border-bottom: 1px solid #f1f5f9; }

    /* Avatar Circle */
    .avatar-circle {
        width: 40px; height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.85rem; margin-right: 12px;
        box-shadow: 0 4px 6px rgba(102, 126, 234, 0.2);
    }

    .user-info { display: flex; align-items: center; }
    .user-email { color: #64748b; font-size: 0.9rem; }
    .id-badge { background: #f1f5f9; color: #475569; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
    
    /* Delete Button Styling */
    .btn-delete-user {
        background-color: #fff5f5;
        color: #e53e3e;
        border: none;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .btn-delete-user:hover {
        background-color: #e53e3e;
        color: white;
        transform: scale(1.1);
        box-shadow: 0 4px 10px rgba(229, 62, 62, 0.2);
    }

    /* Alert Styling */
    .alert-modern {
        border-radius: 15px;
        border: none;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .table tbody tr:hover { background-color: #fcfcfd; }
</style>

<div class="page-header">
    <h2 class="page-title"><i class="fas fa-users me-2"></i>User Management</h2>
    <p class="text-muted">Overview of all registered customers on your platform.</p>
</div>

<?php if(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
    <div class="alert alert-success alert-dismissible fade show alert-modern mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i> User has been removed successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
    <div class="alert alert-danger alert-dismissible fade show alert-modern mb-4" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i> <strong>Error:</strong> Could not delete the user record.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="user-card-container">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Profile</th>
                    <th>Email Address</th>
                    <th>Role</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
                if($result && $result->num_rows > 0):
                    while($row = $result->fetch_assoc()):
                        // Get initials for the avatar (e.g., "John Doe" -> "JD")
                        $fullName = !empty($row['full_name']) ? $row['full_name'] : "Unknown User";
                        $words = explode(" ", $fullName);
                        $initials = "";
                        foreach ($words as $w) { if(!empty($w)) $initials .= $w[0]; }
                        $initials = strtoupper(substr($initials, 0, 2));
                ?>
                <tr>
                    <td><span class="id-badge">#<?= $row['id'] ?></span></td>
                    <td>
                        <div class="user-info">
                            <div class="avatar-circle"><?= $initials ?></div>
                            <div>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($fullName) ?></div>
                                <small class="text-muted">Registered Customer</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="user-email"><i class="far fa-envelope me-2"></i><?= htmlspecialchars($row['email']) ?></span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border p-2 px-3" style="border-radius: 8px;">Customer</span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end">
                            <a href="delete_user.php?id=<?= $row['id'] ?>" 
                               class="btn-delete-user" 
                               title="Delete User"
                               onclick="return confirm('WARNING: Are you sure you want to permanently delete this user? This cannot be undone.');">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                else:
                ?>
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="fas fa-user-slash fa-3x mb-3"></i>
                        <p>No users found in the database.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>