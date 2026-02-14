<div class="container mt-4">
    <div class="admin-header">
        <h2><span class="admin-icon">🔄</span> Gestion des échanges</h2>
        <p>Liste de tous les échanges sur la plateforme</p>
    </div>

    <div class="table-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Échanges (<?= count($echanges) ?>)</h4>
            <div>
                <button class="btn btn-sm btn-outline-success" onclick="filterByStatus('accepte')">
                    Acceptés
                </button>
                <button class="btn btn-sm btn-outline-warning" onclick="filterByStatus('en_attente')">
                    En attente
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="filterByStatus('refuse')">
                    Refusés
                </button>
                <button class="btn btn-sm btn-outline-secondary" onclick="filterByStatus('all')">
                    Tous
                </button>
            </div>
        </div>

        <?php if(empty($echanges)): ?>
        <div class="alert alert-info">
            Aucun échange pour le moment
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover" id="echangesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Proposeur</th>
                        <th>Objet proposé</th>
                        <th>Prix</th>
                        <th>Receveur</th>
                        <th>Objet demandé</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($echanges as $e): ?>
                    <tr data-status="<?= $e['statut'] ?>">
                        <td><?= $e['id'] ?></td>
                        <td><strong><?= htmlspecialchars($e['proposeur']) ?></strong></td>
                        <td><?= htmlspecialchars($e['objet_propose']) ?></td>
                        <td><?= number_format($e['prix_propose'], 0, ',', ' ') ?> Ar</td>
                        <td><strong><?= htmlspecialchars($e['receveur']) ?></strong></td>
                        <td><?= htmlspecialchars($e['objet_demande']) ?></td>
                        <td><?= number_format($e['prix_demande'], 0, ',', ' ') ?> Ar</td>
                        <td>
                            <?php if($e['statut'] == 'en_attente'): ?>
                            <span class="badge bg-warning">⏳ En attente</span>
                            <?php elseif($e['statut'] == 'accepte'): ?>
                            <span class="badge bg-success">✓ Accepté</span>
                            <?php else: ?>
                            <span class="badge bg-danger">✗ Refusé</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small><?= date('d/m/Y H:i', strtotime($e['date_proposition'])) ?></small>
                            <?php if($e['date_validation']): ?>
                            <br><small class="text-muted">Validé: <?= date('d/m/Y H:i', strtotime($e['date_validation'])) ?></small>
                            <?php endif; ?>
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
                <h5>📊 Statistiques échanges</h5>
                <div class="row mt-3">
                    <div class="col-md-3">
                        <div class="mini-stat">
                            <div class="mini-stat-value"><?= count($echanges) ?></div>
                            <div class="mini-stat-label">Total propositions</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mini-stat mini-stat-success">
                            <div class="mini-stat-value">
                                <?= count(array_filter($echanges, function($e){ return $e['statut'] == 'accepte'; })) ?>
                            </div>
                            <div class="mini-stat-label">Acceptés</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mini-stat mini-stat-warning">
                            <div class="mini-stat-value">
                                <?= count(array_filter($echanges, function($e){ return $e['statut'] == 'en_attente'; })) ?>
                            </div>
                            <div class="mini-stat-label">En attente</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mini-stat mini-stat-danger">
                            <div class="mini-stat-value">
                                <?= count(array_filter($echanges, function($e){ return $e['statut'] == 'refuse'; })) ?>
                            </div>
                            <div class="mini-stat-label">Refusés</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterByStatus(status) {
    const rows = document.querySelectorAll('#echangesTable tbody tr');
    rows.forEach(row => {
        if(status === 'all' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>