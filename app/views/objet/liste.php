<div class="container mt-4">
    <div class="page-header">
        <h2><span class="page-icon">🔍</span> Explorer les objets</h2>
        <p>Découvrez les objets disponibles pour l'échange</p>
    </div>

    <div class="search-section mb-4">
        <form method="GET" action="/liste-objets">
            <div class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control form-control-lg" placeholder="🔍 Rechercher un objet..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <select name="categorie" class="form-select form-select-lg">
                        <option value="">📂 Toutes les catégories</option>
                        <?php foreach($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (isset($_GET['categorie']) && $_GET['categorie'] == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <span>🔍</span> Rechercher
                    </button>
                </div>
            </div>
        </form>
    </div>

    <?php if(empty($objets)): ?>
    <div class="empty-state">
        <div class="empty-icon">🔍</div>
        <h4>Aucun objet trouvé</h4>
        <p>Essayez de modifier vos critères de recherche</p>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach($objets as $o): ?>
        <div class="col-md-4">
            <div class="objet-card clickable" onclick="window.location='/detail-objet/<?= $o['id'] ?>'">
                <div class="objet-image">
                    <?php if($o['photo']): ?>
                    <img src="/uploads/<?= htmlspecialchars($o['photo']) ?>" alt="<?= htmlspecialchars($o['titre']) ?>">
                    <?php else: ?>
                    <div class="no-image">📷</div>
                    <?php endif; ?>
                    <div class="objet-badge"><?= htmlspecialchars($o['categorie_nom']) ?></div>
                </div>
                
                <div class="objet-body">
                    <h5 class="objet-title"><?= htmlspecialchars($o['titre']) ?></h5>
                    <p class="objet-owner">👤 <?= htmlspecialchars($o['proprietaire']) ?></p>
                    <p class="objet-description"><?= htmlspecialchars(substr($o['description'], 0, 80)) ?>...</p>
                    <div class="objet-price"><?= number_format($o['prix_estime'], 0, ',', ' ') ?> Ar</div>
                    
                    <div class="objet-actions">
                        <a href="/detail-objet/<?= $o['id'] ?>" class="btn btn-sm btn-primary flex-fill" onclick="event.stopPropagation()">
                            👁️ Voir détails
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>