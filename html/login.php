<?php
session_start();
require_once 'includes/Database.php';
require_once 'includes/Auth.php';

$error = '';

try {
    $database = new Database();
    $db = $database->connect();
    $auth = new Auth($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if ($auth->login($username, $password)) {
            header('Location: admin.php');
            exit;
        } else {
            $error = 'Invalid username or password';
        }
    }
} catch (Exception $e) {
    error_log("Login Error: " . $e->getMessage());
    $error = 'System error. Please try again later.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UTM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'includes/navigation.php'; ?>

    <div class="login-page">
        <div class="login-container">
            <div class="login-box">
                <div class="login-header">
                    <i class="bi bi-person-circle"></i>
                    <h2>Welcome Back</h2>
                    <p>Please login to your account</p>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="login-form">
                    <div class="form-group">
                        <label for="username">
                            <i class="bi bi-person"></i> Username
                        </label>
                        <input type="text" id="username" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password">
                            <i class="bi bi-lock"></i> Password
                        </label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                </form>
            </div>
        </div>
    </div>

    <style>
    .login-page {
        min-height: calc(100vh - 76px);
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f8f5f0 0%, #dcd8d1 100%);
        padding: 20px;
    }

    .login-container {
        width: 100%;
        max-width: 400px;
    }

    .login-box {
        background: white;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header i {
        font-size: 48px;
        color: #6c512f;
        margin-bottom: 15px;
    }

    .login-header h2 {
        color: #6c512f;
        margin-bottom: 10px;
    }

    .login-header p {
        color: #827f70;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #6c512f;
        font-weight: 500;
    }

    .form-group label i {
        margin-right: 8px;
    }

    .form-control {
        padding: 12px;
        border: 2px solid #dcd8d1;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #6c512f;
        box-shadow: 0 0 0 0.2rem rgba(108, 81, 47, 0.25);
    }

    .btn-block {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        font-weight: 500;
        margin-top: 10px;
    }

    .btn-block i {
        margin-right: 8px;
    }

    .alert {
        display: flex;
        align-items: center;
        padding: 12px;
        margin-bottom: 20px;
        border-radius: 6px;
    }

    .alert i {
        margin-right: 8px;
        font-size: 18px;
    }

    /* Dark mode adjustments */
    body.dark-mode .login-page {
        background: linear-gradient(135deg, #2b2b2b 0%, #1e1e1e 100%);
    }

    body.dark-mode .login-box {
        background: #2d2d2d;
    }

    body.dark-mode .login-header h2,
    body.dark-mode .form-group label {
        color: #e2d9c8;
    }

    body.dark-mode .login-header p {
        color: #a9a9a9;
    }

    body.dark-mode .form-control {
        background-color: #3d3d3d;
        border-color: #4d4d4d;
        color: #e2d9c8;
    }

    body.dark-mode .form-control:focus {
        border-color: #825a3e;
        box-shadow: 0 0 0 0.2rem rgba(130, 90, 62, 0.25);
    }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 