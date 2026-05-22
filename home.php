<?php
$pageTitle = 'Accueil';
require 'views/partials/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="hero-content">
        <h1>Développez vos <span>compétences</span> numériques</h1>
        <p>Des formations professionnelles en informatique, data et cybersécurité, dispensées par des experts du domaine.</p>

        <div class="hero-stats">
            <div class="hero-stat">
                <strong>4+</strong>
                <span>Formations</span>
            </div>
            <div class="hero-stat">
                <strong>100%</strong>
                <span>En ligne</span>
            </div>
            <div class="hero-stat">
                <strong>Certifié</strong>
                <span>Iset'Com</span>
            </div>
        </div>

        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="index.php?page=formations" class="btn btn-primary">Voir les formations →</a>
            <a href="index.php?page=inscription" class="btn btn-secondary">S'inscrire maintenant</a>
        </div>
    </div>
</section>

<!-- Features -->
<div class="container">
    <h2 class="section-title">Pourquoi nous choisir ?</h2>
    <p class="section-sub">Un parcours complet, du débutant à l'expert, avec accompagnement personnalisé.</p>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">🚀</div>
            <h3>Accès immédiat</h3>
            <p>Commencez à apprendre dès validation de votre paiement, à votre rythme.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">👨‍🏫</div>
            <h3>Experts certifiés</h3>
            <p>Formateurs issus du monde académique et professionnel.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📜</div>
            <h3>Attestation délivrée</h3>
            <p>Recevez votre attestation de réussite à l'issue de chaque formation.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3>Tarifs accessibles</h3>
            <p>Des formations de qualité à des prix adaptés au marché tunisien.</p>
        </div>
    </div>

    <div style="text-align:center;margin-top:40px;">
        <a href="index.php?page=formations" class="btn btn-outline">Découvrir toutes les formations</a>
    </div>
</div>

<?php require 'views/partials/footer.php'; ?>
