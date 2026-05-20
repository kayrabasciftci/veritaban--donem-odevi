-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 20 May 2026, 11:58:45
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `cv_otomasyonu`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cv_bilgileri`
--

CREATE TABLE `cv_bilgileri` (
  `id` int(11) NOT NULL,
  `ad_soyad` varchar(100) NOT NULL,
  `telefon` varchar(20) DEFAULT NULL,
  `eposta` varchar(100) DEFAULT NULL,
  `sehir` varchar(50) DEFAULT NULL,
  `egitim` text DEFAULT NULL,
  `is_deneyimi` text DEFAULT NULL,
  `hobiler` text DEFAULT NULL,
  `bilgisayar_bilgisi` text DEFAULT NULL,
  `sertifikalar` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `cv_bilgileri`
--

INSERT INTO `cv_bilgileri` (`id`, `ad_soyad`, `telefon`, `eposta`, `sehir`, `egitim`, `is_deneyimi`, `hobiler`, `bilgisayar_bilgisi`, `sertifikalar`) VALUES
(1, 'Ali Veli', '555', 'a@a.com', 'istanbul', 'İTÜ, SG, 2026', 'İTÜ Bilgi İşlem', 'Yüzme, Kitap Okuma', 'PHP, Python, .NET, HTML, MySQL', NULL),
(2, 'Ali Veli', '555', 'a@a.com', 'istanbul', 'İTÜ, SG, 2026', 'İTÜ Bilgi İşlem', 'Yüzme, Kitap Okuma', 'PHP, Python, .NET, HTML, MySQL', NULL);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `cv_bilgileri`
--
ALTER TABLE `cv_bilgileri`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `cv_bilgileri`
--
ALTER TABLE `cv_bilgileri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
