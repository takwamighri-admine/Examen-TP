<?php
// views/succes.php
$pageTitle = 'Confirmation d\'inscription';
require 'views/partials/header.php';
?>

<div class="container">
    
    <?php 
    $currentPage = $_GET['page'] ?? 'home'; 
    if (in_array($currentPage, ['inscription', 'paiement', 'succes'])): 
    ?>
        <ul class="stepper">
            <li class="step <?= ($currentPage == 'inscription') ? 'active' : '' ?>">
                <div class="step-number">1</div>
                <div class="step-label">Inscription</div>
            </li>
            <li class="step <?= ($currentPage == 'paiement') ? 'active' : '' ?>">
                <div class="step-number">2</div>
                <div class="step-label">Paiement</div>
            </li>
            <li class="step <?= ($currentPage == 'succes') ? 'active' : '' ?>">
                <div class="step-number">3</div>
                <div class="step-label">Validation</div>
            </li>
            <li class="step">
                <div class="step-number">4</div>
                <div class="step-label">Accès Cours</div>
            </li>
        </ul>
    <?php endif; ?>

    <section class="succes-section" style="text-align: center;">
        
        <div class="success-icon-circle">✓</div>
        
        <h1 style="font-size: 1.7rem; margin-bottom: 0.5rem; color: var(--primary-d);">Paiement Validé !</h1>
        <p style="color: var(--muted); font-size: 0.95rem; margin-bottom: 2rem;">
            Votre inscription a été enregistrée avec succès.
        </p>

        <div class="invoice-box">
            <div class="invoice-header">
                <span>REÇU DE PAIEMENT</span>
                <strong>N° REC-<?= rand(1000, 9999) ?></strong>
            </div>
            
            <div class="invoice-body">
                <div class="invoice-row">
                    <span>Statut :</span>
                    <span class="badge-success-clean">Confirmé</span>
                </div>
                <div class="invoice-row">
                    <span>Date :</span>
                    <strong><?= date('d/m/Y à H:i') ?></strong>
                </div>
                <div class="invoice-row" style="border-top: 1px dashed var(--border); padding-top: 0.75rem; margin-top: 0.75rem;">
                    <span>Formation :</span>
                    <strong style="color: var(--text);"><?= htmlspecialchars($_SESSION['formation_titre'] ?? 'Votre formation') ?></strong>
                </div>
                <div class="invoice-row">
                    <span>Montant réglé :</span>
                    <strong style="color: var(--primary-d); font-size: 1.1rem;"><?= htmlspecialchars($_SESSION['formation_prix'] ?? '0') ?> DT</strong>
                </div>
            </div>
            
            <div class="invoice-sawtooth"></div>
        </div>

        <p style="font-size: 0.88rem; color: var(--muted); margin: 2rem 0 1rem 0;">
            Vous pouvez dès maintenant accéder à votre espace d'étude privé.
        </p>

        <a href="index.php?page=cours" class="btn btn-primary" style="display: inline-block; width: 100%; font-weight: 600; text-decoration: none; text-align: center; line-height: 1.2;">
            Accéder à mon Espace Cours →
        </a>
    </section>
</div>

<?php require 'views/partials/footer.php'; ?>