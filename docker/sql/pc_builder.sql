SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `meno` VARCHAR(100) NOT NULL,
    `heslo_hash` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'user'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `cpus` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `manufacturer_id` INT NOT NULL,
    `socket_id` INT NOT NULL,
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `motherboards` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `manufacturer_id` INT NOT NULL,
    `socket_id` INT NOT NULL,
    `memory_type` VARCHAR(20) NOT NULL,
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `rams` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `manufacturer_id` INT NOT NULL,
    `memory_type` VARCHAR(20) NOT NULL,
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sockets` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `manufacturers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `memory_types` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`meno`, `heslo_hash`, `role`) VALUES
('admin', '$2y$12$3WqaHjSYJNGBSmljkPNmo.yT4vsxYJuRVhbA14kRr6pPuabW54csu', 'admin'),
('user', '$2y$12$vB2GcBbbiBTwRMPAWr5v.eDTrni3xQ5FchdumuOCjP3s7Rk//j3E2', 'user');

INSERT INTO `sockets` (`id`, `name`) VALUES
    (1, 'AM4'),
    (2, 'AM5'),
    (3, 'LGA1700');

INSERT INTO `manufacturers` (`id`, `name`) VALUES
    (1, 'AMD'),
    (2, 'Intel'),
    (3, 'ASUS'),
    (4, 'MSI'),
    (5, 'Kingston'),
    (6, 'Corsair'),
    (7, 'G.Skill');

INSERT INTO `memory_types` (`id`, `name`) VALUES
    (1, 'DDR4'),
    (2, 'DDR5');

INSERT INTO `cpus` (`name`, `price`, `manufacturer_id`, `socket_id`) VALUES
    ('AMD Ryzen 5 5600',     109.90, 1, 1),
    ('AMD Ryzen 7 5700X',    149.90, 1, 1),
    ('AMD Ryzen 5 7600',     199.90, 1, 2),
    ('AMD Ryzen 7 7700',     269.90, 1, 2),
    ('Intel Core i5-12400F', 119.90, 2, 3),
    ('Intel Core i5-13400F', 159.90, 2, 3);

INSERT INTO `motherboards`
    (`name`, `price`, `manufacturer_id`, `socket_id`, `memory_type`) VALUES
    ('ASUS TUF GAMING B550-PLUS',  129.90, 3, 1, 'DDR4'),
    ('MSI B550-A PRO',             109.90, 4, 1, 'DDR4'),
    ('ASUS TUF GAMING B650-PLUS',  185.00, 3, 2, 'DDR5'),
    ('MSI MAG B650 TOMAHAWK WIFI', 209.90, 4, 2, 'DDR5'),
    ('ASUS PRIME B760-PLUS D4',    139.90, 3, 3, 'DDR4'),
    ('MSI PRO Z790-P WIFI DDR4',   189.90, 4, 3, 'DDR4');

INSERT INTO `rams` (`name`, `price`, `manufacturer_id`, `memory_type`) VALUES
    ('Kingston FURY Beast 16 GB (2x8 GB) DDR4-3200',    39.90, 5, 'DDR4'),
    ('Corsair Vengeance LPX 32 GB (2x16 GB) DDR4-3200', 64.90, 6, 'DDR4'),
    ('G.Skill Ripjaws V 16 GB (2x8 GB) DDR4-3200',      42.90, 7, 'DDR4'),
    ('Kingston FURY Beast 16 GB (2x8 GB) DDR5-5200',    65.50, 5, 'DDR5'),
    ('Corsair Vengeance 32 GB (2x16 GB) DDR5-6000',     99.90, 6, 'DDR5'),
    ('G.Skill Flare X5 32 GB (2x16 GB) DDR5-6000',     104.90, 7, 'DDR5');