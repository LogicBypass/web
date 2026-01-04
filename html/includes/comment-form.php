<?php
require_once 'Database.php';
require_once 'Auth.php';
require_once 'Comments.php';

$database = new Database();
$db = $database->connect();
$auth = new Auth($db);
$comments = new Comments($db);

$page_id = $_GET['page'] ?? 'index';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    if ($auth->isLoggedIn()) {
        $user_id = $auth->getCurrentUser()['id'];
    } else {
        $user_id = null; // Anonymous comment
    }
    
    $content = trim($_POST['comment']);
    
    if (!empty($content)) {
        if ($comments->create($user_id, $content, $page_id)) {
            $message = 'Comment submitted successfully and awaiting approval.';
        } else {
            $message = 'Error submitting comment.';
        }
    }
}

// Get approved comments for this page
$pageComments = $comments->read($page_id);
?>

<div class="comments-section">
    <h3>Comments</h3>
    
    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <form class="comment-form">
        <div class="form-group">
            <textarea name="comment" rows="4" required placeholder="Write your comment here..."></textarea>
        </div>
        <button type="submit">Submit Comment</button>
    </form>
    
    <div class="comments-list">
        <!-- Comments will be loaded here via JavaScript -->
    </div>
</div>

<!-- Add the comments.js script -->
<script src="/js/comments.js"></script>

<style>
.comments-section {
    margin: 30px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 5px;
}

.comment-form {
    margin-bottom: 30px;
}

.comment-form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    resize: vertical;
}

.comment {
    margin-bottom: 20px;
    padding: 15px;
    background: white;
    border-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.comment-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    color: #666;
    font-size: 0.9em;
}

.comment-author {
    font-weight: bold;
    color: #333;
}

.comment-content {
    line-height: 1.5;
}

.message {
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 4px;
}

.message.success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.message.error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.comment-actions {
    margin-top: 10px;
    display: flex;
    gap: 10px;
}

.comment-actions button {
    padding: 5px 10px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    font-size: 0.9em;
}

.comment-actions button:nth-child(1) {
    background-color: #28a745;
    color: white;
}

.comment-actions button:nth-child(2) {
    background-color: #dc3545;
    color: white;
}

.comment-actions button:nth-child(3) {
    background-color: #6c757d;
    color: white;
}
</style> 