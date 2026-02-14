<div class="container mt-4">
    <div class="page-header">
        <h2><span class="page-icon">📜</span> Historique de l'objet</h2>
        <p>Découvrez le parcours de cet objet à travers les échanges</p>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="history-card">
                <div class="history-object">
                    <div class="row">
                        <div class="col-md-4">
                            <?php if(!empty($photos)): ?>
                            <img src="/uploads/<?= htmlspecialchars($photos[0]['fichier']) ?>" class="img-fluid rounded" alt="Photo">
                            <?php else: ?>
                            <div class="no-image">📷</div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-8">
                            <h3><?= htmlspecialchars($objet['titre']) ?></h3>
                            <p class="text-muted"><?= htmlspecialchars($objet['categorie_nom']) ?></p>
                            <p><?= htmlspecialchars($objet['description']) ?></p>
                            <div class="badge bg-success">Propriétaire actuel: <?= htmlspecialchars($objet['proprietaire']) ?></div>
                        </div>
                    </div>
                </div>

                <h4 class="mt-4 mb-3">🔄 Historique des échanges</h4>
                
                <?php if(empty($historique)): ?>
                <div class="alert alert-info">
                    <strong>ℹ️ Aucun échange</strong><br>
                    Cet objet n'a pas encore été échangé. C'est son propriétaire d'origine.
                </div>
                <?php else: ?>
                <div class="timeline">
                    <?php foreach($historique as $h): ?>
                    <div class="timeline-item">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <div class="timeline-date">
                                📅 <?= date('d/m/Y', strtotime($h['date_echange'])) ?> à <?= date('H:i', strtotime($h['date_echange'])) ?>
                            </div>
                            <div class="timeline-text">
                                <strong><?= htmlspecialchars($h['ancien_nom']) ?></strong> 
                                <span class="timeline-arrow">→</span> 
                                <strong><?= htmlspecialchars($h['nouveau_nom']) ?></strong>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="timeline-item timeline-start">
                        <div class="timeline-marker timeline-marker-start"></div>
                        <div class="timeline-content">
                            <div class="timeline-text">
                                <strong>🎯 Début</strong> - Premier propriétaire
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stats-card">
                <h5>📊 Statistiques</h5>
                <div class="stat-item">
                    <div class="stat-label">Nombre d'échanges</div>
                    <div class="stat-value"><?= count($historique) ?></div>
                </div>
                <div class="stat-item">
                    <div class="stat-label">Prix estimé</div>
                    <div class="stat-value"><?= number_format($objet['prix_estime'], 0, ',', ' ') ?> Ar</div>
                </div>
            </div>

            <div class="mt-3">
                <a href="/detail-objet/<?= $objet['id'] ?>" class="btn btn-primary w-100 mb-2">
                    👁️ Voir les détails
                </a>
                <a href="/liste-objets" class="btn btn-outline-secondary w-100">
                    ← Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>