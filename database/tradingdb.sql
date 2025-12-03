-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : mer. 03 déc. 2025 à 01:27
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `tradingdb`
--

-- --------------------------------------------------------

--
-- Structure de la table `session_trading`
--

CREATE TABLE `session_trading` (
  `id_session` int(11) NOT NULL,
  `nom_session` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `session_trading`
--

INSERT INTO `session_trading` (`id_session`, `nom_session`) VALUES
(1, 'Sedny'),
(2, 'Tokyo'),
(3, 'London'),
(4, 'New York');

-- --------------------------------------------------------

--
-- Structure de la table `trading`
--

CREATE TABLE `trading` (
  `id_trading` int(11) NOT NULL,
  `nom_trading` varchar(29) DEFAULT NULL,
  `prix_A` decimal(8,2) DEFAULT NULL,
  `prix_B` decimal(8,2) DEFAULT NULL,
  `lot` float DEFAULT NULL,
  `id_session` int(11) DEFAULT NULL,
  `date_trading` date DEFAULT NULL,
  `pip` float DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `session_trading`
--
ALTER TABLE `session_trading`
  ADD PRIMARY KEY (`id_session`);

--
-- Index pour la table `trading`
--
ALTER TABLE `trading`
  ADD PRIMARY KEY (`id_trading`),
  ADD KEY `fk` (`id_session`),
  ADD KEY `fk_tr_user` (`id_user`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `google_id` (`google_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `session_trading`
--
ALTER TABLE `session_trading`
  MODIFY `id_session` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `trading`
--
ALTER TABLE `trading`
  MODIFY `id_trading` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=346;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `trading`
--
ALTER TABLE `trading`
  ADD CONSTRAINT `fk` FOREIGN KEY (`id_session`) REFERENCES `session_trading` (`id_session`),
  ADD CONSTRAINT `fk_tr_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
