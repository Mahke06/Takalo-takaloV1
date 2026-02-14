<div class="container mt-4">
    <div class="admin-header">
        <h2><span class="admin-icon">👥</span> Gestion des utilisateurs</h2>
        <p>Liste de tous les utilisateurs inscrits</p>
    </div>

    <div class="table-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Utilisateurs (<?= count($users) ?>)</h4>
        </div>

        <?php if(empty($users)): ?>
        <div class="alert alert-info">
            Aucun utilisateur pour le moment
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Objets</th>
                        <th>Échanges</th>
                        <th>Admin</th>
                        <th>Inscription</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($user['nom']) ?></strong>
                        </td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td>
                            <span class="badge bg-primary"><?= $user['nb_objets'] ?></span>
                        </td>
                        <td>
                            <span class="badge bg-success"><?= $user['nb_echanges'] ?></span>
                        </td>
                        <td>
                            <?php if($user['is_admin']): ?>
                            <span class="badge bg-danger">Admin</span>
                            <?php else: ?>
                            <span class="badge bg-secondary">User</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small><?= date('d/m/Y', strtotime($user['created_at'])) ?></small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="info-card">
                <h5>📊 Statistiques utilisateurs</h5>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="mini-stat">
                            <div class="mini-stat-value"><?= count($users) ?></div>
                            <div class="mini-stat-label">Total utilisateurs</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mini-stat">
                            <div class="mini-stat-value">
                                <?= count(array_filter($users, function($u){ return $u['nb_objets'] > 0; })) ?>
                            </div>
                            <div class="mini-stat-label">Avec objets</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mini-stat">
                            <div class="mini-stat-value">
                                <?= count(array_filter($users, function($u){ return $u['nb_echanges'] > 0; })) ?>
                            </div>
                            <div class="mini-stat-label">Actifs (échanges)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>