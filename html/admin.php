<?php
session_start();
require_once 'includes/Database.php';
require_once 'includes/Auth.php';
require_once 'includes/Comments.php';

$database = new Database();
$db = $database->connect();
$auth = new Auth($db);
$comments = new Comments($db);

// Check if user is logged in and is admin
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: login.php');
    exit;
}

$currentUser = $auth->getCurrentUser();
$message = '';

// Handle comment actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $comment_id = $_POST['comment_id'] ?? 0;
        
        switch ($_POST['action']) {
            case 'approve':
                if ($comments->approve($comment_id)) {
                    $message = 'Comment approved successfully';
                }
                break;
            case 'reject':
                if ($comments->reject($comment_id)) {
                    $message = 'Comment rejected successfully';
                }
                break;
            case 'delete':
                if ($comments->delete($comment_id)) {
                    $message = 'Comment deleted successfully';
                }
                break;
        }
    }
}

// Get all comments
$allComments = $comments->read('all');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - UTM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'includes/navigation.php'; ?>

    <div class="admin-page">
        <div class="admin-container">
            <div class="admin-header">
                <div class="admin-title">
                    <h1><i class="bi bi-gear"></i> Admin Panel</h1>
                    <p>Manage your website content and comments</p>
                </div>
                <div class="admin-stats">
                    <div class="stat-card">
                        <i class="bi bi-chat-dots"></i>
                        <div class="stat-info">
                            <h3><?php echo count($allComments); ?></h3>
                            <p>Total Comments</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <i class="bi bi-clock-history"></i>
                        <div class="stat-info">
                            <h3><?php echo count(array_filter($allComments, function($c) { return $c['status'] === 'pending'; })); ?></h3>
                            <p>Pending</p>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i>
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="admin-content">
                <div class="card">
                    <div class="card-header">
                        <h2><i class="bi bi-chat-square-text"></i> Manage Comments</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Content</th>
                                        <th>Page</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allComments as $comment): ?>
                                        <tr>
                                            <td>
                                                <div class="user-info">
                                                    <i class="bi bi-person-circle"></i>
                                                    <?php echo htmlspecialchars($comment['username'] ?? 'Anonymous'); ?>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($comment['content']); ?></td>
                                            <td><?php echo htmlspecialchars($comment['page_id']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $comment['status'] === 'approved' ? 'success' : 
                                                        ($comment['status'] === 'rejected' ? 'danger' : 'warning'); 
                                                ?>">
                                                    <?php echo ucfirst($comment['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <?php if ($comment['status'] === 'pending'): ?>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                                            <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">
                                                                <i class="bi bi-check-lg"></i>
                                                            </button>
                                                            <button type="submit" name="action" value="reject" class="btn btn-warning btn-sm">
                                                                <i class="bi bi-x-lg"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                                        <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this comment?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .admin-page {
        min-height: calc(100vh - 76px);
        background: linear-gradient(135deg, #f8f5f0 0%, #dcd8d1 100%);
        padding: 30px 20px;
    }

    .admin-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .admin-header {
        margin-bottom: 30px;
    }

    .admin-title {
        margin-bottom: 20px;
    }

    .admin-title h1 {
        color: #6c512f;
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .admin-title p {
        color: #827f70;
    }

    .admin-title i {
        margin-right: 10px;
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .stat-card i {
        font-size: 2rem;
        color: #6c512f;
    }

    .stat-info h3 {
        margin: 0;
        color: #6c512f;
        font-size: 1.5rem;
    }

    .stat-info p {
        margin: 0;
        color: #827f70;
    }

    .card {
        background: white;
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .card-header {
        background: none;
        border-bottom: 1px solid #dcd8d1;
        padding: 20px;
    }

    .card-header h2 {
        margin: 0;
        color: #6c512f;
        font-size: 1.5rem;
    }

    .card-header i {
        margin-right: 10px;
    }

    .table {
        margin: 0;
    }

    .table th {
        color: #6c512f;
        font-weight: 600;
        border-bottom: 2px solid #dcd8d1;
    }

    .table td {
        vertical-align: middle;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .user-info i {
        color: #6c512f;
    }

    .btn-group {
        display: flex;
        gap: 5px;
    }

    .btn-sm {
        padding: 0.25rem 0.5rem;
    }

    .badge {
        padding: 0.5em 0.75em;
    }

    .alert {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .alert i {
        font-size: 1.25rem;
    }

    /* Dark mode adjustments */
    body.dark-mode .admin-page {
        background: linear-gradient(135deg, #2b2b2b 0%, #1e1e1e 100%);
    }

    body.dark-mode .stat-card,
    body.dark-mode .card {
        background: #2d2d2d;
    }

    body.dark-mode .admin-title h1,
    body.dark-mode .card-header h2,
    body.dark-mode .stat-info h3 {
        color: #e2d9c8;
    }

    body.dark-mode .admin-title p,
    body.dark-mode .stat-info p {
        color: #a9a9a9;
    }

    body.dark-mode .table th {
        color: #e2d9c8;
        border-bottom-color: #4d4d4d;
    }

    body.dark-mode .table td {
        color: #e2d9c8;
    }

    body.dark-mode .card-header {
        border-bottom-color: #4d4d4d;
    }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 