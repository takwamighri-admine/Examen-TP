<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'GestionFormations') ?> — FormaPro</title>
<link rel="stylesheet" href="assets/style.css?v=<?= time(); ?>">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        🎓 <span>Forma</span>Pro
    </a>
    <ul class="navbar-nav">
        <li><a href="index.php" <?= (!isset($_GET['page']) || $_GET['page'] === 'home') ? 'class="active"' : '' ?>>Accueil</a></li>
        <li><a href="index.php?page=formations" <?= (($_GET['page'] ?? '') === 'formations') ? 'class="active"' : '' ?>>Formations</a></li>
        <li><a href="index.php?page=inscription" <?= (($_GET['page'] ?? '') === 'inscription') ? 'class="active"' : '' ?>>S'inscrire</a></li>
        <?php if (isset($_SESSION['paiement_ok']) && $_SESSION['paiement_ok']): ?>
        <li><a href="index.php?page=cours" <?= (($_GET['page'] ?? '') === 'cours') ? 'class="active"' : '' ?>>📚 Mes cours</a></li>
        <?php endif; ?>
    </ul>
</nav>
