<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/Database.php';
require_once '../includes/Auth.php';
require_once '../includes/Comments.php';

// Initialize database connection
$database = new Database();
$db = $database->connect();
$auth = new Auth($db);
$comments = new Comments($db);

// Get the HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Get the page_id from query parameters
$page_id = $_GET['page'] ?? 'index';

// Handle different HTTP methods
switch ($method) {
    case 'GET':
        // Get comments for a specific page
        $status = $_GET['status'] ?? 'approved';
        $result = $comments->read($status, $page_id);
        echo json_encode(['success' => true, 'data' => $result]);
        break;

    case 'POST':
        // Create a new comment
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            $data = $_POST;
        }
        
        if ($auth->isLoggedIn()) {
            $username = $auth->getCurrentUser()['username'];
        } else {
            $username = 'Anonymous';
        }

        $commentData = [
            'content' => $data['content'] ?? '',
            'username' => $username,
            'page_id' => $page_id,
            'status' => 'pending'
        ];

        if ($comments->create($commentData)) {
            echo json_encode(['success' => true, 'message' => 'Comment submitted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error submitting comment']);
        }
        break;

    case 'PUT':
        // Update comment status (approve/reject)
        if (!$auth->isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            break;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
        $action = $data['action'] ?? '';

        if ($action === 'approve') {
            $result = $comments->approve($id);
        } elseif ($action === 'reject') {
            $result = $comments->reject($id);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
        }

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Comment updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error updating comment']);
        }
        break;

    case 'DELETE':
        // Delete a comment
        if (!$auth->isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            break;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;

        if ($comments->delete($id)) {
            echo json_encode(['success' => true, 'message' => 'Comment deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error deleting comment']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
} 