-- Tables du back-office (alternative a "php artisan migrate" pour phpMyAdmin)
-- A executer dans la base de l'hotel, puis creer le compte admin avec : php artisan db:seed

CREATE TABLE IF NOT EXISTS `administrateurs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `motpasse` varchar(255) NOT NULL,
  `role` enum('admin','gerant') NOT NULL DEFAULT 'gerant',
  `hotel_id` int DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `derniere_connexion` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `administrateurs_mail_unique` (`mail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `journal` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `administrateur_id` bigint UNSIGNED DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `details` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `journal_administrateur_id_foreign` (`administrateur_id`),
  CONSTRAINT `journal_administrateur_id_foreign` FOREIGN KEY (`administrateur_id`) REFERENCES `administrateurs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
