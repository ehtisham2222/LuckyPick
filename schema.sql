-- sql/schema.sql
CREATE DATABASE IF NOT EXISTS `lottery_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `lottery_db`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `lotteries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(10) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 1.00,
  `numbers_required` INT NOT NULL,
  `number_min` INT NOT NULL,
  `number_max` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `card_payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `lottery_id` INT NOT NULL,
  `cardholder_name` VARCHAR(120) NOT NULL,
  `billing_address` VARCHAR(255) NOT NULL,
  `card_brand` VARCHAR(20) NOT NULL,
  `card_last4` CHAR(4) NOT NULL,
  `card_fingerprint` CHAR(64) NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `status` ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `payment_token` CHAR(64) NOT NULL UNIQUE,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `consumed_at` DATETIME DEFAULT NULL,
  CONSTRAINT `fk_cp_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cp_lottery` FOREIGN KEY (`lottery_id`) REFERENCES `lotteries`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tickets` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `lottery_id` INT NOT NULL,
  `card_payment_id` INT NOT NULL,
  `numbers` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_t_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_t_lottery` FOREIGN KEY (`lottery_id`) REFERENCES `lotteries`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_t_payment` FOREIGN KEY (`card_payment_id`) REFERENCES `card_payments`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `lotteries` (`code`,`name`,`description`,`price`,`numbers_required`,`number_min`,`number_max`) VALUES
('X5','X-Series 5 Pick','Pick 5 numbers between 1 and 50.', 2.00, 5, 1, 50),
('Y6','Y-Series 6 Pick','Pick 6 numbers between 1 and 60.', 2.50, 6, 1, 60),
('Z3','Z-Series 3 Pick','Pick 3 numbers between 0 and 9.', 1.00, 3, 0, 9)
ON DUPLICATE KEY UPDATE name=VALUES(name);
