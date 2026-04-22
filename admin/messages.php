<?php 
include 'header.php'; 
require __DIR__ . '/../db.php'; 

$updateStatus = null;
$updateMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_message'])) {
    $messageId = isset($_POST['message_id']) ? (int) $_POST['message_id'] : 0;
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($messageId <= 0 || $name === '' || $email === '' || $message === '') {
        $updateStatus = 'danger';
        $updateMessage = 'Please fill in all fields before saving changes.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $updateStatus = 'danger';
        $updateMessage = 'Please enter a valid email address.';
    } else {
        $stmt = $conn->prepare("UPDATE contact_messages SET name = ?, email = ?, message = ? WHERE id = ?");

        if ($stmt) {
            $stmt->bind_param('sssi', $name, $email, $message, $messageId);

            if ($stmt->execute()) {
                $updateStatus = 'success';
                $updateMessage = 'Message details updated successfully.';
            } else {
                $updateStatus = 'danger';
                $updateMessage = 'Unable to update message right now. Please try again.';
            }

            $stmt->close();
        } else {
            $updateStatus = 'danger';
            $updateMessage = 'Could not prepare the update query.';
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

    /* Message Card Styling */
    .message-container {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border: 1px solid #edf2f7;
        overflow: hidden;
        padding: 1.5rem;
    }

    .table {
        vertical-align: middle;
        margin-bottom: 0;
    }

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

    .table tbody td {
        padding: 1.2rem 1rem;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Sender Info */
    .sender-name {
        font-weight: 700;
        color: #1e293b;
        display: block;
    }

    .sender-email {
        font-size: 0.85rem;
        color: #64748b;
    }

    /* Message Preview Text */
    .message-preview {
        max-width: 400px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #475569;
        font-size: 0.9rem;
    }

    /* Icon for unread look */
    .msg-icon {
        width: 35px;
        height: 35px;
        background: #f1f5f9;
        color: #667eea;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }

    .btn-view {
        background: #f1f5f9;
        color: #475569;
        border: none;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 6px 12px;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-view:hover {
        background: #667eea;
        color: white;
    }

    .table tbody tr:hover {
        background-color: #fcfcfd;
    }

    /* Modal Custom Styling */
    .modal-content {
        border-radius: 20px;
        border: none;
        box-shadow: 0 15px 50px rgba(0,0,0,0.1);
    }
    .modal-header {
        border-bottom: 1px solid #f1f5f9;
        padding: 1.5rem;
    }
    .modal-body {
        padding: 1.5rem;
    }
    .modal-footer {
        border-top: none;
        padding: 1.5rem;
    }
</style>

<div class="page-header">
    <h2 class="page-title"><i class="fas fa-envelope-open-text me-2"></i>Contact Messages</h2>
    <p class="text-muted">Inquiries and feedback from your website visitors.</p>
</div>

<?php if ($updateStatus !== null): ?>
<div class="alert alert-<?= htmlspecialchars($updateStatus) ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($updateMessage) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="message-container">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Sender</th>
                    <th>Message Snippet</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");
                
                if($result && $result->num_rows > 0):
                    while($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="msg-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <span class="sender-name"><?= htmlspecialchars($row['name']) ?></span>
                                <span class="sender-email"><?= htmlspecialchars($row['email']) ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="message-preview">
                            <?= htmlspecialchars($row['message']) ?>
                        </div>
                    </td>
                    <td class="text-end">
                        <button class="btn-view" 
                                data-bs-toggle="modal" 
                                data-bs-target="#messageModal"
                                data-id="<?= (int) $row['id'] ?>"
                                data-name="<?= htmlspecialchars($row['name']) ?>"
                                data-email="<?= htmlspecialchars($row['email']) ?>"
                                data-message="<?= htmlspecialchars($row['message']) ?>">
                            <i class="fas fa-eye me-1"></i> View
                        </button>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                else:
                ?>
                <tr>
                    <td colspan="3" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>Your inbox is empty!</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="">
                <input type="hidden" name="update_message" value="1">
                <input type="hidden" name="message_id" id="modalMessageId">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle">Message Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalName" class="form-label text-muted small text-uppercase fw-bold">Name</label>
                        <input type="text" class="form-control" id="modalName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="modalEmail" class="form-label text-muted small text-uppercase fw-bold">Email</label>
                        <input type="email" class="form-control" id="modalEmail" name="email" required>
                    </div>
                    <div class="mb-0">
                        <label for="modalMessage" class="form-label text-muted small text-uppercase fw-bold">Message</label>
                        <textarea class="form-control" id="modalMessage" name="message" rows="6" required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal" style="border-radius: 10px;">Close</button>
                    <button type="submit" class="btn btn-primary fw-bold" style="border-radius: 10px; background: #667eea; border: none;">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const messageModal = document.getElementById('messageModal');
    
    // This script listens for the modal to open and swaps the content based on the button clicked
    messageModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // The "View" button
        
        // Extract data from the data-* attributes
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const email = button.getAttribute('data-email');
        const message = button.getAttribute('data-message');

        // Target modal elements
        const modalId = messageModal.querySelector('#modalMessageId');
        const modalTitle = messageModal.querySelector('#modalTitle');
        const modalName = messageModal.querySelector('#modalName');
        const modalEmail = messageModal.querySelector('#modalEmail');
        const modalBody = messageModal.querySelector('#modalMessage');

        // Inject data into the modal
        modalId.value = id;
        modalTitle.textContent = 'Edit Message';
        modalName.value = name;
        modalEmail.value = email;
        modalBody.value = message;
    });
});
</script>

<?php include 'footer.php'; ?>