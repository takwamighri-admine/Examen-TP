<?php
$pageTitle = 'Paiement';
require 'views/partials/header.php';
?>

<div class="container">
    <nav class="breadcrumb">
        <a href="index.php">Accueil</a>
        <span>›</span>
        <a href="index.php?page=formations">Formations</a>
        <span>›</span>
        Paiement
    </nav>

    <div class="form-section">
        <div class="paiement-card">
            <h1 class="form-title">💳 Simulation de paiement</h1>
            <p class="form-sub">Vérifiez les informations de votre commande avant de procéder.</p>

            <?php if ($erreur_paiement): ?>
                <div class="alert alert-error">
                    ❌ Le paiement a été refusé. Veuillez réessayer ou choisir un autre mode.
                </div>
            <?php endif; ?>

            <!-- Résumé de la commande -->
            <div class="paiement-resume">
                <h3>📋 Résumé de la commande</h3>
                <table>
                    <tr>
                        <td>Formation :</td>
                        <td><?= htmlspecialchars($inscription['formation_titre']) ?></td>
                    </tr>
                    <tr>
                        <td>Étudiant :</td>
                        <td><?= htmlspecialchars($inscription['prenom'] . ' ' . $inscription['nom']) ?></td>
                    </tr>
                    <tr>
                        <td>Email :</td>
                        <td><?= htmlspecialchars($inscription['email']) ?></td>
                    </tr>
                    <tr>
                        <td>Durée :</td>
                        <td><?= htmlspecialchars($inscription['duree']) ?></td>
                    </tr>
                    <tr>
                        <td>Niveau :</td>
                        <td><?= htmlspecialchars($inscription['niveau']) ?></td>
                    </tr>
                    <tr style="border-top:2px solid var(--border);margin-top:8px;">
                        <td style="padding-top:12px;"><strong>Total à payer :</strong></td>
                        <td style="padding-top:12px;" class="prix-total">
                            <strong><?= number_format($inscription['prix'], 2, ',', ' ') ?> DT</strong>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Formulaire de simulation -->
            <form method="POST" action="index.php?page=paiement&id=<?= $inscription['id'] ?>">
                <p style="font-size:0.88rem;color:var(--text-muted);margin-bottom:16px;">
                    ℹ Ceci est une <strong>simulation</strong>. Choisissez le résultat du paiement :
                </p>
                <div class="paiement-btns">
                    <button type="submit" name="mode" value="ok" class="btn btn-success">
                        ✅ Paiement réussi
                    </button>
                    <button type="submit" name="mode" value="echec" class="btn btn-danger">
                        ❌ Paiement refusé
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php 
// On récupère la page actuelle depuis l'URL, par défaut 'home' si vide
$currentPage = $_GET['page'] ?? 'home'; 

// On affiche le stepper UNIQUEMENT sur les pages du tunnel (inscription, paiement, succes)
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
</div>

<?php require 'views/partials/footer.php'; ?>
