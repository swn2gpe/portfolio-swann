-- ============================================================
-- Portfolio Swann Phibel — Schéma de base de données
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- Table : me_contacter (formulaire de contact)
CREATE TABLE IF NOT EXISTS `me_contacter` (
  `id`         INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
  `nom`        VARCHAR(100)  NOT NULL,
  `prenom`     VARCHAR(100)  NOT NULL,
  `email`      VARCHAR(150)  NOT NULL,
  `message`    TEXT          NOT NULL,
  `interets`   JSON          DEFAULT NULL,
  `date_envoi` DATETIME      NOT NULL,
  `statut`     VARCHAR(20)   NOT NULL DEFAULT 'non_lu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
