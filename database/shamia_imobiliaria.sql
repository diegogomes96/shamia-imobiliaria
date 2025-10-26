-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 26, 2025 at 10:21 PM
-- Server version: 8.3.0
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shamia_imobiliaria`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

DROP TABLE IF EXISTS `abouts`;
CREATE TABLE IF NOT EXISTS `abouts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Título principal - Ex: Shâmia Mendes Consultoria',
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Subtítulo - Ex: Consultoria Imobiliária Internacional',
  `content` text COLLATE utf8mb4_unicode_ci COMMENT 'Biografia completa / História da empresa',
  `profile_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Foto de perfil principal',
  `gallery` json DEFAULT NULL COMMENT 'Galeria de fotos (array de caminhos)',
  `years_experience` int NOT NULL DEFAULT '0' COMMENT 'Anos de experiência',
  `countries_count` int NOT NULL DEFAULT '0' COMMENT 'Número de países de atuação',
  `clients_count` int NOT NULL DEFAULT '0' COMMENT 'Número de clientes atendidos',
  `active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Se a seção está ativa no site',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `title`, `subtitle`, `content`, `profile_image`, `gallery`, `years_experience`, `countries_count`, `clients_count`, `active`, `created_at`, `updated_at`) VALUES
(1, 'Shâmia Mendes Consultoria Imobiliária', 'Consultoria Imobiliária Internacional', 'Profissional com ampla experiência no mercado imobiliário, licenciada em Direito e com sólida atuação como Consultora Imobiliária em Lisboa e Grande Lisboa até 2023, integrando a equipe da RE/MAX — uma das maiores redes imobiliárias do mundo.\r\n\r\nDe volta ao Brasil, aceitei o convite para fazer parte do time da URBS Realty, empresa do Grupo URBS, reconhecida por sua excelência na intermediação de imóveis de médio e alto padrão.\r\n\r\nMinha atuação combina conhecimento jurídico e visão empreendedora, garantindo segurança, agilidade e transparência em todas as etapas das transações imobiliárias.\r\n\r\nAtualmente, atuo com foco em imóveis prontos e oportunidades de investimento no Brasil, Portugal e Estados Unidos, conectando pessoas a imóveis de alto valor agregado, com atendimento personalizado, ético e acolhedor.\r\n\r\nSou movida pela paixão pela inovação, pela busca constante da excelência e pelo comprometimento com resultados de qualidade que superam expectativas.', 'about/1x9H8KEyV6LjHfvVAfiGMDckp2oV1jAaR7xtbSmB.jpg', '[\"about/gallery/gSUf33ryYWPYn6Lzpj8eEXmDEccO9KvNFgMSgs50.jpg\", \"about/gallery/CqmSi2AHyTQ3ydqYZvQvfeud8OciVin6il7vvLvm.jpg\"]', 10, 3, 500, 1, '2025-10-26 21:55:12', '2025-10-26 22:35:02');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
CREATE TABLE IF NOT EXISTS `cities` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `country_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cities_slug_unique` (`slug`),
  KEY `cities_country_id_foreign` (`country_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `country_id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 1, 'São Paulo', 'sao-paulo', '2025-10-18 03:21:31', '2025-10-18 03:21:31'),
(2, 1, 'Rio de Janeiro', 'rio-de-janeiro', '2025-10-18 03:21:31', '2025-10-18 03:21:31'),
(3, 2, 'Lisboa', 'lisboa', '2025-10-18 03:21:31', '2025-10-18 03:21:31'),
(4, 2, 'Porto', 'porto', '2025-10-18 03:21:31', '2025-10-18 03:21:31'),
(5, 3, 'Orlando', 'orlando', '2025-10-18 03:21:31', '2025-10-18 03:21:31'),
(6, 3, 'Miami', 'miami', '2025-10-18 03:21:31', '2025-10-18 03:21:31'),
(7, 3, 'Nova Iorque', 'nova-iorque', '2025-10-20 02:40:32', '2025-10-20 02:40:32'),
(8, 1, 'Belo Horizonte', 'belo-horizonte', '2025-10-23 03:16:44', '2025-10-23 03:16:44');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `message`, `notes`, `read`, `read_at`, `created_at`, `updated_at`) VALUES
(2, 'Diego Gomes', 'engenhariadiego96@gmail.com', NULL, 'AAAAAAAAAAAAAAAAAAAAAAAAAAA', NULL, 1, '2025-10-27 00:48:07', '2025-10-27 00:48:01', '2025-10-27 00:48:07');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
CREATE TABLE IF NOT EXISTS `countries` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `countries_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name`, `slug`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Brasil', 'brasil', 'countries/nye3xEQ4OgiyhyqQemfeHOhqjjFN9FYB8nhkLHwB.webp', '2025-10-18 03:21:31', '2025-10-22 02:42:21'),
(2, 'Portugal', 'portugal', 'countries/auUZG9TEPJicUe6VMjSgQHwkiOBH7sJzHaAqrCFs.jpg', '2025-10-18 03:21:31', '2025-10-20 03:05:22'),
(3, 'Estados Unidos', 'estados-unidos', 'countries/ykjdpkJ0QUoVJeafseZVNRUZhuHmz8rOyTugeKtf.jpg', '2025-10-18 03:21:31', '2025-10-20 02:47:46');

-- --------------------------------------------------------

--
-- Table structure for table `curiosities`
--

DROP TABLE IF EXISTS `curiosities`;
CREATE TABLE IF NOT EXISTS `curiosities` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_tag` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `curiosities`
--

INSERT INTO `curiosities` (`id`, `title`, `content`, `country_tag`, `image`, `active`, `created_at`, `updated_at`) VALUES
(1, 'A Casa Mais Cara dos EUA', 'Localizada em Bel Air, Los Angeles, a mansão “The One” é uma das propriedades mais luxuosas e caras dos EUA. Com mais de 9.000 m² de área construída, ela possui 21 quartos, 42 banheiros, um cinema com 50 lugares e uma vista panorâmica de 360° de Los Angeles. O preço estimado da propriedade ultrapassa US$ 250 milhões!', 'EUA', 'curiosities/RTeY89zpYbAnxUSvetnmnBo9zzlM3hmAIJCHHAzU.jpg', 1, '2025-10-26 17:28:24', '2025-10-26 17:29:44');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `financing_requests`
--

DROP TABLE IF EXISTS `financing_requests`;
CREATE TABLE IF NOT EXISTS `financing_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `income_usd` decimal(15,2) DEFAULT NULL,
  `down_payment_usd` decimal(15,2) DEFAULT NULL,
  `desired_price_usd` decimal(15,2) DEFAULT NULL,
  `city_state_us` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `citizenship` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','responded','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_response` text COLLATE utf8mb4_unicode_ci,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `responded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `financing_requests`
--

INSERT INTO `financing_requests` (`id`, `name`, `email`, `phone`, `income_usd`, `down_payment_usd`, `desired_price_usd`, `city_state_us`, `citizenship`, `message`, `status`, `admin_response`, `notes`, `responded_at`, `created_at`, `updated_at`) VALUES
(1, 'Diego Gomes', 'csengconstru@gmail.com', '62996251859', 2333.00, 5454545.00, 2500000.00, NULL, NULL, NULL, 'responded', 'teste', NULL, '2025-10-26 17:55:44', '2025-10-26 17:42:49', '2025-10-26 17:55:44'),
(2, 'Teste', 'teste@exemplo.com', '+5562996251859', 1000000.00, 10000.00, 500000.00, 'Goiânia', 'Brasileira', 'teste', 'responded', NULL, 'Testando a nova atualização;', '2025-10-26 20:53:49', '2025-10-26 17:45:43', '2025-10-26 20:53:49'),
(3, 'Teste Form 2', 'teste1@exemplo.com', '+5562996251859', 160000.00, 15000.00, 150000.00, 'Miami', 'Brasileira', 'Estou fazendo o teste do fomulário 1', 'pending', NULL, NULL, NULL, '2025-10-26 20:55:04', '2025-10-26 20:55:04'),
(4, 'Mascara 1', 'mascara@gmail.com', '+5562999962514', 280000.00, 25000.00, 150000.00, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, '2025-10-26 21:07:11', '2025-10-26 21:07:11'),
(5, 'Mascara 2', 'mascara2@gmail.com', '+5562996251859', 15000000.00, 400000.00, 800000.00, 'New York', 'Brasileira', 'Mascara teste 2', 'pending', NULL, NULL, NULL, '2025-10-26 21:08:02', '2025-10-26 21:08:02'),
(6, 'Teste 1 Telefone', 'telefone@gmail.com', '62996151515', 1500000.00, 125000.00, 750000.00, 'New York', 'Brasileira', 'Teste 1 de telefone', 'pending', NULL, NULL, NULL, '2025-10-26 21:15:31', '2025-10-26 21:15:31'),
(7, 'Diego Gomes', 'diegogomes@gmail.com', '62996251859', 15000000.00, 25000.00, 150000.00, 'Orlando', 'Brasileira', 'AAAAAAAAA', 'pending', NULL, NULL, NULL, '2025-10-26 21:16:19', '2025-10-26 21:16:19'),
(8, 'Telefone 2', 'telefone2@gmail.com', '34996152448', 1200000.00, 150000.00, 250000.00, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, '2025-10-26 21:17:29', '2025-10-26 21:17:29');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2024_01_01_000001_create_countries_table', 1),
(7, '2024_01_01_000002_create_cities_table', 1),
(8, '2024_01_01_000003_create_properties_table', 1),
(9, '2024_01_01_000004_create_property_images_table', 1),
(10, '2024_01_01_000005_create_partners_table', 1),
(11, '2024_01_01_000006_create_social_videos_table', 1),
(12, '2024_01_01_000007_create_curiosities_table', 1),
(13, '2024_01_01_000008_create_financing_requests_table', 1),
(14, '2024_01_01_000009_create_settings_table', 1),
(15, '2024_01_01_000010_create_services_table', 2),
(16, '2024_01_01_000011_add_image_to_countries_table', 999),
(17, '2025_10_26_133000_add_notes_to_financing_requests_table', 1000),
(18, '2025_10_26_141500_add_about_images_to_settings_table', 1001),
(19, '2025_10_26_143000_remove_about_fields_from_settings_table', 1002),
(20, '2025_10_26_143100_create_abouts_table', 1002),
(21, '2025_01_26_000001_create_contacts_table', 1003),
(22, '2025_01_26_000002_add_notes_to_contacts_table', 1004);

-- --------------------------------------------------------

--
-- Table structure for table `partners`
--

DROP TABLE IF EXISTS `partners`;
CREATE TABLE IF NOT EXISTS `partners` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `partners`
--

INSERT INTO `partners` (`id`, `name`, `logo`, `url`, `active`, `created_at`, `updated_at`) VALUES
(1, 'URBS Realty', 'partners/rPHWLEb14k8DxJWKTNXsd9wJ6XgmCpAE5jjpiqBt.png', 'https://www.urbsrealty.com.br', 1, '2025-10-27 01:05:48', '2025-10-27 01:05:48'),
(2, 'RE/MAX Portugal', 'partners/tj3X2HG5WMNOemHUjt90miskQCMlxVntW4l5rUVD.png', 'https://www.remax.pt', 1, '2025-10-27 01:06:36', '2025-10-27 01:06:36'),
(3, 'Keller Williams Miami', 'partners/Kit5IoQInBim0H6bN6R4fn1IejNbpo3SZQIWA7W9.png', 'https://www.kw.com', 1, '2025-10-27 01:07:10', '2025-10-27 01:07:10');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `pat_tokenable_type_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

DROP TABLE IF EXISTS `properties`;
CREATE TABLE IF NOT EXISTS `properties` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_id` bigint UNSIGNED NOT NULL,
  `city_id` bigint UNSIGNED NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
  `bedrooms` int DEFAULT NULL,
  `bathrooms` int DEFAULT NULL,
  `area_m2` decimal(10,2) DEFAULT NULL,
  `status` enum('available','sold','reserved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `highlight` tinyint(1) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `financing_link_us` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `properties_slug_unique` (`slug`),
  KEY `properties_country_id_foreign` (`country_id`),
  KEY `properties_city_id_foreign` (`city_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `title`, `slug`, `country_id`, `city_id`, `address`, `latitude`, `longitude`, `price`, `currency`, `bedrooms`, `bathrooms`, `area_m2`, `status`, `highlight`, `description`, `video_url`, `financing_link_us`, `published_at`, `created_at`, `updated_at`) VALUES
(2, 'Casa Moderna com Vista para o Mar', 'casa-moderna-com-vista-para-o-mar', 1, 2, 'Rua PH10, Copacabana', -22.9711770, -43.1825430, 1250000.00, 'BRL', 3, 2, 145.00, 'available', 1, 'Linda casa moderna localizada em Copacabana, com vista panorâmica para o mar. Possui ampla sala integrada à cozinha gourmet, varanda espaçosa e acabamentos de alto padrão. Próxima a comércios, escolas e praias. Ideal para quem busca conforto e sofisticação.', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'https://www.bankofamerica.com/mortgage', '2025-10-21 23:44:00', '2025-10-22 02:45:44', '2025-10-23 02:58:44'),
(3, 'Apartamento de Alto Padrão no Jardins', 'apartamento-de-alto-padrao-no-jardins', 1, 1, 'Avenida Paulista, 1578, Bela Vista', -23.5616840, -46.6561390, 3200000.00, 'USD', 4, 3, 230.00, 'available', 1, 'Luxuoso apartamento localizado na icônica Avenida Paulista. Conta com quatro suítes, sala ampla com varanda gourmet e vista panorâmica da cidade. O edifício oferece lazer completo com piscina aquecida, academia moderna, salão de festas e segurança 24h.', 'https://www.youtube.com/watch?v=6Dh-RL__uN4', 'https://www.wellsfargo.com/mortgage', '2025-10-22 23:29:00', '2025-10-23 02:31:36', '2025-10-23 03:15:06');

-- --------------------------------------------------------

--
-- Table structure for table `property_images`
--

DROP TABLE IF EXISTS `property_images`;
CREATE TABLE IF NOT EXISTS `property_images` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `property_id` bigint UNSIGNED NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `property_images_property_id_foreign` (`property_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_images`
--

INSERT INTO `property_images` (`id`, `property_id`, `path`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'properties/Q7jeOMuNhCufOYsNvgqclQA2nNKsr1GO43c6cRUm.jpg', 0, '2025-10-19 02:20:55', '2025-10-19 02:20:55'),
(2, 2, 'properties/XTWKnGQ6MOJevvsijGqfHup8gOqk817V1RtTn44a.jpg', 0, '2025-10-22 02:45:44', '2025-10-22 02:45:44'),
(3, 3, 'properties/VFrtbVVvUZyxmTPV6ullnvPJBKfrJ5ycIJIXkNLF.jpg', 0, '2025-10-23 02:31:36', '2025-10-23 02:31:36'),
(4, 3, 'properties/Yvw3YxgDyWthnV2HgMP32QP2JEPUuLEx7iBbLC7S.jpg', 1, '2025-10-23 02:31:36', '2025-10-23 02:31:36');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `color_primary` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#12395D',
  `color_secondary` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#C0C0C0',
  `whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `texts` json DEFAULT NULL,
  `social_links` json DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `color_primary`, `color_secondary`, `whatsapp`, `logo`, `texts`, `social_links`, `email`, `address`, `created_at`, `updated_at`) VALUES
(1, '#12395d', '#c0c0c0', '5562996251859', 'settings/487c9U8JRuYhIwHvsLoF1WyYpB98vV96H2dgESp6.png', '{\"hero_title\": \"Imóveis especiais\", \"about_title\": \"Shâmia Mendes Consultoria Imobiliária\", \"about_content\": \"Atuação no Brasil, Portugal e Flórida (EUA). Seu sonho, nossa busca. Encontramos o imóvel perfeito para o seu momento de vida, seja para morar, investir ou veranear.\", \"hero_subtitle\": \"Brasil • Portugal • Flórida — consultoria completa e financiamento internacional.\"}', '{\"youtube\": null, \"facebook\": \"https://facebook.com/shamiamendes\", \"linkedin\": \"https://linkedin.com/in/shamiamendes\", \"instagram\": \"https://instagram.com/shamiamendes\"}', 'consultora@shamiamendes.com', 'Brasil • Portugal • Flórida', '2025-10-18 03:21:31', '2025-10-26 21:21:13');

-- --------------------------------------------------------

--
-- Table structure for table `social_videos`
--

DROP TABLE IF EXISTS `social_videos`;
CREATE TABLE IF NOT EXISTS `social_videos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `platform` enum('instagram','tiktok','youtube') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'instagram',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `social_videos`
--

INSERT INTO `social_videos` (`id`, `platform`, `title`, `url`, `active`, `created_at`, `updated_at`) VALUES
(1, 'instagram', 'Tour Virtual 2 – Apartamento de Luxo em Lisboa', 'https://www.instagram.com/reel/Cx123LisboaTourLuxury', 1, '2025-10-26 23:15:29', '2025-10-26 23:21:10'),
(2, 'tiktok', 'Casa de Praia em Miami – Vista Panorâmica', 'https://www.tiktok.com/@shamiamendes/video/7285543212345678901', 1, '2025-10-26 23:21:34', '2025-10-26 23:21:34'),
(3, 'youtube', 'Como Investir em Imóveis no Brasil, Portugal e EUA', 'https://www.youtube.com/watch?v=InveStiMenTo2025', 1, '2025-10-26 23:21:50', '2025-10-26 23:21:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'admin@shamiamendes.com', NULL, '$2y$12$6J6Yp4Fd9Kuh101NIgmDwuaYRjJZ7tQ3hCY8fugb5Go676KjCWcNS', NULL, '2025-10-18 03:21:31', '2025-10-18 03:21:31');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
