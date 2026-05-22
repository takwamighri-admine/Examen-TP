<?php
$pageTitle = 'Nos Formations';
require 'views/partials/header.php';

// Map niveau → classe badge
$badgeClass = [
    'Débutant'      => 'badge-debutant',
    'Intermédiaire' => 'badge-intermediaire',
    'Avancé'        => 'badge-avance',
];
?>

<div class="container">
    <nav class="breadcrumb">
        <a href="index.php">Accueil</a>
        <span>›</span>
        Formations
    </nav>

    <h1 class="section-title">Nos Formations</h1>
    <p class="section-sub">Choisissez la formation qui correspond à vos objectifs.</p>

    <!-- Filtres par niveau -->
    <div class="filtres">
        <a href="index.php?page=formations"
           class="filtre-btn <?= $niveau === '' ? 'active' : '' ?>">
            Toutes
        </a>
        <a href="index.php?page=formations&niveau=Débutant"
           class="filtre-btn <?= $niveau === 'Débutant' ? 'active' : '' ?>">
            🟢 Débutant
        </a>
        <a href="index.php?page=formations&niveau=Intermédiaire"
           class="filtre-btn <?= $niveau === 'Intermédiaire' ? 'active' : '' ?>">
            🟡 Intermédiaire
        </a>
        <a href="index.php?page=formations&niveau=Avancé"
           class="filtre-btn <?= $niveau === 'Avancé' ? 'active' : '' ?>">
            🔴 Avancé
        </a>
    </div>

    <?php if (empty($formations)): ?>
        <div class="alert alert-error" style="margin-top:24px;">
            Aucune formation disponible pour ce niveau pour le moment.
        </div>
    <?php else: ?>
        <div class="formations-grid">
            <?php foreach ($formations as $f): ?>
                <div class="card">
                    <div class="card-header">
                        <div class="card-niveau"><?= htmlspecialchars($f['niveau']) ?></div>
                        <div class="card-titre"><?= htmlspecialchars($f['titre']) ?></div>
                    </div>
                    <div class="card-body">
                        <p class="card-desc"><?= htmlspecialchars($f['description']) ?></p>
                        <div class="card-meta">
                            <span>⏱ <?= htmlspecialchars($f['duree']) ?></span>
                            <span>
                                <span class="badge <?= $badgeClass[$f['niveau']] ?? '' ?>">
                                    <?= htmlspecialchars($f['niveau']) ?>
                                </span>
                            </span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="card-prix">
                            <?= number_format($f['prix'], 2, ',', ' ') ?> DT
                            <small>/ formation</small>
                        </div>
                        <a href="index.php?page=inscription&formation_id=<?= $f['id'] ?>"
                           class="btn btn-primary">
                            S'inscrire
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require 'views/partials/footer.php'; ?>
