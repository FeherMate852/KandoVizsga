-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2022. Ápr 13. 09:34
-- Kiszolgáló verziója: 10.4.22-MariaDB
-- PHP verzió: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `mustangkolcsonzes`
--
CREATE DATABASE IF NOT EXISTS `kerekimustangok` DEFAULT CHARACTER SET utf8 COLLATE utf8_hungarian_ci;
USE `kerekimustangok`;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `autok`
--

CREATE TABLE `autok` (
  `id` int(11) NOT NULL,
  `tipus` varchar(200) COLLATE utf8_hungarian_ci NOT NULL,
  `valto` varchar(20) COLLATE utf8_hungarian_ci NOT NULL,
  `uzemanyag` varchar(30) COLLATE utf8_hungarian_ci NOT NULL,
  `evjarat` int(11) NOT NULL,
  `ulesekszama` int(11) NOT NULL,
  `ar` int(11) NOT NULL,
  `kep1` varchar(100) COLLATE utf8_hungarian_ci DEFAULT NULL,
  `kep2` varchar(100) COLLATE utf8_hungarian_ci DEFAULT NULL,
  `kep3` varchar(100) COLLATE utf8_hungarian_ci DEFAULT NULL,
  `regisztracio` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `autok`
--

INSERT INTO `autok` (`id`, `tipus`, `valto`, `uzemanyag`, `evjarat`, `ulesekszama`, `ar`, `kep1`, `kep2`, `kep3`, `regisztracio`) VALUES
(1, 'Ford Mustang Mach 1', 'Manuális', 'Benzin', 2020, 4, 25000, '<img src=\"feltoltott/galeria1.png\" class=\"card-img-top\">', NULL, NULL, '2022-02-20'),
(2, 'Ford Mustang Shelby GT 500', 'Manuális', 'Benzin', 2021, 4, 30000, '<img src=\"feltoltott/galeria2.png\" class=\"card-img-top\">', NULL, NULL, '2022-02-20'),
(3, 'Ford Mustang Convertible', 'Automata', 'Benzin', 2019, 4, 25000, ' <img src=\"feltoltott/galeria4.png\" class=\"card-img-top\">', NULL, NULL, '2022-02-20'),
(4, 'Ford Mustang EcoBoost', 'Automata', 'Benzin', 2018, 4, 20000, '<img src=\"feltoltott/galeria5.png\" class=\"card-img-top\">', NULL, NULL, '2022-02-20'),
(5, 'Ford Mustang Mach-E', 'Automata', 'Elektromos', 2022, 4, 25000, '<img src=\"feltoltott/galeria6.png\" class=\"card-img-top\">', NULL, NULL, '2022-02-20');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `felhasznalok`
--

CREATE TABLE `felhasznalok` (
  `id` int(11) NOT NULL,
  `felhasznalonev` varchar(120) COLLATE utf8_hungarian_ci NOT NULL,
  `email` varchar(100) COLLATE utf8_hungarian_ci NOT NULL,
  `jelszo` varchar(100) COLLATE utf8_hungarian_ci NOT NULL,
  `rang` varchar(50) COLLATE utf8_hungarian_ci NOT NULL DEFAULT 'felhasznalo',
  `kod` varchar(50) COLLATE utf8_hungarian_ci NOT NULL DEFAULT '0',
  `hitelesitett` int(1) NOT NULL DEFAULT 0,
  `regisztracio` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `felhasznalok`
--

INSERT INTO `felhasznalok` (`id`, `felhasznalonev`, `email`, `jelszo`, `rang`, `kod`, `hitelesitett`, `regisztracio`) VALUES
(58, 'fehermate', 'matefeher852@gmail.com', '$2y$10$YrHND0E6S4AD3O3qJqPjd.WVvBkygWvq5ugbgWrJNXDW2WF9OdGFi', 'admin', '0', 1, '2022-03-30'),
(59, 'valaki', 'valaki@valaki.valaki', '$2y$10$os61UhcIGUYKDyL2pOtnrOh4DHzW63dibFtSuoWFgmGbB.sTqVjku', 'felhasznalo', '0', 0, '2022-03-30'),
(188, 'unmatthew', 'unmatthewvok@gmail.com', '$2y$10$1BJ.zwIeO2Ml3qO3sjmM6./iXxlYEBATD0PZedtqm4jd9GQhkUQN.', 'felhasznalo', 'cc3f046aa3ae8ba7fe1a91884fa52781', 1, '2022-04-03');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `foglalas`
--

CREATE TABLE `foglalas` (
  `id` int(11) NOT NULL,
  `felhasznalok_id` int(11) NOT NULL,
  `autok_id` int(11) NOT NULL,
  `mettol` date NOT NULL,
  `meddig` date NOT NULL,
  `megjegyzes` varchar(500) COLLATE utf8_hungarian_ci NOT NULL DEFAULT '-',
  `allapot` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

--
-- A tábla adatainak kiíratása `foglalas`
--

INSERT INTO `foglalas` (`id`, `felhasznalok_id`, `autok_id`, `mettol`, `meddig`, `megjegyzes`, `allapot`) VALUES
(15, 59, 1, '2022-03-30', '2022-03-31', '-', 1),
(16, 59, 4, '2022-03-30', '2022-04-01', 'Ezt is!', -1),
(17, 59, 2, '2022-03-31', '2022-03-31', 'Add már ide!', -1);

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `autok`
--
ALTER TABLE `autok`
  ADD PRIMARY KEY (`id`);

--
-- A tábla indexei `felhasznalok`
--
ALTER TABLE `felhasznalok`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nev` (`felhasznalonev`,`email`);

--
-- A tábla indexei `foglalas`
--
ALTER TABLE `foglalas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `felhasznalok_id` (`felhasznalok_id`),
  ADD KEY `autok_id` (`autok_id`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `autok`
--
ALTER TABLE `autok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT a táblához `felhasznalok`
--
ALTER TABLE `felhasznalok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=189;

--
-- AUTO_INCREMENT a táblához `foglalas`
--
ALTER TABLE `foglalas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Megkötések a kiírt táblákhoz
--

--
-- Megkötések a táblához `foglalas`
--
ALTER TABLE `foglalas`
  ADD CONSTRAINT `foglalas_ibfk_1` FOREIGN KEY (`felhasznalok_id`) REFERENCES `felhasznalok` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `foglalas_ibfk_2` FOREIGN KEY (`autok_id`) REFERENCES `autok` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
