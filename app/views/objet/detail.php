<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="detail-card">
                <div class="detail-header">
                    <span class="detail-badge"><?= htmlspecialchars($objet['categorie_nom']) ?></span>
                    <h2><?= htmlspecialchars($objet['titre']) ?></h2>
                    <p class="detail-owner">👤 Propriétaire: <strong><?= htmlspecialchars($objet['proprietaire']) ?></strong></p>
                </div>

                <div class="detail-gallery mb-4">
                    <?php if(!empty($photos)): ?>
                    <div id="photoCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php foreach($photos as $index => $photo): ?>
                            <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                                <img src="/uploads/<?= htmlspecialchars($photo['fichier']) ?>" class="d-block w-100" alt="Photo">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if(count($photos) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#photoCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#photoCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                        <?php endif; ?>
                    </div>
                    <?php else: ?>
                    <div class="no-image-large">📷 Aucune photo disponible</div>
                    <?php endif; ?>
                </div>

                <div class="detail-info">
                    <h4>Description</h4>
                    <p class="detail-description"><?= nl2br(htmlspecialchars($objet['description'])) ?></p>
                    
                    <div class="detail-price">
                        <span class="price-label">Prix estimé:</span>
                        <span class="price-value"><?= number_format($objet['prix_estime'], 0, ',', ' ') ?> Ar</span>
                    </div>
                </div>

                <div class="detail-actions">
                    <a href="/historique-objet/<?= $objet['id'] ?>" class="btn btn-outline-info">
                        📜 Voir l'historique
                    </a>
                    <a href="/liste-objets" class="btn btn-outline-secondary">
                        ← Retour à la liste
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="exchange-card">
                <h4>💱 Proposer un échange</h4>
                <p>Sélectionnez un de vos objets pour proposer un échange</p>
                
                <?php if(empty($mesObjets)): ?>
                <div class="alert alert-warning">
                    Vous devez avoir au moins un objet pour proposer un échange.
                    <a href="/add-objet" class="alert-link">Ajouter un objet</a>
                </div>
                <?php else: ?>
                <form method="POST" action="/proposer-echange">
                    <input type="hidden" name="objet_demande" value="<?= $objet['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Choisir mon objet</label>
                        <select name="objet_propose" class="form-select" required>
                            <option value="">Sélectionner un objet</option>
                            <?php foreach($mesObjets as $mo): ?>
                            <option value="<?= $mo['id'] ?>">
                                <?= htmlspecialchars($mo['titre']) ?> (<?= number_format($mo['prix_estime'], 0, ',', ' ') ?> Ar)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        🔄 Proposer l'échange
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>