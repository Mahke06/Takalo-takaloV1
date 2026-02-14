<div class="container mt-4">
    <div class="page-header">
        <h2><span class="page-icon">🔄</span> Proposer un échange</h2>
        <p>Sélectionnez votre objet pour l'échange</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="exchange-propose-card">
                <div class="exchange-target mb-4">
                    <h5>Objet demandé:</h5>
                    <div class="target-object">
                        <h4><?= htmlspecialchars($objet['titre']) ?></h4>
                        <p class="text-muted">Propriétaire: <?= htmlspecialchars($objet['proprietaire']) ?></p>
                        <p><?= htmlspecialchars($objet['description']) ?></p>
                    </div>
                </div>

                <form method="POST" action="/proposer-echange">
                    <input type="hidden" name="objet_demande" value="<?= $objet['id'] ?>">
                    
                    <h5 class="mb-3">Choisir mon objet à proposer:</h5>
                    
                    <div class="row g-3">
                        <?php foreach($mesObjets as $mo): ?>
                        <div class="col-md-6">
                            <label class="exchange-option">
                                <input type="radio" name="objet_propose" value="<?= $mo['id'] ?>" required>
                                <div class="exchange-option-content">
                                    <?php if($mo['photo']): ?>
                                    <img src="/uploads/<?= htmlspecialchars($mo['photo']) ?>" alt="Photo">
                                    <?php else: ?>
                                    <div class="no-photo">📷</div>
                                    <?php endif; ?>
                                    <div class="exchange-option-info">
                                        <h6><?= htmlspecialchars($mo['titre']) ?></h6>
                                        <p class="mb-0 text-muted"><?= number_format($mo['prix_estime'], 0, ',', ' ') ?> Ar</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-success btn-lg flex-fill">
                            <span>🔄</span> Proposer l'échange
                        </button>
                        <a href="/detail-objet/<?= $objet['id'] ?>" class="btn btn-outline-secondary btn-lg">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>