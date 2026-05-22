<?php
// ============================================================
// controllers/FormationController.php
// Affiche la liste des formations avec filtre de niveau optionnel
// ============================================================
require_once 'models/Formation.php';

// Filtre niveau depuis l'URL (optionnel)
$niveau   = $_GET['niveau'] ?? '';
$niveaux  = ['Débutant', 'Intermédiaire', 'Avancé'];

if (!empty($niveau) && in_array($niveau, $niveaux)) {
    $formations = Formation::getByNiveau($niveau);
} else {
    $formations = Formation::getAll();
    $niveau     = '';
}

require 'views/formations.php';
?>
