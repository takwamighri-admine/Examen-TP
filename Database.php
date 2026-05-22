<?php
// ============================================================
// models/Database.php — Connexion PDO (patron Singleton)
// ============================================================
// Une seule connexion PDO partagée dans toute l'application.
// Évite d'ouvrir plusieurs connexions MySQL simultanées.

class Database {
    private static $instance = null;

    public static function connect(): PDO {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'mysql:host=localhost;dbname=gestion_formations;charset=utf8mb4',
                    'root',
                    '',
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die('<div style="color:red;font-family:Arial;padding:20px;">
                    <strong>Erreur de connexion BD :</strong> ' . $e->getMessage() . '
                    <br><small>Vérifiez que XAMPP/MySQL est démarré.</small>
                </div>');
            }
        }
        return self::$instance;
    }
}
?>
