<?php
session_start();
require_once 'includes/Database.php';
require_once 'includes/Auth.php';
require_once 'includes/Comments.php';

$database = new Database();
$db = $database->connect();
$auth = new Auth($db);
$comments = new Comments($db);

// Handle comment submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $content = $_POST['comment'];
    $username = $auth->isLoggedIn() ? $auth->getCurrentUser()['username'] : 'Anonymous';
    
    if ($comments->create([
        'content' => $content,
        'username' => $username,
        'page_id' => 'desprenoi',
        'status' => 'pending'
    ])) {
        $message = 'Comentariul a fost trimis și așteaptă aprobare.';
    } else {
        $message = 'A apărut o eroare la trimiterea comentariului.';
    }
}

// Get approved comments for this page
$pageComments = $comments->read('approved', 'desprenoi');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Despre Noi - Cafeneaua Mea</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
        <link rel="stylesheet" href="/style.css" />
    </head>
    <body>
        <?php include 'includes/navigation.php'; ?>

        <!-- Main Content -->
        <main class="container py-5">
            <section class="about-us">
                <div class="text-center mb-5">
                    <h1 class="display-4">Despre Noi</h1>
                    <p class="lead">
                        Descoperă povestea cafenelei noastre și pasiunea noastră
                        pentru cafea
                    </p>
                </div>

                <div class="row g-4">
                    <!-- Our Story -->
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h2 class="h4">Povestea Noastră</h2>
                                <p class="card-text">
                                    Cafeneaua Mea a început ca o mică cafenea
                                    locală în inima orașului Chisinau. Cu o
                                    pasiune pentru cafea de calitate și un mediu
                                    primitor, am crescut de la un singur local
                                    la o rețea de cafenele apreciate de
                                    comunitate.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Our Mission -->
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h2 class="h4">Misiunea Noastră</h2>
                                <p class="card-text">
                                    Ne dedicăm să oferim cea mai bună experiență
                                    de cafea, folosind boabe selectate cu grijă
                                    și tehnici de preparare moderne. Vrem să
                                    creăm un spațiu unde oamenii se pot bucura
                                    de o cafea excelentă într-un mediu primitor.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Our Values -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="h4">Valorile Noastre</h2>
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <i class="bi bi-bookmark-heart-fill display-4 text-primary"></i>
                                            <h3 class="h5 mt-3">Calitate</h3>
                                            <p>
                                                Folosim doar cele mai bune boabe
                                                de cafea și tehnici de
                                                preparare.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <i class="bi bi-people-fill display-4 text-primary"></i>
                                            <h3 class="h5 mt-3">Comunitate</h3>
                                            <p>
                                                Creăm un spațiu primitor pentru
                                                toți iubitorii de cafea.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <i class="bi bi-heart-fill display-4 text-primary"></i>
                                            <h3 class="h5 mt-3">Pasiune</h3>
                                            <p>
                                                Ne dedicăm cu pasiune artei
                                                preparării cafelei.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Comments Section -->
            <section class="comments-section mt-5">
                <div class="card">
                    <div class="card-header">
                        <h2 class="h4 mb-0"><i class="bi bi-chat-square-text"></i> Comentarii</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Comment Form -->
                        <form method="POST" class="mb-4">
                            <div class="mb-3">
                                <label for="comment" class="form-label">Adaugă un comentariu</label>
                                <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Trimite
                            </button>
                        </form>

                        <!-- Comments List -->
                        <div class="comments-list">
                            <?php if (empty($pageComments)): ?>
                                <p class="text-muted">Nu există comentarii încă. Fii primul care comentează!</p>
                            <?php else: ?>
                                <?php foreach ($pageComments as $comment): ?>
                                    <div class="comment-item">
                                        <div class="comment-header">
                                            <i class="bi bi-person-circle"></i>
                                            <strong><?php echo htmlspecialchars($comment['username']); ?></strong>
                                            <small class="text-muted">
                                                <?php echo date('d M Y', strtotime($comment['created_at'])); ?>
                                            </small>
                                        </div>
                                        <div class="comment-content">
                                            <?php echo htmlspecialchars($comment['content']); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="footer py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <h4>Despre Noi</h4>
                        <p>
                            Suntem pasionați de cafea și oferim cele mai bune
                            produse pentru iubitorii de cafea din întreaga lume.
                        </p>
                    </div>
                    <div class="col-md-4 mb-4 mb-md-0">
                        <h4>Link-uri rapide</h4>
                        <ul class="list-unstyled">
                            <li><a href="/index.html">Acasă</a></li>
                            <li><a href="/meniu.html">Meniu</a></li>
                            <li><a href="/desprenoi.php">Despre Noi</a></li>
                            <li><a href="/Contact.html">Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h4>Contact</h4>
                        <p>Email: contact@cafeneaua-mea</p>
                        <p>Telefon: +0 123 456 789</p>
                        <p>Adresă: Chisinau</p>
                    </div>
                </div>
                <div class="footer-bottom text-center mt-4">
                    <p>
                        &copy; 2025 Cafeneaua Mea. Toate drepturile rezervate.
                    </p>
                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="/js/script.js"></script>

        <style>
        .comments-section {
            margin-top: 3rem;
        }

        .comment-item {
            border-bottom: 1px solid #dcd8d1;
            padding: 1rem 0;
        }

        .comment-item:last-child {
            border-bottom: none;
        }

        .comment-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .comment-header i {
            color: #6c512f;
        }

        .comment-content {
            color: #333;
            line-height: 1.5;
        }

        /* Dark mode adjustments */
        body.dark-mode .comment-item {
            border-bottom-color: #4d4d4d;
        }

        body.dark-mode .comment-content {
            color: #e2d9c8;
        }

        body.dark-mode .text-muted {
            color: #a9a9a9 !important;
        }
        </style>
    </body>
</html> 