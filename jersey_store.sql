-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 08 juil. 2026 à 13:45
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `jersey_store`
--

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `password`, `phone`) VALUES
(2, 'iamial', 'kahoul', 'kahoul@gmail.com', '$2y$10$dRwmjPJi3cAKEu.HqoEUJO2G0AzDQoHCX5p5oqCYfpF5WS1nYgpK.', '0611223344'),
(3, 'mohamed', 'boughlem', 'mohamedboughlem08@gmail.com', '$2y$10$UmNeM5tcjmI5MlvVhU0bYun7KPeYuNozlMCDxiXWYX4tz8cctNW5O', '0611223344'),
(4, 'hhh', 'sss', 'ooo@gmail.com', '$2y$10$VpRcxtXI1sjhIWFPVn2dGehO2eaDfQ6scX5pIgYmJRVCk35ADxjce', '0677886655'),
(5, 'aasas', 'ssssasa', 'oossso@gmail.com', '$2y$10$3g5UAHnoFBNXLrvcRZsDFeZOeS5Ecooz4pQiNewnw5KojRkUG31dK', '0670086655'),
(6, 'ahmed', 'hachimi', 'ahmedhachimi08@gmail.com', '$2y$10$PlOq.tlCHSNT0oC.5WMixO5FtJ05UTat4WRVE//iRkuppmobPbx/q', '0672738495');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
