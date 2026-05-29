-- =========================================================================
-- SCRIPT DE CRÉATION DE LA BASE DE DONNÉES - WEBSHOP
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `webshop_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `webshop_db`;

-- Désactiver temporairement les clés étrangères pour éviter les conflits de création
SET FOREIGN_KEY_CHECKS = 0;

-- -------------------------------------------------------------------------
-- 1. TABLE : USERS (Gestion des utilisateurs, sécurité & 2FA)
-- -------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(191) NOT NULL UNIQUE, -- Utilisé comme Username (Au moins 5 caractères + @)
    `password_hash` CHAR(128) NOT NULL,    -- Stockage du hash SHA512 (toujours 128 caractères)
    `is_first_login` TINYINT(1) DEFAULT 1, -- 1 = Oui (doit changer son mdp), 0 = Non
    `two_fa_secret` VARCHAR(100) NOT NULL UNIQUE, -- Secret 2FA unique par utilisateur
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- 2. TABLE : LOGIN_HISTORY (Historique des données à la connexion)
-- -------------------------------------------------------------------------
DROP TABLE IF EXISTS `login_history`;
CREATE TABLE `login_history` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `login_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Date et heure de connexion
    `screen_resolution` VARCHAR(50) NOT NULL,          -- Exemple: "1920x1080" ou "3840x2500"
    `operating_system` VARCHAR(100) NOT NULL,          -- Exemple: "Windows", "Mac OS", "Android"
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- 3. TABLE : PRODUCTS (Catalogue des articles)
-- -------------------------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,       -- Supporte les caractères comme ü, ä, ö
    `price` DECIMAL(10, 2) NOT NULL,    -- Prix unitaire
    `quantity_stock` INT NOT NULL,      -- Quantité disponible en stock
    `image_url` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- 4. TABLE : ORDERS (Résumé des commandes passées)
-- -------------------------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY, -- Génère un numéro de commande unique
    `user_id` INT NOT NULL,
    `shipping_method` ENUM('DPD', 'DHL', 'DHL Express') NOT NULL,
    `shipping_cost` DECIMAL(10, 2) NOT NULL,
    `total_amount` DECIMAL(10, 2) NOT NULL, -- Total après remises éventuelles et frais de port
    `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------------------
-- 5. TABLE : ORDER_ITEMS (Détails des articles dans chaque commande)
-- -------------------------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    `price_at_purchase` DECIMAL(10, 2) NOT NULL, -- Prix payé à ce moment-là (remise incluse)
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Réactiver les clés étrangères
SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================================
-- INSERTION DE DONNÉES DE TEST (Obligatoire pour tester la boutique)
-- =========================================================================

-- Insertion de 9 articles de test (dont un avec des Umlauts allemands)
INSERT INTO `products` (`name`, `price`, `quantity_stock`, `image_url`) VALUES
('Gaming Laptop RTX 4060', 1199.99, 15, 'laptop.jpg'),
('Clavier Mécanique RGB', 89.90, 50, 'keyboard.jpg'),
('Souris Sans Fil Performance', 59.95, 40, 'mouse.jpg'),
('Écran 27" 4K Ultra-HD', 349.00, 10, 'monitor.jpg'),
('Casque Audio Bluetooth', 129.00, 25, 'headphones.jpg'),
('Premium Kaffeemaschine (Büro)', 499.00, 8, 'coffee.jpg'), -- Article contenant des caractères spéciaux (ü, o)
('Tapis de souris XXL', 19.99, 100, 'mousepad.jpg'),
('Disque Dur Externe 2To', 79.50, 30, 'hdd.jpg'),
('Chaise de Bureau Ergonomique', 249.00, 12, 'chair.jpg');