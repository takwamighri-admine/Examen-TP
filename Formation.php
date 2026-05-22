<?php
// ============================================================
// models/Formation.php — Requêtes SQL sur la table formations
// ============================================================
require_once __DIR__ . '/Database.php';

class Formation {

    // Récupérer toutes les formations (triées par id)
    public static function getAll(): array {
        $pdo  = Database::connect();
        $stmt = $pdo->query('SELECT * FROM formations ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    // Récupérer les formations filtrées par niveau
    public static function getByNiveau(string $niveau): array {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM formations WHERE niveau = ? ORDER BY id ASC');
        $stmt->execute([$niveau]);
        return $stmt->fetchAll();
    }

    // Récupérer une seule formation par son id
    public static function getById(int $id): array|false {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM formations WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>
