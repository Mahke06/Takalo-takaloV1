<div class="container mt-4">
    <div class="page-header">
        <h2><span class="page-icon">🔄</span> Mes échanges</h2>
        <p>Gérez vos propositions d'échange</p>
    </div>

    <div class="exchange-tabs">
        <ul class="nav nav-tabs nav-fill" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#envoyes">
                    📤 Propositions envoyées (<?= count($echangesEnvoyes) ?>)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#recus">
                    📥 Propositions reçues (<?= count($echangesRecus) ?>)
                </a>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="envoyes">
                <?php if(empty($echangesEnvoyes)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📤</div>
                    <h4>Aucune proposition envoyée</h4>
                    <p>Explorez les objets et proposez des échanges</p>
                    <a href="/liste-objets" class="btn btn-primary">
                        <span>🔍</span> Explorer les objets
                    </a>
                </div>
                <?php else: ?>
                <div class="exchange-list">
                    <?php foreach($echangesEnvoyes as $e): ?>
                    <div class="exchange-item exchange-<?= $e['statut'] ?>">
                        <div class="exchange-objects">
                            <div class="exchange-object">
                                <div class="exchange-label">Mon objet</div>
                                <?php if($e['ma_photo']): ?>
                                <img src="/uploads/<?= htmlspecialchars($e['ma_photo']) ?>" alt="Photo">
                                <?php else: ?>
                                <div class="no-image-small">📷</div>
                                <?php endif; ?>
                                <h6><?= htmlspecialchars($e['mon_objet']) ?></h6>
                                <p class="price"><?= number_format($e['mon_prix'], 0, ',', ' ') ?> Ar</p>
                            </div>

                            <div class="exchange-arrow">
                                <span>⟷</span>
                            </div>

                            <div class="exchange-object">
                                <div class="exchange-label">Objet demandé</div>
                                <?php if($e['autre_photo']): ?>
                                <img src="/uploads/<?= htmlspecialchars($e['autre_photo']) ?>" alt="Photo">
                                <?php else: ?>
                                <div class="no-image-small">📷</div>
                                <?php endif; ?>
                                <h6><?= htmlspecialchars($e['autre_objet']) ?></h6>
                                <p class="price"><?= number_format($e['autre_prix'], 0, ',', ' ') ?> Ar</p>
                            </div>
                        </div>

                        <div class="exchange-info">
                            <div class="exchange-user">👤 <?= htmlspecialchars($e['autre_user']) ?></div>
                            <div class="exchange-date">📅 <?= date('d/m/Y H:i', strtotime($e['date_proposition'])) ?></div>
                            <div class="exchange-status status-<?= $e['statut'] ?>">
                                <?php if($e['statut'] == 'en_attente'): ?>
                                    ⏳ En attente
                                <?php elseif($e['statut'] == 'accepte'): ?>
                                    ✓ Accepté
                                <?php else: ?>
                                    ✗ Refusé
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="tab-pane fade" id="recus">
                <?php if(empty($echangesRecus)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📥</div>
                    <h4>Aucune proposition reçue</h4>
                    <p>Vous recevrez des notifications quand quelqu'un proposera un échange</p>
                </div>
                <?php else: ?>
                <div class="exchange-list">
                    <?php foreach($echangesRecus as $e): ?>
                    <div class="exchange-item exchange-<?= $e['statut'] ?>">
                        <div class="exchange-objects">
                            <div class="exchange-object">
                                <div class="exchange-label">Objet proposé</div>
                                <?php if($e['autre_photo']): ?>
                                <img src="/uploads/<?= htmlspecialchars($e['autre_photo']) ?>" alt="Photo">
                                <?php else: ?>
                                <div class="no-image-small">📷</div>
                                <?php endif; ?>
                                <h6><?= htmlspecialchars($e['autre_objet']) ?></h6>
                                <p class="price"><?= number_format($e['autre_prix'], 0, ',', ' ') ?> Ar</p>
                            </div>

                            <div class="exchange-arrow">
                                <span>⟷</span>
                            </div>

                            <div class="exchange-object">
                                <div class="exchange-label">Mon objet</div>
                                <?php if($e['ma_photo']): ?>
                                <img src="/uploads/<?= htmlspecialchars($e['ma_photo']) ?>" alt="Photo">
                                <?php else: ?>
                                <div class="no-image-small">📷</div>
                                <?php endif; ?>
                                <h6><?= htmlspecialchars($e['mon_objet']) ?></h6>
                                <p class="price"><?= number_format($e['mon_prix'], 0, ',', ' ') ?> Ar</p>
                            </div>
                        </div>

                        <div class="exchange-info">
                            <div class="exchange-user">👤 <?= htmlspecialchars($e['autre_user']) ?></div>
                            <div class="exchange-date">📅 <?= date('d/m/Y H:i', strtotime($e['date_proposition'])) ?></div>
                            <div class="exchange-status status-<?= $e['statut'] ?>">
                                <?php if($e['statut'] == 'en_attente'): ?>
                                    ⏳ En attente de votre décision
                                <?php elseif($e['statut'] == 'accepte'): ?>
                                    ✓ Accepté
                                <?php else: ?>
                                    ✗ Refusé
                                <?php endif; ?>
                            </div>

                            <?php if($e['statut'] == 'en_attente'): ?>
                            <div class="exchange-actions">
                                <a href="/accepter-echange/<?= $e['id'] ?>" class="btn btn-success" onclick="return confirm('Confirmer l\'acceptation de cet échange ?')">
                                    ✓ Accepter
                                </a>
                                <a href="/refuser-echange/<?= $e['id'] ?>" class="btn btn-danger" onclick="return confirm('Confirmer le refus de cet échange ?')">
                                    ✗ Refuser
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>