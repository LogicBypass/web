<?php
require_once 'Database.php';
require_once 'Auth.php';

$database = new Database();
$db = $database->connect();
$auth = new Auth($db);
$isLoggedIn = $auth->isLoggedIn();
$currentUser = $auth->getCurrentUser();
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <span id="liveClock" class="ms-3 fw-bold text-white"></span>
        <a class="navbar-brand" href="/index.html">
            <img src="/img/coffee-cup.png" alt="Coffee Cup" height="40" />
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/meniu.html">Meniu</a>
                </li>
                <li class="nav-item dropdown">
                    <a href="desprenoi.php" class="nav-link" id="aboutToggle" role="button" aria-expanded="false">Despre Noi</a>
                    <ul class="dropdown-menu" id="aboutMenu" aria-labelledby="aboutToggle">
                        <li><a class="dropdown-item" href="Contact.html">Contact</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/Galerie.html">Galerie</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/Evenimente.html">Evenimente</a>
                </li>
                <?php if ($isLoggedIn): ?>
                    <?php if ($auth->isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin.php">
                                <i class="bi bi-gear"></i> Admin
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($currentUser['username']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-primary ms-2" href="/login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            <button id="themeToggle" class="btn btn-outline-dark ms-2">
                <i class="bi bi-moon"></i>
            </button>
        </div>
    </div>
</nav>

<style>
.navbar {
    background: linear-gradient(to right, #dcd8d1, #f8f5f0) !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.nav-link {
    position: relative;
    transition: all 0.3s ease;
}

.nav-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: 0;
    left: 50%;
    background-color: #6c512f;
    transition: all 0.3s ease;
}

.nav-link:hover::after {
    width: 100%;
    left: 0;
}

.btn-outline-primary {
    border-color: #6c512f;
    color: #6c512f;
}

.btn-outline-primary:hover {
    background-color: #6c512f;
    color: white;
}

.dropdown-menu {
    border: none;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.dropdown-item {
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background-color: #f8f5f0;
    color: #6c512f;
}

.dropdown-item i {
    margin-right: 8px;
}

/* Dark mode adjustments */
body.dark-mode .navbar {
    background: linear-gradient(to right, #2b2b2b, #3d3d3d) !important;
}

body.dark-mode .nav-link {
    color: #e2d9c8 !important;
}

body.dark-mode .btn-outline-primary {
    border-color: #825a3e;
    color: #e2d9c8;
}

body.dark-mode .btn-outline-primary:hover {
    background-color: #825a3e;
    color: #fff;
}
</style> 