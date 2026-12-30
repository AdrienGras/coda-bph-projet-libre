-- Les tables et les données de démo de votre projet.
--
-- Ce fichier est exécuté par https://localhost/install. Il doit pouvoir être relancé autant de fois que
-- nécessaire : chaque table est donc supprimée, puis recréée.
--
-- Remplacez la table d'exemple ci-dessous par les vôtres.

SET NAMES utf8mb4;

-- Le temps de tout recréer, MySQL ne vérifie plus les clés étrangères : l'ordre des DROP n'a pas d'importance.
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS message;

CREATE TABLE message (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO message (content) VALUES
    ('Première ligne de démo'),
    ('Deuxième ligne de démo');

SET FOREIGN_KEY_CHECKS = 1;
