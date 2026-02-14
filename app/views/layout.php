<?php
if(defined('LAYOUT_LOADED')) {
    return;
}
define('LAYOUT_LOADED', true);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takalo-Takalo - Échange d'objets</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php if(isset($_SESSION['user'])): ?>
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand brand-logo" href="<?= (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin']) ? '/admin' : '/dashboard' ?>">
                <span class="brand-icon">🔄</span> Takalo-Takalo
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if(isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin']): ?>
                        <!-- Menu Admin uniquement -->
                        <li class="nav-item">
                            <a class="nav-link" href="/admin">
                                <span class="nav-icon">⚙️</span> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/categories">
                                <span class="nav-icon">📂</span> Catégories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/users">
                                <span class="nav-icon">👥</span> Utilisateurs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/echanges">
                                <span class="nav-icon">🔄</span> Échanges
                            </a>
                        </li>
                    <?php else: ?>
                        <!-- Menu User uniquement -->
                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard">
                                <span class="nav-icon">🏠</span> Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/add-objet">
                                <span class="nav-icon">➕</span> Ajouter
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/mes-objets">
                                <span class="nav-icon">📦</span> Mes objets
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/liste-objets">
                                <span class="nav-icon">🔍</span> Explorer
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/mes-echanges">
                                <span class="nav-icon">🔄</span> Échanges
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <span class="nav-link">
                            <span class="nav-icon">👤</span> <?= htmlspecialchars($_SESSION['user']['nom']) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-logout" href="/logout">
                            <span class="nav-icon">🚪</span> Déconnexion
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>

    <div class="main-container">
        <?php if(isset($_SESSION['success'])): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
                <strong>✓</strong> <?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
        <?php unset($_SESSION['success']); endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show custom-alert" role="alert">
                <strong>✗</strong> <?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
        <?php unset($_SESSION['error']); endif; ?>

        <?= $content ?>
    </div>

    <footer class="footer-custom mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">© 2026 Takalo-Takalo - Plateforme d'échange d'objets</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">Projet réalisé par: [Nom ETU] - [Numéro ETU]</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/app.js"></script>
</body>
</html>