-- ============================================================================
-- DAYFLOW — Base de données COMPLÈTE (installation neuve)
-- Importer ce fichier dans phpMyAdmin (onglet « Importer »). Il crée la base
-- `dayflow_db`, toutes les tables et les comptes de départ.
-- ATTENTION : si la base dayflow_db existe déjà, elle est SUPPRIMÉE puis recréée.
--   -> Pour conserver une base existante, utiliser plutôt migration_02_admin.sql
--
-- Tables : users, taches, historique, notification
-- (la table paiement sera ajoutée avec FedaPay)
--
-- Compte administrateur :  admin@gmail.com  /  admin@password2026
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS `dayflow_db`;
CREATE DATABASE `dayflow_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `dayflow_db`;

-- ----------------------------------------------------------------------------
-- Table users : comptes utilisateurs ET administrateur (colonne role)
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id`                int(11)      NOT NULL AUTO_INCREMENT,
  `nom`               varchar(100) NOT NULL,
  `sexe`              varchar(50)  NOT NULL,
  `age`               varchar(10)  NOT NULL,
  `photo`             varchar(150) NOT NULL DEFAULT '',
  `email`             varchar(255) NOT NULL,
  `telephone`         varchar(20)  NOT NULL DEFAULT '',
  `mode_notification` enum('message','email')       NOT NULL DEFAULT 'message',
  `statut`            enum('actif','inactif')       NOT NULL DEFAULT 'actif',
  `role`              enum('utilisateur','admin')   NOT NULL DEFAULT 'utilisateur',
  `date_inscription`  datetime     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `motDePasse`        varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- Table taches
-- ----------------------------------------------------------------------------
CREATE TABLE `taches` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     int(11)      NOT NULL,
  `nom`         varchar(150) NOT NULL,
  `description` varchar(255) NOT NULL,
  `date`        date         NOT NULL,
  `heure`       time         NOT NULL,
  `statut`      enum('prevue','en_cours','terminee') NOT NULL DEFAULT 'prevue',
  PRIMARY KEY (`id`),
  KEY `idx_taches_user_date` (`user_id`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- Table historique : actions de l'utilisateur sur ses tâches
-- ----------------------------------------------------------------------------
CREATE TABLE `historique` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     int(11)      NOT NULL,
  `action`      enum('ajout','modification','statut','suppression') NOT NULL,
  `tache_nom`   varchar(150) NOT NULL,
  `details`     varchar(255) NOT NULL DEFAULT '',
  `date_action` datetime     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_hist_user_date` (`user_id`, `date_action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- Table notification : alertes de l'administrateur et rappels du système
-- ----------------------------------------------------------------------------
CREATE TABLE `notification` (
  `id`           int(11)    NOT NULL AUTO_INCREMENT,
  `user_id`      int(11)    NOT NULL,
  `tache_id`     int(11)    DEFAULT NULL,
  `type`         enum('alerte','rappel')    NOT NULL,
  `canal`        enum('message','email')    NOT NULL,
  `message`      text       NOT NULL,
  `echeance`     datetime   DEFAULT NULL COMMENT 'Date/heure de la tâche visée par un rappel',
  `date_envoi`   datetime   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `statut_envoi` enum('en_attente','envoyee','echouee') NOT NULL DEFAULT 'en_attente',
  `tentatives`   tinyint    NOT NULL DEFAULT 0,
  `lue`          tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_notif_user` (`user_id`, `lue`, `date_envoi`),
  UNIQUE KEY `uniq_rappel` (`tache_id`, `type`, `echeance`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ----------------------------------------------------------------------------
-- Données de départ
-- ----------------------------------------------------------------------------
-- Administrateur : admin@gmail.com / admin@password2026
-- Utilisateurs existants : mots de passe inchangés (hachés)
INSERT INTO `users` (`id`, `nom`, `sexe`, `age`, `photo`, `email`, `telephone`, `mode_notification`, `statut`, `role`, `date_inscription`, `motDePasse`) VALUES
(1, 'Mouhassin ALI', 'homme', '20', 'Capture d’écran du 2025-07-02 15-59-01.png', 'mouhassinali8@gmail.com', '', 'message', 'actif', 'utilisateur', '2026-10-27 09:00:00', '$2y$10$V6rJ8ndCFr3sNWqteiGE/uAsZdBMSBBm7lUoEHXLKS3UdqXYAq8PC'),
(2, 'Administrateur', 'homme', '30', '', 'admin@gmail.com', '', 'email', 'actif', 'admin', '2026-11-21 09:00:00', '$2y$10$EzSKjwJXdqUZlP.vbHy/AOjS.p1Q2jUkP5sEkaoA571JebzlboL8m'),
(3, 'Ghost', 'homme', '20', 'Capture d’écran du 2025-11-26 22-37-43.png', 'ghost@gmail.com', '', 'message', 'actif', 'utilisateur', '2026-10-27 09:00:00', '$2y$10$JcbHcpH4Uvt3axj9vKegJ.6Ol25dPFHBnRilsaoVR/sNJR5wKK9fW');

INSERT INTO `taches` (`id`, `user_id`, `nom`, `description`, `date`, `heure`, `statut`) VALUES
(8, 1, 'Sortir', 'Sortir pour aller chez Kéni', '2026-10-31', '17:00:00', 'terminee');

-- Compteurs d'auto-incrément
ALTER TABLE `users`  AUTO_INCREMENT = 12;
ALTER TABLE `taches` AUTO_INCREMENT = 9;
