<div class="container mt-4">
    <div class="page-header">
        <h2><span class="page-icon">✏️</span> Modifier l'objet</h2>
        <p>Mettez à jour les informations de votre objet</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card">
                <form method="POST" action="/edit-objet/<?= $objet['id'] ?>" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Titre de l'objet *</label>
                        <input type="text" class="form-control form-control-lg" name="titre" value="<?= htmlspecialchars($objet['titre']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Description *</label>
                        <textarea class="form-control" name="description" rows="5" required><?= htmlspecialchars($objet['description']) ?></textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Catégorie *</label>
                            <select class="form-select form-select-lg" name="categorie" required>
                                <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $c['id'] == $objet['categorie_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nom']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Prix estimé (Ar) *</label>
                            <input type="number" class="form-control form-control-lg" name="prix" value="<?= $objet['prix_estime'] ?>" required min="0">
                        </div>
                    </div>

                    <?php if(!empty($photos)): ?>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Photos actuelles</label>
                        <div class="row g-2">
                            <?php foreach($photos as $photo): ?>
                            <div class="col-md-3">
                                <img src="/uploads/<?= htmlspecialchars($photo['fichier']) ?>" class="img-thumbnail" alt="Photo">
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Ajouter des photos</label>
                        <input type="file" class="form-control" name="photos[]" accept="image/*" multiple>
                        <small class="text-muted">Formats acceptés: JPG, PNG, GIF</small>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary btn-lg flex-fill">
                            <span>✓</span> Enregistrer les modifications
                        </button>
                        <a href="/mes-objets" class="btn btn-outline-secondary btn-lg">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>