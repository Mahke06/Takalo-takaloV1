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
            <a class="navbar-brand brand-logo" href="/dashboard">
                <span class="brand-icon">🔄</span> Takalo-Takalo
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <span class="nav-icon">👤</span> <?= htmlspecialchars($_SESSION['user']['nom']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if(isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin']): ?>
                            <li><a class="dropdown-item" href="/admin">⚙️ Admin</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="/logout">🚪 Déconnexion</a></li>
                        </ul>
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

    <script src="/js/bootstrap.bundle.min.js"></script>
    <script src="/js/app.js"></script>
</body>
</html>