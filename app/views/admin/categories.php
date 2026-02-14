<div class="container mt-4">
    <div class="admin-header">
        <h2><span class="admin-icon">📂</span> Gestion des catégories</h2>
        <p>Ajouter, modifier ou supprimer des catégories</p>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-card">
                <h4>Ajouter une catégorie</h4>
                <form method="POST" action="/admin/add-category" id="addCategoryForm">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom de la catégorie</label>
                        <input type="text" class="form-control" name="nom" placeholder="Ex: Électronique" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <span>➕</span> Ajouter
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="table-card">
                <h4>Liste des catégories (<?= count($categories) ?>)</h4>
                
                <?php if(empty($categories)): ?>
                <div class="alert alert-info">
                    Aucune catégorie pour le moment
                </div>
                <?php else: ?>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categories as $cat): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($cat['nom']) ?></strong>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="editCategory(<?= $cat['id'] ?>, '<?= htmlspecialchars($cat['nom']) ?>')">
                                    ✏️ Modifier
                                </button>
                                <a href="/admin/delete-category/<?= $cat['id'] ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">
                                    🗑️ Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier la catégorie</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom de la catégorie</label>
                        <input type="text" class="form-control" name="nom" id="editNom" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCategory(id, nom) {
    document.getElementById('editNom').value = nom;
    document.getElementById('editForm').action = '/admin/edit-category/' + id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

const addCatForm = document.getElementById('addCategoryForm');
if(addCatForm) {
    let isSubmitting = false;
    addCatForm.addEventListener('submit', function(e) {
        if(isSubmitting) {
            e.preventDefault();
            return false;
        }
        isSubmitting = true;
        const btn = this.querySelector('button[type="submit"]');
        if(btn) {
            btn.disabled = true;
            btn.innerHTML = '<span>⏳</span> Ajout en cours...';
        }
    });
}
</script>