<div class="container mt-5">
    <div class="welcome-section text-center mb-5">
        <h1 class="display-4 fw-bold gradient-text">Bienvenue, <?= htmlspecialchars($_SESSION['user']['nom']) ?> ! 🎉</h1>
        <p class="lead">Gérez vos objets et découvrez de nouvelles opportunités d'échange</p>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="dashboard-card card-add">
                <div class="card-icon">➕</div>
                <h5>Ajouter un objet</h5>
                <p>Mettez en ligne vos objets</p>
                <a href="/add-objet" class="btn btn-card">Ajouter</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card card-mes-objets">
                <div class="card-icon">📦</div>
                <h5>Mes objets</h5>
                <p>Gérez votre collection</p>
                <a href="/mes-objets" class="btn btn-card">Voir mes objets</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card card-explorer">
                <div class="card-icon">🔍</div>
                <h5>Explorer</h5>
                <p>Découvrez les objets disponibles</p>
                <a href="/liste-objets" class="btn btn-card">Explorer</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-card card-echanges">
                <div class="card-icon">🔄</div>
                <h5>Mes échanges</h5>
                <p>Suivez vos propositions</p>
                <a href="/mes-echanges" class="btn btn-card">Voir échanges</a>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <div class="info-section">
                <h3 class="mb-3">📌 Comment ça marche ?</h3>
                <div class="row">
                    <div class="col-md-3">
                        <div class="step-card">
                            <div class="step-number">1</div>
                            <h6>Ajoutez vos objets</h6>
                            <p>Mettez en ligne les objets que vous souhaitez échanger</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="step-card">
                            <div class="step-number">2</div>
                            <h6>Explorez</h6>
                            <p>Découvrez les objets des autres utilisateurs</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="step-card">
                            <div class="step-number">3</div>
                            <h6>Proposez un échange</h6>
                            <p>Choisissez un objet et proposez un échange</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="step-card">
                            <div class="step-number">4</div>
                            <h6>Finalisez</h6>
                            <p>Une fois accepté, l'échange est effectué</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>