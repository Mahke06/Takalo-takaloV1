<div class="container mt-4">
    <div class="admin-header">
        <h2><span class="admin-icon">⚙️</span> Tableau de bord administrateur</h2>
        <p>Gérez votre plateforme Takalo-Takalo</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card stat-users">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3><?= number_format($totalUsers) ?></h3>
                    <p>Utilisateurs inscrits</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-echanges">
                <div class="stat-icon">🔄</div>
                <div class="stat-content">
                    <h3><?= number_format($totalEchanges) ?></h3>
                    <p>Échanges effectués</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-categories">
                <div class="stat-icon">📂</div>
                <div class="stat-content">
                    <h3><?= number_format($categoriesCount) ?></h3>
                    <p>Catégories actives</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <a href="/admin/users" class="admin-menu-card">
                <div class="menu-icon">👥</div>
                <h5>Utilisateurs</h5>
                <p>Gérer les utilisateurs</p>
            </a>
        </div>

        <div class="col-md-3">
            <a href="/admin/categories" class="admin-menu-card">
                <div class="menu-icon">📂</div>
                <h5>Catégories</h5>
                <p>Gérer les catégories</p>
            </a>
        </div>

        <div class="col-md-3">
            <a href="/admin/echanges" class="admin-menu-card">
                <div class="menu-icon">🔄</div>
                <h5>Échanges</h5>
                <p>Voir tous les échanges</p>
            </a>
        </div>

        <div class="col-md-3">
            <a href="/dashboard" class="admin-menu-card">
                <div class="menu-icon">🏠</div>
                <h5>Retour</h5>
                <p>Vue utilisateur</p>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="activity-card">
                <h4><span>👤</span> Nouveaux utilisateurs</h4>
                <div class="activity-list">
                    <?php if(empty($recentUsers)): ?>
                    <p class="text-muted">Aucun utilisateur récent</p>
                    <?php else: ?>
                    <?php foreach($recentUsers as $user): ?>
                    <div class="activity-item">
                        <div class="activity-info">
                            <strong><?= htmlspecialchars($user['nom']) ?></strong>
                            <small><?= htmlspecialchars($user['email']) ?></small>
                        </div>
                        <div class="activity-date">
                            <?= date('d/m/Y H:i', strtotime($user['created_at'])) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="activity-card">
                <h4><span>🔄</span> Échanges récents</h4>
                <div class="activity-list">
                    <?php if(empty($recentEchanges)): ?>
                    <p class="text-muted">Aucun échange récent</p>
                    <?php else: ?>
                    <?php foreach($recentEchanges as $echange): ?>
                    <div class="activity-item">
                        <div class="activity-info">
                            <strong><?= htmlspecialchars($echange['proposeur']) ?></strong>
                            <small><?= htmlspecialchars($echange['objet_propose']) ?> ⟷ <?= htmlspecialchars($echange['objet_demande']) ?></small>
                        </div>
                        <div class="activity-date">
                            <span class="badge-status status-<?= $echange['statut'] ?>">
                                <?= $echange['statut'] ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>