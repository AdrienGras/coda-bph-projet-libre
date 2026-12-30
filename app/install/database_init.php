<?php

/**
 * Exécute install/db.sql : crée les tables du projet et y insère les données de démo.
 */
class DatabaseInitializer
{
    private const SUCCESS_MESSAGE = '✅ OK';
    private const ERROR_MESSAGE = '❌ Erreur';

    private ?PDO $pdo = null;

    public function initialize(): array
    {
        return [
            'Connexion à la base de données' => $this->stepConnect(),
            'Création des tables et import des données' => $this->stepRunSql(),
        ];
    }

    private function stepConnect(): string
    {
        try {
            $this->pdo = new PDO('mysql:host=mysql;dbname=projet;charset=utf8mb4', 'projet', 'projetpassword');
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return self::SUCCESS_MESSAGE;
        } catch (PDOException $e) {
            return $this->error($e);
        }
    }

    private function stepRunSql(): string
    {
        if ($this->pdo === null) {
            return self::ERROR_MESSAGE . ' : pas de connexion à la base de données';
        }

        try {
            $stmt = $this->pdo->query(file_get_contents(__DIR__ . '/db.sql'));
            // Le fichier contient plusieurs requêtes : sans parcourir tous leurs résultats, PDO passerait
            // sous silence une erreur située après la première.
            while ($stmt->nextRowset()) {
                continue;
            }
            return self::SUCCESS_MESSAGE;
        } catch (PDOException | ValueError $e) { // ValueError : db.sql est vide
            return $this->error($e);
        }
    }

    private function error(Throwable $e): string
    {
        return self::ERROR_MESSAGE . ' : ' . htmlspecialchars($e->getMessage(), ENT_QUOTES);
    }
}
