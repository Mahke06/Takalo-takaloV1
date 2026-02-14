<div class="container mt-4">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><span class="page-icon">📦</span> Mes objets</h2>
            <p>Gérez votre collection d'objets</p>
        </div>
        <a href="/add-objet" class="btn btn-primary">
            <span>➕</span> Ajouter un objet
        </a>
    </div>

    <?php if(empty($objets)): ?>
    <div class="empty-state">
        <div class="empty-icon">📦</div>
        <h4>Aucun objet pour le moment</h4>
        <p>Commencez par ajouter votre premier objet</p>
        <a href="/add-objet" class="btn btn-primary">
            <span>➕</span> Ajouter mon premier objet
        </a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach($objets as $o): ?>
        <div class="col-md-4">
            <div class="objet-card">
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
                    <p class="objet-description"><?= htmlspecialchars(substr($o['description'], 0, 80)) ?>...</p>
                    <div class="objet-price"><?= number_format($o['prix_estime'], 0, ',', ' ') ?> Ar</div>
                    
                    <div class="objet-actions">
                        <a href="/edit-objet/<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary">
                            ✏️ Modifier
                        </a>
                        <a href="/historique-objet/<?= $o['id'] ?>" class="btn btn-sm btn-outline-info">
                            📜 Historique
                        </a>
                        <a href="/delete-objet/<?= $o['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet objet ?')">
                            🗑️ Supprimer
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>