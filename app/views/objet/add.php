<div class="container mt-4">
    <div class="page-header">
        <h2><span class="page-icon">➕</span> Ajouter un nouvel objet</h2>
        <p>Remplissez les informations de votre objet</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card"> 
               <form method="POST" action="/add-objet" enctype="multipart/form-data" id="addObjetForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Titre de l'objet *</label>
                        <input type="text" class="form-control form-control-lg" name="titre" placeholder="Ex: iPhone 12 Pro" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Description *</label>
                        <textarea class="form-control" name="description" rows="5" placeholder="Décrivez votre objet en détail..." required></textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Catégorie *</label>
                            <select class="form-select form-select-lg" name="categorie" required>
                                <option value="">Choisir une catégorie</option>
                                <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Prix estimé (Ar) *</label>
                            <input type="number" class="form-control form-control-lg" name="prix" placeholder="Ex: 500000" required min="0">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Photos (1 à 5 photos)</label>
                        <input type="file" class="form-control" name="photos[]" accept="image/*" multiple>
                        <small class="text-muted">Formats acceptés: JPG, PNG, GIF (Max 5 photos)</small>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary btn-lg flex-fill">
                            <span>✓</span> Ajouter l'objet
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