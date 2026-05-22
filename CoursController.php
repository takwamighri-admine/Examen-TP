<?php
// ============================================================
// controllers/CoursController.php
// Prépare les données pour la page cours (accès protégé par session)
// ============================================================

// Les données des chapitres (dans une vraie app, elles viendraient de la BD)
$chapitres = [
    [
        'numero'      => '01',
        'titre'       => 'Introduction & environnement',
        'description' => 'Installation des outils, présentation du programme et premiers pas.',
        'duree'       => '2h',
        'icone'       => '🚀',
    ],
    [
        'numero'      => '02',
        'titre'       => 'Fondamentaux théoriques',
        'description' => 'Concepts clés, terminologie et bases indispensables à maîtriser.',
        'duree'       => '3h',
        'icone'       => '📖',
    ],
    [
        'numero'      => '03',
        'titre'       => 'Travaux pratiques guidés',
        'description' => 'Exercices pas-à-pas avec corrections détaillées.',
        'duree'       => '4h',
        'icone'       => '🛠️',
    ],
    [
        'numero'      => '04',
        'titre'       => 'Projet fil rouge',
        'description' => 'Réalisation d\'un projet complet du début à la fin.',
        'duree'       => '6h',
        'icone'       => '💡',
    ],
    [
        'numero'      => '05',
        'titre'       => 'Évaluation & certification',
        'description' => 'QCM final, correction et délivrance de l\'attestation.',
        'duree'       => '2h',
        'icone'       => '🏆',
    ],
];

$formation_titre = $_SESSION['formation_titre'] ?? 'Votre Formation';
$prenom          = $_SESSION['etudiant_prenom'] ?? 'Étudiant';
$nom             = $_SESSION['etudiant_nom']    ?? '';

require 'views/cours.php';
?>
