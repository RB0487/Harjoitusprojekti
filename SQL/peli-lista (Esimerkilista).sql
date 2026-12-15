-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 09.12.2026 klo 09:43
-- Palvelimen versio: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `peli-lista`
--

-- --------------------------------------------------------

--
-- Rakenne taululle `lista`
--

CREATE TABLE `lista` (
  `Käyttäjä` varchar(25) NOT NULL,
  `Peli-nimi` varchar(25) NOT NULL,
  `Peli-tunnit` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Vedos taulusta `lista`
--

INSERT INTO lista (`Käyttäjä`, `Peli-nimi`, `Peli-tunnit`) VALUES
('Matti', 'Minecraft', 2450),
('Anna', 'Counter-Strike 2', 5300),
('Mikko', 'GTA V', 1850),
('Laura', 'The Sims 4', 920),
('Janne', 'Minecraft', 8750),
('Matti', 'League of Legends', 4300),
('Emma', 'Roblox', 1250),
('Ville', 'Counter-Strike 2', 12800),
('Anna', 'Minecraft', 3400),
('Jesse', 'Fortnite', 2150),

('Mikko', 'Minecraft', 6700),
('Sofia', 'The Sims 4', 780),
('Janne', 'GTA V', 4560),
('Laura', 'Stardew Valley', 350),
('Ville', 'Minecraft', 15600),
('Emma', 'Fortnite', 3200),
('Matti', 'GTA V', 2900),
('Aleksi', 'Counter-Strike 2', 18900),
('Jesse', 'Minecraft', 5100),
('Sofia', 'Roblox', 650),

('Anna', 'League of Legends', 9800),
('Mikko', 'Fortnite', 1750),
('Ville', 'GTA V', 6200),
('Laura', 'Minecraft', 2850),
('Aleksi', 'Minecraft', 14300),
('Janne', 'Counter-Strike 2', 11200),
('Emma', 'The Sims 4', 540),
('Jesse', 'GTA V', 3450),
('Matti', 'Fortnite', 890),
('Sofia', 'Minecraft', 4200),

('Ville', 'League of Legends', 15800),
('Anna', 'Fortnite', 2300),
('Aleksi', 'GTA V', 7500),
('Laura', 'Counter-Strike 2', 1650),
('Mikko', 'League of Legends', 8700),
('Janne', 'Minecraft', 21000),
('Emma', 'Minecraft', 5800),
('Jesse', 'Counter-Strike 2', 3400),
('Sofia', 'GTA V', 2750),
('Matti', 'Roblox', 450),

('Aleksi', 'Fortnite', 6800),
('Ville', 'Counter-Strike 2', 24500),
('Anna', 'The Sims 4', 1250),
('Laura', 'GTA V', 3900),
('Janne', 'Fortnite', 9200),
('Emma', 'League of Legends', 18500),
('Mikko', 'Stardew Valley', 120),
('Jesse', 'Roblox', 850),
('Sofia', 'Counter-Strike 2', 13400),
('Aleksi', 'League of Legends', 22500),

('Matti', 'Cyberpunk 2077', 1250),
('Anna', 'Elden Ring', 780),
('Mikko', 'Red Dead Redemption 2', 2100),
('Laura', 'Hogwarts Legacy', 450),
('Janne', 'Rust', 8900),
('Ville', 'Dota 2', 17800),
('Emma', 'Overwatch 2', 3400),
('Jesse', 'Apex Legends', 5600),
('Sofia', 'Terraria', 1250),
('Aleksi', 'Rust', 19800),

('Matti', 'Terraria', 950),
('Anna', 'Valorant', 6200),
('Mikko', 'Rocket League', 4800),
('Laura', 'Animal Crossing', 1100),
('Janne', 'Dota 2', 24500),
('Ville', 'Rust', 28900),
('Emma', 'Among Us', 350),
('Jesse', 'Valorant', 7200),
('Sofia', 'Stardew Valley', 680),
('Aleksi', 'Apex Legends', 11500),

('Matti', 'Red Dead Redemption 2', 1750),
('Anna', 'Overwatch 2', 2900),
('Mikko', 'Cyberpunk 2077', 850),
('Laura', 'The Sims 4', 3200),
('Janne', 'Rust', 27000),
('Ville', 'Dota 2', 19800),
('Emma', 'Minecraft', 9400),
('Jesse', 'Rocket League', 6300),
('Sofia', 'Valorant', 4500),
('Aleksi', 'Counter-Strike 2', 27800),

('Matti', 'Elden Ring', 620),
('Anna', 'Terraria', 1850),
('Mikko', 'Apex Legends', 7800),
('Laura', 'Stardew Valley', 920),
('Janne', 'Dota 2', 29600),
('Ville', 'Minecraft', 23000),
('Emma', 'Roblox', 5600),
('Jesse', 'Fortnite', 8900),
('Sofia', 'GTA V', 5100),
('Aleksi', 'Rust', 30000),

('Matti', 'Valorant', 3400),
('Anna', 'Cyberpunk 2077', 1250),
('Mikko', 'Counter-Strike 2', 9600),
('Laura', 'Minecraft', 1800),
('Janne', 'League of Legends', 26500),
('Ville', 'Fortnite', 13400),
('Emma', 'The Sims 4', 2100),
('Jesse', 'Apex Legends', 9800),
('Sofia', 'Overwatch 2', 3700),
('Aleksi', 'Dota 2', 28500);
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
