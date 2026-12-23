-- Boutique de quartier : structure et données d'exemple
-- À importer dans une base VIDE, puis lancer : php artisan comptes:motdepasse

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `clients` (`id`, `nom`, `telephone`, `photo`, `created_at`, `updated_at`) VALUES (1,'Mama Odette','060000001',NULL,'2026-12-13 02:23:20','2026-12-13 02:23:20');
INSERT INTO `clients` (`id`, `nom`, `telephone`, `photo`, `created_at`, `updated_at`) VALUES (2,'Papa Jean','060000002',NULL,'2026-12-13 02:23:20','2026-12-13 02:23:20');
INSERT INTO `clients` (`id`, `nom`, `telephone`, `photo`, `created_at`, `updated_at`) VALUES (3,'Tante Rose','060000003',NULL,'2026-12-13 02:23:20','2026-12-13 02:23:20');
INSERT INTO `clients` (`id`, `nom`, `telephone`, `photo`, `created_at`, `updated_at`) VALUES (4,'Grand Frère Eddy','068236598',NULL,'2026-12-13 02:23:20','2026-12-14 08:46:12');
INSERT INTO `clients` (`id`, `nom`, `telephone`, `photo`, `created_at`, `updated_at`) VALUES (5,'Junior Malonga','064236985',NULL,'2026-12-13 13:49:16','2026-12-13 13:49:16');
INSERT INTO `clients` (`id`, `nom`, `telephone`, `photo`, `created_at`, `updated_at`) VALUES (6,'Patric','064522369',NULL,'2026-12-13 13:54:30','2026-12-13 13:54:30');
INSERT INTO `clients` (`id`, `nom`, `telephone`, `photo`, `created_at`, `updated_at`) VALUES (7,'Marie NGOMA','064582369',NULL,'2026-12-14 06:07:55','2026-12-14 06:07:55');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `clotures` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `jour` date NOT NULL,
  `fond` int(10) unsigned NOT NULL,
  `attendu` int(11) NOT NULL,
  `compte` int(10) unsigned NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clotures_jour_unique` (`jour`),
  KEY `clotures_user_id_foreign` (`user_id`),
  CONSTRAINT `clotures_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `depenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `jour` date NOT NULL,
  `categorie` varchar(255) NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `montant` int(10) unsigned NOT NULL,
  `mode_paiement` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `depenses_user_id_foreign` (`user_id`),
  KEY `depenses_jour_index` (`jour`),
  CONSTRAINT `depenses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `fournisseurs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `heure_ouverture` time DEFAULT NULL,
  `heure_fermeture` time DEFAULT NULL,
  `jours` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`jours`)),
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `fournisseurs` (`id`, `nom`, `contact`, `telephone`, `adresse`, `heure_ouverture`, `heure_fermeture`, `jours`, `notes`, `created_at`, `updated_at`) VALUES (1,'Grossiste Les Palmiers','Mr Brice','060100001','Marché Total, Brazzaville','07:30:00','17:30:00','[\"lun\",\"mar\",\"mer\",\"jeu\",\"ven\",\"sam\"]','Livraison sous 48 h. Paiement à la livraison.','2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `fournisseurs` (`id`, `nom`, `contact`, `telephone`, `adresse`, `heure_ouverture`, `heure_fermeture`, `jours`, `notes`, `created_at`, `updated_at`) VALUES (2,'Alimentation du Centre','Mme Joëlle','060100002','Poto-Poto, Brazzaville','08:00:00','18:00:00','[\"lun\",\"mar\",\"mer\",\"jeu\",\"ven\"]','Livraison sous 48 h. Paiement à la livraison.','2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `fournisseurs` (`id`, `nom`, `contact`, `telephone`, `adresse`, `heure_ouverture`, `heure_fermeture`, `jours`, `notes`, `created_at`, `updated_at`) VALUES (3,'Dépôt Bacongo','Mr Fabrice','060100003','Bacongo, Brazzaville','08:00:00','16:00:00','[\"lun\",\"mar\",\"mer\",\"jeu\",\"ven\",\"sam\"]','Livraison sous 48 h. Paiement à la livraison.','2026-12-18 03:52:34','2026-12-18 03:52:34');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ligne_ventes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vente_id` bigint(20) unsigned NOT NULL,
  `produit_id` bigint(20) unsigned NOT NULL,
  `quantite` int(10) unsigned NOT NULL,
  `prix_unitaire` int(10) unsigned NOT NULL,
  `prix_achat` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ligne_ventes_vente_id_foreign` (`vente_id`),
  KEY `ligne_ventes_produit_id_foreign` (`produit_id`),
  CONSTRAINT `ligne_ventes_produit_id_foreign` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  CONSTRAINT `ligne_ventes_vente_id_foreign` FOREIGN KEY (`vente_id`) REFERENCES `ventes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=111 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (1,1,1,2,500,350,'2026-12-13 13:41:20','2026-12-13 13:41:20');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (2,2,3,1,500,350,'2026-12-13 13:44:23','2026-12-13 13:44:23');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (3,3,7,1,900,680,'2026-12-13 13:55:58','2026-12-13 13:55:58');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (4,4,6,1,1800,1450,'2026-12-14 06:08:05','2026-12-14 06:08:05');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (5,5,1,3,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (6,5,3,3,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (7,5,14,1,100,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (8,6,9,3,300,200,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (9,6,14,1,100,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (10,6,8,3,700,520,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (11,6,5,4,1200,950,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (12,7,5,3,1200,950,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (13,7,12,4,400,280,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (14,7,8,4,700,520,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (15,7,16,4,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (16,8,9,4,300,200,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (17,8,8,4,700,520,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (18,9,5,1,1200,950,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (19,9,13,4,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (20,9,14,3,100,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (21,10,8,3,700,520,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (22,11,10,4,1500,1150,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (23,11,6,2,1800,1450,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (24,11,5,3,1200,950,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (25,11,2,1,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (26,12,1,4,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (27,12,3,3,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (28,13,3,1,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (29,13,8,3,700,520,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (30,13,12,2,400,280,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (31,14,4,3,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (32,14,10,1,1500,1150,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (33,14,14,3,100,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (34,14,1,4,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (35,15,6,1,1800,1450,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (36,15,1,3,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (37,16,9,1,300,200,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (38,17,14,2,100,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (39,17,3,1,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (40,18,1,2,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (41,18,8,2,700,520,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (42,19,10,4,1500,1150,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (43,19,5,3,1200,950,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (44,20,2,4,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (45,20,8,3,700,520,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (46,20,4,3,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (47,21,14,3,100,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (48,21,4,1,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (49,21,9,1,300,200,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (50,22,2,2,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (51,23,6,1,1800,1450,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (52,23,1,2,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (53,24,13,1,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (54,25,9,1,300,200,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (55,25,2,4,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (56,25,5,2,1200,950,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (57,26,3,4,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (58,27,5,2,1200,950,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (59,28,10,2,1500,1150,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (60,29,5,3,1200,950,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (61,29,17,1,75,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (62,30,6,1,1800,1450,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (63,30,10,4,1500,1150,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (64,30,4,3,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (65,31,6,2,1800,1450,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (66,31,3,3,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (67,31,13,1,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (68,31,9,1,300,200,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (69,32,3,4,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (70,32,17,3,75,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (71,33,1,2,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (72,33,16,1,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (73,33,12,1,400,280,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (74,33,2,1,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (75,34,3,4,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (76,34,17,4,75,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (77,35,16,4,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (78,35,9,3,300,200,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (79,36,2,2,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (80,36,8,4,700,520,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (81,36,4,3,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (82,36,3,1,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (83,37,5,2,1200,950,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (84,38,12,4,400,280,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (85,38,4,2,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (86,39,4,3,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (87,39,2,4,1000,750,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (88,39,12,4,400,280,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (89,40,6,3,1800,1450,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (90,40,16,2,500,350,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (91,41,17,3,75,60,'2026-12-18 03:52:34','2026-12-18 03:52:34');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (92,42,14,4,100,60,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (93,42,8,1,700,520,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (94,42,13,3,500,350,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (95,42,16,3,500,350,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (96,43,1,1,500,350,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (97,43,17,2,75,60,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (98,43,14,3,100,60,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (99,43,13,2,500,350,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (100,44,12,4,400,280,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (101,44,9,2,300,200,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (102,44,17,2,75,60,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (103,45,14,2,100,60,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (104,46,14,1,100,60,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (105,46,4,4,1000,750,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (106,47,1,3,500,350,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (107,47,6,2,1800,1450,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (108,48,17,2,75,60,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (109,48,14,4,100,60,'2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `prix_achat`, `created_at`, `updated_at`) VALUES (110,49,4,2,1000,750,'2026-12-18 03:52:35','2026-12-18 03:52:35');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2026_12_13_003701_create_produits_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2026_12_13_003718_create_clients_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2026_12_13_003733_create_ventes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2026_12_13_003754_create_ligne_ventes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2026_12_13_003811_create_paiements_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2026_12_14_091550_add_photo_to_clients_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2026_12_15_112205_create_fournisseurs_table',3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2026_12_15_112250_add_fournisseur_id_to_produits_table',3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2026_12_22_200000_add_prix_achat',4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2026_12_22_200100_create_mouvements_stock_table',4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2026_12_22_200200_add_reference_to_ventes_table',5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2026_12_22_200300_create_personal_access_tokens_table',5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2026_12_23_100000_add_annulation_et_mode_to_ventes',6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2026_12_23_100100_create_depenses_et_clotures_tables',6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2026_12_23_100200_create_reglages_et_comptes_actifs',6);
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mouvements_stock` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `produit_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `fournisseur_id` bigint(20) unsigned DEFAULT NULL,
  `vente_id` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `quantite` int(11) NOT NULL,
  `stock_apres` int(10) unsigned NOT NULL,
  `prix_achat` int(10) unsigned DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `mouvements_stock_produit_id_foreign` (`produit_id`),
  KEY `mouvements_stock_user_id_foreign` (`user_id`),
  KEY `mouvements_stock_fournisseur_id_foreign` (`fournisseur_id`),
  KEY `mouvements_stock_vente_id_foreign` (`vente_id`),
  CONSTRAINT `mouvements_stock_fournisseur_id_foreign` FOREIGN KEY (`fournisseur_id`) REFERENCES `fournisseurs` (`id`) ON DELETE SET NULL,
  CONSTRAINT `mouvements_stock_produit_id_foreign` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  CONSTRAINT `mouvements_stock_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `mouvements_stock_vente_id_foreign` FOREIGN KEY (`vente_id`) REFERENCES `ventes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (1,1,NULL,NULL,NULL,'initial',14,14,350,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (2,2,NULL,NULL,NULL,'initial',7,7,750,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (3,3,NULL,NULL,NULL,'initial',35,35,350,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (4,4,NULL,NULL,NULL,'initial',26,26,750,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (5,5,NULL,NULL,NULL,'initial',7,7,950,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (6,6,NULL,NULL,NULL,'initial',7,7,1450,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (7,7,NULL,NULL,NULL,'initial',2,2,680,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (8,8,NULL,NULL,NULL,'initial',8,8,520,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (9,9,NULL,NULL,NULL,'initial',29,29,200,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (10,10,NULL,NULL,NULL,'initial',3,3,1150,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (11,11,NULL,NULL,NULL,'initial',4,4,950,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (12,12,NULL,NULL,NULL,'initial',11,11,280,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (13,13,NULL,NULL,NULL,'initial',11,11,350,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (14,14,NULL,NULL,NULL,'initial',53,53,60,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (15,15,NULL,NULL,NULL,'initial',2,2,420,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (16,16,NULL,NULL,NULL,'initial',14,14,350,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (17,17,NULL,NULL,NULL,'initial',83,83,60,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (18,18,NULL,NULL,NULL,'initial',100,100,60,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (19,19,NULL,NULL,NULL,'initial',20,20,280,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
INSERT INTO `mouvements_stock` (`id`, `produit_id`, `user_id`, `fournisseur_id`, `vente_id`, `type`, `quantite`, `stock_apres`, `prix_achat`, `note`, `created_at`, `updated_at`) VALUES (20,20,NULL,NULL,NULL,'initial',10,10,60,NULL,'2026-12-22 21:49:14','2026-12-22 21:49:14');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `paiements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `montant` int(10) unsigned NOT NULL,
  `mode_paiement` varchar(255) NOT NULL,
  `date_paiement` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `paiements_client_id_foreign` (`client_id`),
  KEY `paiements_user_id_foreign` (`user_id`),
  CONSTRAINT `paiements_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  CONSTRAINT `paiements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `paiements` (`id`, `client_id`, `user_id`, `montant`, `mode_paiement`, `date_paiement`, `created_at`, `updated_at`) VALUES (1,1,2,500,'mtn_momo','2026-12-13 14:46:46','2026-12-13 13:46:46','2026-12-13 13:46:46');
INSERT INTO `paiements` (`id`, `client_id`, `user_id`, `montant`, `mode_paiement`, `date_paiement`, `created_at`, `updated_at`) VALUES (2,1,1,7000,'mtn_momo','2026-12-17 04:52:35','2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `paiements` (`id`, `client_id`, `user_id`, `montant`, `mode_paiement`, `date_paiement`, `created_at`, `updated_at`) VALUES (3,3,2,2000,'mtn_momo','2026-12-16 04:52:35','2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `paiements` (`id`, `client_id`, `user_id`, `montant`, `mode_paiement`, `date_paiement`, `created_at`, `updated_at`) VALUES (4,4,1,3500,'especes','2026-12-13 04:52:35','2026-12-18 03:52:35','2026-12-18 03:52:35');
INSERT INTO `paiements` (`id`, `client_id`, `user_id`, `montant`, `mode_paiement`, `date_paiement`, `created_at`, `updated_at`) VALUES (5,5,1,7000,'mtn_momo','2026-12-15 04:52:35','2026-12-18 03:52:35','2026-12-18 03:52:35');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `produits` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `categorie` varchar(255) NOT NULL,
  `prix_achat` int(10) unsigned DEFAULT NULL,
  `prix_vente` int(10) unsigned NOT NULL,
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `seuil_alerte` int(10) unsigned NOT NULL DEFAULT 5,
  `photo` varchar(255) DEFAULT NULL,
  `fournisseur_id` bigint(20) unsigned DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `produits_fournisseur_id_foreign` (`fournisseur_id`),
  CONSTRAINT `produits_fournisseur_id_foreign` FOREIGN KEY (`fournisseur_id`) REFERENCES `fournisseurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (1,'Eau minérale 1,5 L','boissons',350,500,14,10,'AkqYgcjBUIivW13k.jpg',1,1,'2026-12-13 02:23:20','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (2,'Jus de fruits 1 L','boissons',750,1000,7,8,'xUrV9sW8IWTlpFwM.jpg',1,1,'2026-12-13 02:23:20','2026-12-18 03:52:34');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (3,'Boisson gazeuse 50 cl','boissons',350,500,35,12,'lzkwLWcGp5clwepy.jpg',1,1,'2026-12-13 02:23:20','2026-12-18 03:52:34');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (4,'Riz 1 kg','alimentaire',750,1000,26,10,'zgusioGiTMDLCviR.jpg',2,1,'2026-12-13 02:23:20','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (5,'Sucre 1 kg','alimentaire',950,1200,7,8,'nMbDokSTel4PLpzP.jpg',2,1,'2026-12-13 02:23:20','2026-12-18 03:52:34');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (6,'Huile 1 L','alimentaire',1450,1800,7,6,'QVz6ET2TaQ7p0tKD.jpg',2,1,'2026-12-13 02:23:20','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (7,'Farine 1 kg','alimentaire',680,900,2,8,'9iqf5eRhqEvKkDiZ.jpg',2,1,'2026-12-13 02:23:20','2026-12-18 03:52:34');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (8,'Pâtes 500 g','alimentaire',520,700,8,8,'1adP7xIlKAtqS5WF.jpg',2,1,'2026-12-13 02:23:20','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (9,'Savon de ménage','hygiene',200,300,29,10,'o1Ei1Btw9vPieJMf.jpg',3,1,'2026-12-13 02:23:20','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (10,'Lessive 500 g','hygiene',1150,1500,3,5,'yTIF5yq0edFqxooo.jpg',3,1,'2026-12-13 02:23:20','2026-12-18 03:52:34');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (11,'Dentifrice','hygiene',950,1200,4,6,'YCAElrstIXqju1dr.jpg',3,1,'2026-12-13 02:23:20','2026-12-18 03:52:34');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (12,'Papier toilette','hygiene',280,400,11,8,'YB5rTXtJpTS0A7rE.jpg',3,1,'2026-12-13 02:23:20','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (13,'Piles AA (paire)','petits_articles',350,500,11,6,'4GA2J4oQAChzmdy4.jpg',3,1,'2026-12-13 02:23:20','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (14,'Allumettes','petits_articles',60,100,53,20,'XiTAK7ypJfErKTWG.jpg',3,1,'2026-12-13 02:23:20','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (15,'Bougies (lot de 4)','petits_articles',420,600,2,5,'7YhBDtGaYlfvCdkF.jpg',3,1,'2026-12-13 02:23:20','2026-12-18 03:52:34');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (16,'Cahier 100 pages','petits_articles',350,500,14,8,'EVXXuv4Jg4iuG0xf.jpg',3,1,'2026-12-13 02:23:20','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (17,'Pain','alimentaire',60,75,83,10,'8UbsQQQqVSLgioNG.jpg',2,1,'2026-12-13 12:14:56','2026-12-18 03:52:35');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (18,'Pain','alimentaire',60,75,100,10,NULL,2,0,'2026-12-13 12:19:29','2026-12-18 03:52:34');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (19,'Sardines 125g','alimentaire',280,400,20,5,'x9CYsbqpX8sWyE1q.jpg',2,1,'2026-12-18 04:11:55','2026-12-18 04:11:55');
INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_achat`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES (20,'Biscuits','alimentaire',60,100,10,5,'k2YG043zUnffMVmq.jpg',2,1,'2026-12-18 05:48:04','2026-12-18 06:12:47');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reglages` (
  `cle` varchar(255) NOT NULL,
  `valeur` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`cle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'vendeur',
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `actif`, `remember_token`, `created_at`, `updated_at`) VALUES (1,'Gérant','gerant@boutique.cg',NULL,'$2y$12$oDDk.r/0l/BcLJrpGsL79Ouqkpk0mMPmywECClB1kFkS1./5KUHPa','gerant',1,NULL,'2026-12-13 02:23:19','2026-12-22 21:50:28');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `actif`, `remember_token`, `created_at`, `updated_at`) VALUES (2,'Vendeur','vendeur@boutique.cg',NULL,'$2y$12$oDDk.r/0l/BcLJrpGsL79Ouqkpk0mMPmywECClB1kFkS1./5KUHPa','vendeur',1,NULL,'2026-12-13 02:23:19','2026-12-22 21:50:29');
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ventes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference` char(36) DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `client_id` bigint(20) unsigned DEFAULT NULL,
  `date_vente` datetime NOT NULL,
  `total` int(10) unsigned NOT NULL,
  `type_paiement` varchar(255) NOT NULL,
  `mode_paiement` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `annulee_le` datetime DEFAULT NULL,
  `annulee_par` bigint(20) unsigned DEFAULT NULL,
  `motif_annulation` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ventes_reference_unique` (`reference`),
  KEY `ventes_user_id_foreign` (`user_id`),
  KEY `ventes_client_id_foreign` (`client_id`),
  KEY `ventes_annulee_par_foreign` (`annulee_par`),
  KEY `ventes_annulee_le_index` (`annulee_le`),
  CONSTRAINT `ventes_annulee_par_foreign` FOREIGN KEY (`annulee_par`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ventes_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ventes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (1,NULL,2,4,'2026-12-13 14:41:20',1000,'comptant','especes','2026-12-13 13:41:20','2026-12-13 13:41:20',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (2,NULL,2,1,'2026-12-13 14:44:22',500,'credit',NULL,'2026-12-13 13:44:22','2026-12-13 13:44:22',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (3,NULL,1,6,'2026-12-13 14:55:58',900,'comptant','especes','2026-12-13 13:55:58','2026-12-13 13:55:58',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (4,NULL,1,7,'2026-12-14 07:08:05',1800,'comptant','especes','2026-12-14 06:08:05','2026-12-14 06:08:05',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (5,NULL,2,6,'2026-11-22 10:40:00',3100,'credit',NULL,'2026-11-22 09:40:00','2026-11-22 09:40:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (6,NULL,2,NULL,'2026-11-24 13:41:00',7900,'comptant','especes','2026-11-24 12:41:00','2026-11-24 12:41:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (7,NULL,2,2,'2026-12-04 09:45:00',10000,'comptant','especes','2026-12-04 08:45:00','2026-12-04 08:45:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (8,NULL,2,5,'2026-11-22 18:15:00',4000,'comptant','especes','2026-11-22 17:15:00','2026-11-22 17:15:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (9,NULL,2,NULL,'2026-12-15 08:15:00',3500,'comptant','especes','2026-12-15 07:15:00','2026-12-15 07:15:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (10,NULL,2,NULL,'2026-11-22 08:56:00',2100,'comptant','especes','2026-11-22 07:56:00','2026-11-22 07:56:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (11,NULL,1,NULL,'2026-11-27 19:22:00',14200,'comptant','especes','2026-11-27 18:22:00','2026-11-27 18:22:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (12,NULL,1,NULL,'2026-12-06 12:50:00',3500,'comptant','especes','2026-12-06 11:50:00','2026-12-06 11:50:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (13,NULL,1,5,'2026-12-16 15:26:00',3400,'credit',NULL,'2026-12-16 14:26:00','2026-12-16 14:26:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (14,NULL,1,NULL,'2026-12-12 10:29:00',6800,'comptant','especes','2026-12-12 09:29:00','2026-12-12 09:29:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (15,NULL,1,7,'2026-11-26 19:19:00',3300,'credit',NULL,'2026-11-26 18:19:00','2026-11-26 18:19:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (16,NULL,2,NULL,'2026-12-05 08:40:00',300,'comptant','especes','2026-12-05 07:40:00','2026-12-05 07:40:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (17,NULL,2,5,'2026-12-03 19:42:00',700,'comptant','especes','2026-12-03 18:42:00','2026-12-03 18:42:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (18,NULL,2,NULL,'2026-12-01 09:23:00',2400,'comptant','especes','2026-12-01 08:23:00','2026-12-01 08:23:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (19,NULL,2,NULL,'2026-11-22 18:52:00',9600,'comptant','especes','2026-11-22 17:52:00','2026-11-22 17:52:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (20,NULL,2,NULL,'2026-11-21 13:03:00',9100,'comptant','especes','2026-11-21 12:03:00','2026-11-21 12:03:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (21,NULL,2,NULL,'2026-11-25 08:40:00',1600,'comptant','especes','2026-11-25 07:40:00','2026-11-25 07:40:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (22,NULL,2,NULL,'2026-12-02 15:44:00',2000,'comptant','especes','2026-12-02 14:44:00','2026-12-02 14:44:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (23,NULL,2,NULL,'2026-12-15 18:27:00',2800,'comptant','especes','2026-12-15 17:27:00','2026-12-15 17:27:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (24,NULL,2,NULL,'2026-11-20 13:27:00',500,'comptant','especes','2026-11-20 12:27:00','2026-11-20 12:27:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (25,NULL,1,NULL,'2026-11-24 10:07:00',6700,'comptant','especes','2026-11-24 09:07:00','2026-11-24 09:07:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (26,NULL,2,1,'2026-11-22 18:38:00',2000,'credit',NULL,'2026-11-22 17:38:00','2026-11-22 17:38:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (27,NULL,2,4,'2026-12-11 11:37:00',2400,'comptant','especes','2026-12-11 10:37:00','2026-12-11 10:37:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (28,NULL,2,1,'2026-11-30 19:22:00',3000,'credit',NULL,'2026-11-30 18:22:00','2026-11-30 18:22:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (29,NULL,1,NULL,'2026-12-01 10:34:00',3675,'comptant','especes','2026-12-01 09:34:00','2026-12-01 09:34:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (30,NULL,2,NULL,'2026-12-03 19:47:00',10800,'comptant','especes','2026-12-03 18:47:00','2026-12-03 18:47:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (31,NULL,1,7,'2026-11-19 13:15:00',5900,'comptant','especes','2026-11-19 12:15:00','2026-11-19 12:15:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (32,NULL,1,1,'2026-11-28 17:38:00',2225,'credit',NULL,'2026-11-28 16:38:00','2026-11-28 16:38:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (33,NULL,2,2,'2026-12-10 11:36:00',2900,'comptant','especes','2026-12-10 10:36:00','2026-12-10 10:36:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (34,NULL,2,5,'2026-12-10 17:24:00',2300,'comptant','especes','2026-12-10 16:24:00','2026-12-10 16:24:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (35,NULL,2,6,'2026-12-06 13:45:00',2900,'credit',NULL,'2026-12-06 12:45:00','2026-12-06 12:45:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (36,NULL,2,5,'2026-12-07 18:57:00',8300,'credit',NULL,'2026-12-07 17:57:00','2026-12-07 17:57:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (37,NULL,1,3,'2026-12-07 10:57:00',2400,'credit',NULL,'2026-12-07 09:57:00','2026-12-07 09:57:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (38,NULL,2,NULL,'2026-12-03 11:49:00',3600,'comptant','especes','2026-12-03 10:49:00','2026-12-03 10:49:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (39,NULL,2,3,'2026-12-12 19:35:00',8600,'comptant','especes','2026-12-12 18:35:00','2026-12-12 18:35:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (40,NULL,2,1,'2026-12-07 16:45:00',6400,'credit',NULL,'2026-12-07 15:45:00','2026-12-07 15:45:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (41,NULL,2,NULL,'2026-12-08 17:22:00',225,'comptant','especes','2026-12-08 16:22:00','2026-12-08 16:22:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (42,NULL,1,NULL,'2026-12-11 12:09:00',4100,'comptant','especes','2026-12-11 11:09:00','2026-12-11 11:09:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (43,NULL,2,7,'2026-12-06 12:45:00',1950,'credit',NULL,'2026-12-06 11:45:00','2026-12-06 11:45:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (44,NULL,1,4,'2026-12-18 04:52:35',2350,'credit',NULL,'2026-12-18 03:52:35','2026-12-18 03:52:35',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (45,NULL,2,NULL,'2026-11-19 14:50:00',200,'comptant','especes','2026-11-19 13:50:00','2026-11-19 13:50:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (46,NULL,2,4,'2026-12-03 12:11:00',4100,'credit',NULL,'2026-12-03 11:11:00','2026-12-03 11:11:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (47,NULL,2,3,'2026-12-12 09:59:00',5100,'credit',NULL,'2026-12-12 08:59:00','2026-12-12 08:59:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (48,NULL,2,6,'2026-12-15 09:08:00',550,'credit',NULL,'2026-12-15 08:08:00','2026-12-15 08:08:00',NULL,NULL,NULL);
INSERT INTO `ventes` (`id`, `reference`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `mode_paiement`, `created_at`, `updated_at`, `annulee_le`, `annulee_par`, `motif_annulation`) VALUES (49,NULL,1,1,'2026-12-13 17:12:00',2000,'comptant','especes','2026-12-13 16:12:00','2026-12-13 16:12:00',NULL,NULL,NULL);
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

