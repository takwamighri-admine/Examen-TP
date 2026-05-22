<?php
$pageTitle = 'Inscription';
require 'views/partials/header.php';
?>

<div class="container">
    <nav class="breadcrumb">
        <a href="index.php">Accueil</a>
        <span>›</span>
        <a href="index.php?page=formations">Formations</a>
        <span>›</span>
        Inscription
    </nav>

    <div class="form-section">
        <div class="form-card">
            <h1 class="form-title">Formulaire d'inscription</h1>
            <p class="form-sub">Remplissez ce formulaire pour vous inscrire à une formation. Vous serez redirigé vers le paiement.</p>

            <!-- Affichage des erreurs -->
            <?php if (!empty($erreurs)): ?>
                <div class="alert alert-error">
                    <strong>⚠ Erreurs détectées :</strong>
                    <ul>
                        <?php foreach ($erreurs as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=inscription">

                <div class="form-row">
                    <div class="form-group">
                        <label>Nom <span class="req">*</span></label>
                        <input type="text" name="nom"
                               value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
                               placeholder="Ex : Mighri"
                               required>
                    </div>
                    <div class="form-group">
                        <label>Prénom <span class="req">*</span></label>
                        <input type="text" name="prenom"
                               value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"
                               placeholder="Ex : Takwa"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Adresse Email <span class="req">*</span></label>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="exemple@email.com"
                           required>
                </div>

                <div class="form-group">
                    <label>Formation choisie <span class="req">*</span></label>
                    <select name="formation_id" required>
                        <option value="">-- Sélectionnez une formation --</option>
                        <?php foreach ($formations as $f): ?>
                            <option value="<?= $f['id'] ?>"
                                <?php
                                $selVal = $_POST['formation_id'] ?? $formation_preselect;
                                echo ($selVal == $f['id']) ? 'selected' : '';
                                ?>>
                                <?= htmlspecialchars($f['titre']) ?>
                                — <?= number_format($f['prix'], 2, ',', ' ') ?> DT
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Continuer vers le paiement →
                </button>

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
