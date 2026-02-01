-- MySQL dump 10.13  Distrib 8.4.7, for Linux (aarch64)
--
-- Host: localhost    Database: fluxcms
-- ------------------------------------------------------
-- Server version	8.4.7

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('fluxcms-cache-global_menus','a:1:{s:4:\"main\";a:3:{i:0;a:4:{s:3:\"url\";s:1:\"/\";s:4:\"type\";s:4:\"page\";s:5:\"label\";s:5:\"Start\";s:7:\"page_id\";i:1;}i:1;a:3:{s:3:\"url\";s:6:\"/sklep\";s:4:\"type\";s:9:\"shop_page\";s:5:\"label\";s:5:\"Sklep\";}i:2;a:4:{s:5:\"label\";s:6:\"Koszyk\";s:4:\"type\";s:6:\"custom\";s:3:\"url\";s:7:\"/koszyk\";s:4:\"icon\";s:4:\"cart\";}}}',1769973615);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `components`
--

DROP TABLE IF EXISTS `components`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `components` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `component_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fields_definition` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `components`
--

LOCK TABLES `components` WRITE;
/*!40000 ALTER TABLE `components` DISABLE KEYS */;
INSERT INTO `components` VALUES (1,'Hero','Hero','Sekcje powitalne',NULL,'[{\"name\": \"label\", \"type\": \"text\", \"label\": \"Label\"}, {\"name\": \"title\", \"type\": \"text\", \"label\": \"Title\"}, {\"name\": \"subtitle\", \"type\": \"textarea\", \"label\": \"Subtitle\"}, {\"name\": \"ctaText\", \"type\": \"text\", \"label\": \"Cta Text\"}, {\"name\": \"ctaLink\", \"type\": \"text\", \"label\": \"Cta Link\"}, {\"name\": \"ctaSecondaryText\", \"type\": \"text\", \"label\": \"Cta Secondary Text\"}, {\"name\": \"ctaSecondaryLink\", \"type\": \"text\", \"label\": \"Cta Secondary Link\"}, {\"name\": \"backgroundImage\", \"type\": \"image\", \"label\": \"Background Image\"}, {\"name\": \"overlayOpacity\", \"type\": \"select\", \"label\": \"Overlay Opacity\"}, {\"name\": \"alignment\", \"type\": \"select\", \"label\": \"Alignment\"}]','2026-01-22 20:15:08','2026-02-01 15:57:04'),(2,'Sekcja','Section','Treść',NULL,'[{\"name\": \"title\", \"type\": \"text\", \"label\": \"Title\"}, {\"name\": \"subtitle\", \"type\": \"textarea\", \"label\": \"Subtitle\"}, {\"name\": \"content\", \"type\": \"rich_text\", \"label\": \"Content\"}]','2026-01-24 20:24:22','2026-02-01 15:57:05'),(3,'Sekcja ze zdjęciem','SectionWithImage','Treść',NULL,'[{\"name\": \"title\", \"type\": \"text\", \"label\": \"Tytuł\"}, {\"name\": \"subtitle\", \"type\": \"textarea\", \"label\": \"Podtytuł\"}, {\"name\": \"content\", \"type\": \"rich_text\", \"label\": \"Treść\"}, {\"name\": \"img\", \"type\": \"image\", \"label\": \"Zdjęcie\"}, {\"name\": \"ctaLink\", \"type\": \"text\", \"label\": \"Link przycisku\"}, {\"name\": \"ctaText\", \"type\": \"text\", \"label\": \"Tekst przycisku\"}]','2026-01-24 21:10:14','2026-02-01 15:57:05'),(4,'Nawigacja','Navigation','Nawigacja',NULL,'[{\"name\": \"handle\", \"type\": \"text\", \"label\": \"Uchwyt menu\"}, {\"name\": \"logo\", \"type\": \"image\", \"label\": \"Logo\"}]','2026-01-27 17:12:24','2026-02-01 15:57:05'),(5,'Formularz kontaktowy','ContactForm','Formularze',NULL,'[{\"name\": \"handle\", \"type\": \"text\", \"label\": \"Uchwyt formularza\"}]','2026-01-27 19:12:39','2026-02-01 15:57:04'),(6,'Siatka postów','BlogPosts','Treść',NULL,'[{\"name\": \"title\", \"type\": \"text\", \"label\": \"Tytuł sekcji\"}, {\"name\": \"limit\", \"type\": \"text\", \"label\": \"Limit postów\"}, {\"name\": \"type\", \"type\": \"text\", \"label\": \"Type\"}, {\"name\": \"columns\", \"type\": \"text\", \"label\": \"Liczba kolumn\"}, {\"name\": \"type\", \"type\": \"text\", \"label\": \"Type\"}, {\"name\": \"show_date\", \"type\": \"text\", \"label\": \"Pokaż datę\"}, {\"name\": \"type\", \"type\": \"text\", \"label\": \"Type\"}, {\"name\": \"componentId\", \"type\": \"text\", \"label\": \"Component Id\"}]','2026-01-27 20:05:18','2026-02-01 15:57:04'),(7,'Text Block','TextBlock','content',NULL,'[{\"name\": \"data\", \"type\": \"text\", \"label\": \"Data\"}]','2026-01-29 20:24:48','2026-02-01 15:57:05'),(8,'Prosty Hero','HeroSimple','Sekcje powitalne',NULL,'[{\"name\": \"label\", \"type\": \"text\", \"label\": \"Etykieta\"}, {\"name\": \"title\", \"type\": \"text\", \"label\": \"Tytuł\"}, {\"name\": \"subtitle\", \"type\": \"textarea\", \"label\": \"Podtytuł\"}, {\"name\": \"type\", \"type\": \"text\", \"label\": \"Type\"}, {\"name\": \"ctaText\", \"type\": \"text\", \"label\": \"Tekst przycisku\"}, {\"name\": \"ctaLink\", \"type\": \"text\", \"label\": \"Link przycisku\"}, {\"name\": \"ctaSecondaryText\", \"type\": \"text\", \"label\": \"Tekst drugiego przycisku\"}, {\"name\": \"ctaSecondaryLink\", \"type\": \"text\", \"label\": \"Link drugiego przycisku\"}, {\"name\": \"textColor\", \"type\": \"color\", \"label\": \"Kolor tekstu\"}, {\"name\": \"backgroundImage\", \"type\": \"image\", \"label\": \"Zdjęcie tła\"}, {\"name\": \"overlayOpacity\", \"type\": \"select\", \"label\": \"Przezroczystość nakładki\"}, {\"name\": \"alignment\", \"type\": \"select\", \"label\": \"Wyrównanie\"}]','2026-01-29 20:25:39','2026-02-01 15:57:04'),(9,'Prosta Sekcja','SectionSimple','Treść',NULL,'[{\"name\": \"title\", \"type\": \"text\", \"label\": \"Tytuł\"}, {\"name\": \"content\", \"type\": \"rich_text\", \"label\": \"Treść\"}]','2026-01-29 20:36:45','2026-02-01 15:57:05'),(10,'CTA','CTA','Wezwanie do działania',NULL,'[{\"name\": \"title\", \"type\": \"text\", \"label\": \"Title\"}, {\"name\": \"description\", \"type\": \"textarea\", \"label\": \"Description\"}, {\"name\": \"buttonText\", \"type\": \"text\", \"label\": \"Button Text\"}, {\"name\": \"buttonLink\", \"type\": \"text\", \"label\": \"Button Link\"}, {\"name\": \"buttonSecondaryText\", \"type\": \"text\", \"label\": \"Button Secondary Text\"}, {\"name\": \"buttonSecondaryLink\", \"type\": \"text\", \"label\": \"Button Secondary Link\"}]','2026-01-31 17:04:06','2026-02-01 15:57:04'),(11,'Features','Features','Treść',NULL,'[{\"name\": \"title\", \"type\": \"text\", \"label\": \"Title\"}, {\"name\": \"subtitle\", \"type\": \"textarea\", \"label\": \"Subtitle\"}, {\"name\": \"features\", \"type\": \"text\", \"label\": \"Features\"}]','2026-01-31 17:04:06','2026-02-01 15:57:04'),(12,'Footer','Footer','Nawigacja',NULL,'[{\"name\": \"logo\", \"type\": \"image\", \"label\": \"Logo\"}, {\"name\": \"company_name\", \"type\": \"text\", \"label\": \"Nazwa firmy\"}, {\"name\": \"copyright\", \"type\": \"text\", \"label\": \"Copyright\"}, {\"name\": \"about\", \"type\": \"textarea\", \"label\": \"Informacje o firmie\"}, {\"name\": \"menu_handle_1\", \"type\": \"text\", \"label\": \"Menu 1 - uchwyt\"}, {\"name\": \"menu_handle_2\", \"type\": \"text\", \"label\": \"Menu 2 - uchwyt\"}, {\"name\": \"menu_handle_3\", \"type\": \"text\", \"label\": \"Menu 3 - uchwyt\"}]','2026-01-31 17:04:06','2026-02-01 15:57:04'),(13,'ImageTextGrid','ImageTextGrid','Treść',NULL,'[{\"name\": \"title\", \"type\": \"text\", \"label\": \"Title\"}, {\"name\": \"subtitle\", \"type\": \"textarea\", \"label\": \"Subtitle\"}, {\"name\": \"content\", \"type\": \"rich_text\", \"label\": \"Content\"}, {\"name\": \"image\", \"type\": \"image\", \"label\": \"Image\"}, {\"name\": \"imagePosition\", \"type\": \"image\", \"label\": \"Image Position\"}]','2026-01-31 17:04:06','2026-02-01 15:57:04'),(14,'Stats','Stats','Treść',NULL,'[{\"name\": \"title\", \"type\": \"text\", \"label\": \"Title\"}, {\"name\": \"stats\", \"type\": \"text\", \"label\": \"Stats\"}]','2026-01-31 17:04:06','2026-02-01 15:57:05'),(15,'Testimonials','Testimonials','Treść',NULL,'[{\"name\": \"title\", \"type\": \"text\", \"label\": \"Title\"}, {\"name\": \"subtitle\", \"type\": \"textarea\", \"label\": \"Subtitle\"}, {\"name\": \"testimonials\", \"type\": \"text\", \"label\": \"Testimonials\"}]','2026-01-31 17:04:06','2026-02-01 15:57:05'),(16,'Treść strony','PageContent','Szablon',NULL,'[]','2026-01-31 20:17:08','2026-01-31 20:17:08'),(17,'Product Grid','ProductGrid','content',NULL,'[{\"name\": \"data\", \"type\": \"text\", \"label\": \"Data\"}]','2026-01-31 21:24:18','2026-02-01 15:57:05'),(18,'Product Info','ProductInfo','content',NULL,'[{\"name\": \"data\", \"type\": \"text\", \"label\": \"Data\"}]','2026-01-31 21:24:18','2026-02-01 15:57:05'),(19,'Cart','Cart','content',NULL,'[{\"name\": \"data\", \"type\": \"text\", \"label\": \"Data\"}]','2026-01-31 21:24:18','2026-02-01 15:57:04'),(20,'Checkout','Checkout','content',NULL,'[{\"name\": \"data\", \"type\": \"text\", \"label\": \"Data\"}]','2026-01-31 21:24:18','2026-02-01 15:57:04');
/*!40000 ALTER TABLE `components` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `form_submissions`
--

DROP TABLE IF EXISTS `form_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `form_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `form_id` bigint unsigned NOT NULL,
  `data` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `form_submissions_form_id_foreign` (`form_id`),
  CONSTRAINT `form_submissions_form_id_foreign` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `form_submissions`
--

LOCK TABLES `form_submissions` WRITE;
/*!40000 ALTER TABLE `form_submissions` DISABLE KEYS */;
INSERT INTO `form_submissions` VALUES (1,1,'{\"name\": \"Jan Kowalski\", \"email\": \"jan@example.com\", \"topic\": \"Testowa wiadomość\", \"content\": \"To jest testowa wiadomość z Tinkera!\"}','2026-01-27 18:59:37','2026-01-27 18:59:37'),(2,1,'{\"name\": \"Anna Nowak\", \"email\": \"anna@test.pl\", \"topic\": \"Pytanie o ofertę\", \"content\": \"Chciałabym dowiedzieć się więcej o Waszej ofercie.\"}','2026-01-27 18:59:37','2026-01-27 18:59:37'),(3,1,'{\"name\": \"Jan Kowalski\", \"email\": \"jan@example.com\", \"topic\": \"Testowa wiadomość\", \"content\": \"To jest testowa wiadomość z Tinkera!\"}','2026-01-27 18:59:37','2026-01-27 18:59:37'),(4,1,'{\"name\": \"Anna Nowak\", \"email\": \"anna@test.pl\", \"topic\": \"Pytanie o ofertę\", \"content\": \"Chciałabym dowiedzieć się więcej o Waszej ofercie.\"}','2026-01-27 18:59:37','2026-01-27 18:59:37'),(5,1,'{\"name\": \"Jan Kowalski\", \"email\": \"jan@example.com\", \"topic\": \"Testowa wiadomość\", \"content\": \"To jest testowa wiadomość z Tinkera!\"}','2026-01-27 18:59:37','2026-01-27 18:59:37'),(6,1,'{\"name\": \"Anna Nowak\", \"email\": \"anna@test.pl\", \"topic\": \"Pytanie o ofertę\", \"content\": \"Chciałabym dowiedzieć się więcej o Waszej ofercie.\"}','2026-01-27 18:59:37','2026-01-27 18:59:37'),(7,1,'{\"name\": \"Jan Kowalski\", \"email\": \"jan@example.com\", \"topic\": \"Testowa wiadomość\", \"content\": \"To jest testowa wiadomość z Tinkera!\"}','2026-01-27 18:59:37','2026-01-27 18:59:37'),(8,1,'{\"name\": \"Anna Nowak\", \"email\": \"anna@test.pl\", \"topic\": \"Pytanie o ofertę\", \"content\": \"Chciałabym dowiedzieć się więcej o Waszej ofercie.\"}','2026-01-27 18:59:37','2026-01-27 18:59:37');
/*!40000 ALTER TABLE `form_submissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forms`
--

DROP TABLE IF EXISTS `forms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `forms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `handle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `schema` json NOT NULL,
  `emails_to` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nowe zgłoszenie z formularza',
  `success_message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dziękujemy za wiadomość!',
  `submit_label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Wyślij',
  `smtp_settings` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `forms_handle_unique` (`handle`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forms`
--

LOCK TABLES `forms` WRITE;
/*!40000 ALTER TABLE `forms` DISABLE KEYS */;
INSERT INTO `forms` VALUES (1,'Formularz kontaktowy','contact-form','[{\"name\": \"name\", \"type\": \"text\", \"label\": \"Imię i nazwisko\", \"required\": true}, {\"name\": \"email\", \"type\": \"email\", \"label\": \"E-mail\", \"required\": true}, {\"name\": \"topic\", \"type\": \"text\", \"label\": \"Temat\", \"required\": false}, {\"name\": \"content\", \"type\": \"textarea\", \"label\": \"Treść wiadomości\", \"required\": true}]',NULL,'Nowe zgłoszenie z formularza','Wiadomość została wysłana.','Wyślij wiadomość','{\"host\": null, \"port\": null, \"password\": null, \"username\": null, \"encryption\": null, \"from_address\": null}','2026-01-27 18:28:25','2026-01-27 18:28:43'),(2,'Newsletter','newsletter','[{\"name\": \"email\", \"type\": \"email\", \"label\": \"E-mail\", \"required\": true}, {\"name\": \"consent\", \"type\": \"checkbox\", \"label\": \"Akceptuje regulamin i politykę prywatności\", \"required\": true}]',NULL,'Nowe zgłoszenie z formularza','Wiadomość została wysłana.','Wyślij','{\"host\": null, \"port\": null, \"password\": null, \"username\": null, \"encryption\": null, \"from_address\": null}','2026-01-27 19:19:43','2026-01-27 19:19:43');
/*!40000 ALTER TABLE `forms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `collection_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `conversions_disk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint unsigned NOT NULL,
  `manipulations` json NOT NULL,
  `custom_properties` json NOT NULL,
  `generated_conversions` json NOT NULL,
  `responsive_images` json NOT NULL,
  `order_column` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `media_order_column_index` (`order_column`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES (1,'App\\Models\\MediaLibraryItem',1,'1d1cbc81-0c52-4a84-b2fa-6d0c34dfd89c','default','airpods','01KGD4AV97SEBAQY41Q4P83YGF.webp','image/webp','public','public',18022,'[]','{\"alt\": \"Airpodsy pro\", \"title\": \"\"}','{\"preview\": true, \"optimized\": true, \"thumbnail\": true}','[]',1,'2026-02-01 17:34:43','2026-02-01 17:58:44'),(2,'App\\Models\\MediaLibraryItem',2,'df23c116-0675-451e-81b1-71f5d4a55606','default','macbook','01KGD5QG0RRQ80VA99WYBPVBWQ.webp','image/webp','public','public',6228,'[]','{\"alt\": \"\", \"title\": \"\"}','{\"preview\": true, \"optimized\": true, \"thumbnail\": true}','[]',1,'2026-02-01 17:59:06','2026-02-01 17:59:14'),(3,'App\\Models\\MediaLibraryItem',3,'b7b6fb0b-1752-46da-8dd7-c46a34846490','default','applewatch','01KGD5R4M738J7TJBBWA6RW2D5.webp','image/webp','public','public',25058,'[]','{\"alt\": \"\", \"title\": \"\"}','{\"preview\": true, \"optimized\": true, \"thumbnail\": true}','[]',1,'2026-02-01 17:59:27','2026-02-01 17:59:34'),(4,'App\\Models\\MediaLibraryItem',4,'01b07f6c-26b4-4f83-97ef-ffe429317b42','default','iphone','01KGD5TGEVC7T3WV1GAESXJ6AA.webp','image/webp','public','public',17668,'[]','{\"alt\": \"\", \"title\": \"\"}','{\"preview\": true, \"optimized\": true, \"thumbnail\": true}','[]',1,'2026-02-01 18:00:45','2026-02-01 18:04:23');
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_legacy`
--

DROP TABLE IF EXISTS `media_legacy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media_legacy` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint unsigned NOT NULL,
  `width` int unsigned DEFAULT NULL,
  `height` int unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `media_user_id_foreign` (`user_id`),
  KEY `media_mime_type_index` (`mime_type`),
  KEY `media_created_at_index` (`created_at`),
  CONSTRAINT `media_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_legacy`
--

LOCK TABLES `media_legacy` WRITE;
/*!40000 ALTER TABLE `media_legacy` DISABLE KEYS */;
INSERT INTO `media_legacy` VALUES (1,NULL,NULL,NULL,'airpods.webp','media/01KGCZX2W5A50CG15QT5YZ9N3R.webp','image/webp',18022,536,402,1,'2026-02-01 16:15:22','2026-02-01 16:17:18');
/*!40000 ALTER TABLE `media_legacy` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_library_items`
--

DROP TABLE IF EXISTS `media_library_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media_library_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_library_items`
--

LOCK TABLES `media_library_items` WRITE;
/*!40000 ALTER TABLE `media_library_items` DISABLE KEYS */;
INSERT INTO `media_library_items` VALUES (1,'01KGD4AV97SEBAQY41Q4P83YGF','2026-02-01 17:34:43','2026-02-01 17:34:43'),(2,'01KGD5QG0RRQ80VA99WYBPVBWQ','2026-02-01 17:59:06','2026-02-01 17:59:06'),(3,'01KGD5R4M738J7TJBBWA6RW2D5','2026-02-01 17:59:27','2026-02-01 17:59:27'),(4,'01KGD5TGEVC7T3WV1GAESXJ6AA','2026-02-01 18:00:45','2026-02-01 18:00:45');
/*!40000 ALTER TABLE `media_library_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_19_191859_create_pages_table',2),(5,'2026_01_22_172709_add_seo_fields_to_pages_table',3),(6,'2026_01_22_173256_change_slug_in_pages',4),(7,'2026_01_22_173714_create_navigations_table',5),(10,'2026_01_22_183131_create_components_table',6),(13,'2026_01_27_175225_create_forms_table',7),(14,'2026_01_27_175209_create_form_submissions_table',8),(16,'2026_01_27_193347_create_posts_table',9),(17,'2026_01_31_194448_create_settings_table',10),(18,'2026_01_31_201047_add_template_to_pages_and_posts_table',11),(19,'2026_01_31_201714_create_templates_table',12),(20,'2026_01_31_211617_create_shop_pages_table',13),(21,'2026_01_31_211620_create_products_table',13),(22,'2026_01_31_221238_create_orders_table',14),(23,'2026_01_31_221304_create_order_items_table',14),(24,'2026_02_01_160018_add_seo_fields_to_shop_pages_table',15),(25,'2026_02_01_160529_create_media_table',16),(28,'2026_02_01_180000_create_media_library_items_table',17),(29,'2026_02_01_190000_migrate_media_to_spatie',18);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `navigations`
--

DROP TABLE IF EXISTS `navigations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `navigations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `handle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `items` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `navigations_handle_unique` (`handle`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `navigations`
--

LOCK TABLES `navigations` WRITE;
/*!40000 ALTER TABLE `navigations` DISABLE KEYS */;
INSERT INTO `navigations` VALUES (1,'Menu główne','main','[{\"url\": \"/\", \"type\": \"page\", \"label\": \"Start\", \"page_id\": 1}, {\"url\": \"/sklep\", \"type\": \"shop_page\", \"label\": \"Sklep\"}]','2026-01-22 17:48:41','2026-01-31 21:54:39');
/*!40000 ALTER TABLE `navigations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,2,'Laptop Premium',1,3499.99,3499.99,'2026-01-31 22:16:38','2026-01-31 22:16:38'),(2,1,3,'Słuchawki Bezprzewodowe',1,299.99,299.99,'2026-01-31 22:16:38','2026-01-31 22:16:38'),(3,2,2,'Laptop Premium',1,1299.99,1299.99,'2026-01-31 22:16:55','2026-01-31 22:16:55'),(4,3,3,'Słuchawki Bezprzewodowe',1,2500.00,2500.00,'2026-01-31 22:16:55','2026-01-31 22:16:55'),(5,6,3,'Słuchawki Bezprzewodowe',2,299.99,599.98,'2026-01-31 23:28:38','2026-01-31 23:28:38');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','processing','shipped','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `billing_address` text COLLATE utf8mb4_unicode_ci,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` enum('unpaid','paid','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,NULL,'ORD-697E7F46DDB0A','pending',3799.98,'Jan Kowalski','jan.kowalski@example.com','+48 123 456 789','ul. Przykładowa 123\\n00-001 Warszawa\\nPolska','ul. Przykładowa 123\\n00-001 Warszawa\\nPolska','Przelew','unpaid',NULL,'2026-01-31 22:16:38','2026-01-31 22:16:38'),(2,NULL,'ORD-697E7F574CCC9','processing',1299.99,'Anna Nowak','anna.nowak@example.com','+48 987 654 321','ul. Testowa 45\\n30-100 Kraków\\nPolska',NULL,'Karta kredytowa','paid',NULL,'2026-01-31 22:16:55','2026-01-31 22:16:55'),(3,NULL,'ORD-697E7F5750FF9','completed',2500.00,'Piotr Wiśniewski','piotr.wisniewski@example.com',NULL,'ul. Nowa 10\\n50-200 Wrocław\\nPolska',NULL,'PayPal','paid',NULL,'2026-01-31 22:16:55','2026-01-31 22:16:55'),(4,NULL,'ORD-697E8FCA13A0C','pending',314.99,'Kacper Ramenda','kacper.ramenda@gmail.com','123 123 123','Katowicka 112, 10-100 Katowice','Katowicka 112, 10-100 Katowice','cod','unpaid','Brak uwag','2026-01-31 23:27:06','2026-01-31 23:27:06'),(5,NULL,'ORD-697E8FE89EAD1','pending',614.98,'Kacper Ramenda','kacper.ramenda@wp.pl','123 123 123','Zawale 7, 5, 34-123 Chocznia','Zawale 7, 5, 34-123 Chocznia','transfer','unpaid',NULL,'2026-01-31 23:27:36','2026-01-31 23:27:36'),(6,NULL,'ORD-697E90269D49B','pending',614.98,'Kacper Ramenda','kacper.ramenda@wp.pl','123 123 123','Zawale 7, 5, 34-123 Chocznia','Zawale 7, 5, 34-123 Chocznia','transfer','unpaid','Brak uwag','2026-01-31 23:28:38','2026-01-31 23:28:38');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `template` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'blank',
  `content` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_metadata` json DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'Strona główna',NULL,'blog-post','[{\"data\": {\"uuid\": \"4858f699-1818-4264-930a-17f43791ee5e\", \"fields_data\": {\"logo\": 2, \"handle\": \"main\", \"shadow\": null, \"logo_id\": 1, \"logo_alt\": \"Airpodsy pro\", \"maxWidth\": null, \"marginTop\": null, \"logo_title\": null, \"marginLeft\": null, \"paddingTop\": \"2rem\", \"text_color\": null, \"marginRight\": null, \"paddingLeft\": null, \"borderRadius\": null, \"is_container\": true, \"marginBottom\": null, \"paddingRight\": null, \"paddingBottom\": \"2rem\", \"background_color\": null, \"background_image\": null, \"background_image_id\": 1}, \"component_id\": 4, \"display_name\": \"Nawigacja\", \"component_name\": \"Navigation\"}, \"type\": \"component\"}, {\"data\": {\"uuid\": \"e11a727d-d9eb-42ab-8d0e-474c54535a9b\", \"fields_data\": {\"label\": \"home\", \"title\": \"Strona główna\", \"shadow\": null, \"ctaLink\": null, \"ctaText\": \"Lorem ipsum\", \"maxWidth\": null, \"subtitle\": \"Lorem ipsum dolor sit amet consectetur adipisicing elit. Autem ab, dignissimos perspiciatis saepe sequi labore laborum quos voluptates. Assumenda, in sequi? Incidunt accusantium fugit ipsa nesciunt officiis sapiente provident? Temporibus?\", \"alignment\": null, \"marginTop\": null, \"marginLeft\": null, \"paddingTop\": null, \"text_color\": null, \"marginRight\": null, \"paddingLeft\": null, \"borderRadius\": null, \"is_container\": true, \"marginBottom\": null, \"paddingRight\": null, \"paddingBottom\": null, \"overlayOpacity\": null, \"backgroundImage\": null, \"background_color\": \"#dbdbdb\", \"background_image\": null, \"ctaSecondaryLink\": null, \"ctaSecondaryText\": null, \"backgroundImage_id\": 1, \"backgroundImage_alt\": \"Airpodsy pro\", \"background_image_id\": 1, \"backgroundImage_title\": null}, \"component_id\": 1, \"display_name\": \"Hero\", \"component_name\": \"Hero\"}, \"type\": \"component\"}, {\"data\": {\"uuid\": \"30aa0b11-0ad1-4c22-9f77-cd663f481980\", \"fields_data\": {\"logo\": 0, \"about\": \"Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem natus quas debitis facilis suscipit omnis, sunt totam iste ut vel labore tempora nesciunt est! Laboriosam voluptate odit beatae corporis mollitia!\", \"shadow\": null, \"logo_id\": 1, \"logo_alt\": \"Airpodsy pro\", \"maxWidth\": null, \"copyright\": null, \"marginTop\": null, \"logo_title\": null, \"marginLeft\": null, \"paddingTop\": \"4rem\", \"text_color\": \"#ffffff\", \"marginRight\": null, \"paddingLeft\": null, \"borderRadius\": null, \"company_name\": \"FluxCMS\", \"is_container\": true, \"marginBottom\": null, \"paddingRight\": null, \"menu_handle_1\": \"main\", \"menu_handle_2\": \"main\", \"menu_handle_3\": \"main\", \"paddingBottom\": null, \"background_color\": \"#616161\", \"background_image\": null, \"background_image_id\": 1}, \"component_id\": 12, \"display_name\": \"Footer\", \"component_name\": \"Footer\"}, \"type\": \"component\"}]','2026-01-22 20:15:30','2026-02-01 18:21:54',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `template` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'blog-post',
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` json DEFAULT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `stock` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (2,'Laptop Premium','laptop-premium','<p>Wysokiej jakości laptop do pracy i rozrywki</p>',3499.99,'products/01KGB0FKG2HKB0V7VBVNN4BJHG.webp',1,5,'2026-01-31 21:41:19','2026-01-31 21:48:56'),(3,'Słuchawki Bezprzewodowe','sluchawki-bezprzewodowe','<p>Wygodne słuchawki z redukcją szumów</p>',299.99,'products/01KGB0F8AMV6BAP3PHBYTDWG6H.webp',1,13,'2026-01-31 21:41:19','2026-01-31 23:28:38'),(4,'Smartwatch Sport','smartwatch-sport','<p>Zegarek sportowy z monitorem tętna</p>',599.99,'products/01KGB0EEDKAEQS52M7CQD77CME.webp',1,8,'2026-01-31 21:41:19','2026-01-31 21:48:18');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('bhKZlweACClfaN4g1qhHb22D1RytN1XFIJSnqSfF',1,'192.168.97.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36','YTo4OntzOjY6Il90b2tlbiI7czo0MDoiM1B0cDFBVkFIcHVsRFppS01BRWthVGY5bnNUdFFraWZkVktyc1lzRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHA6Ly9sYXJhdmVsLnRlc3QuZmx1eGNtcy5vcmIubG9jYWwvc3Ryb25hLWdsb3duYSI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImIxMzYxYzc5N2VkMDNlYmQ3OWVlMDE0NTkwNTM1NmYzYTgzYzU4MDUyYmZkMzU2ZDYyZDE5Y2NlNjQzMDllNTMiO3M6NjoidGFibGVzIjthOjE6e3M6NDA6Ijk3OTJiNmRlNTczMTU2ZWMwNDVlYTgxODgxYmUzZDNkX2NvbHVtbnMiO2E6NDp7aTowO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6InRpdGxlIjtzOjU6ImxhYmVsIjtzOjU6IlRpdGxlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6MTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo0OiJzbHVnIjtzOjU6ImxhYmVsIjtzOjQ6IlNsdWciO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJjcmVhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJDcmVhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEwOiJ1cGRhdGVkX2F0IjtzOjU6ImxhYmVsIjtzOjEwOiJVcGRhdGVkIGF0IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MDtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MTtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO2I6MTt9fX1zOjg6ImZpbGFtZW50IjthOjA6e319',1768852731);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `site_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FluxCMS',
  `site_tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `site_description` text COLLATE utf8mb4_unicode_ci,
  `favicon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_address` text COLLATE utf8mb4_unicode_ci,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enable_blog` tinyint(1) NOT NULL DEFAULT '1',
  `enable_ecommerce` tinyint(1) NOT NULL DEFAULT '0',
  `default_meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `default_meta_description` text COLLATE utf8mb4_unicode_ci,
  `default_og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_analytics_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `header_scripts` text COLLATE utf8mb4_unicode_ci,
  `footer_scripts` text COLLATE utf8mb4_unicode_ci,
  `footer_text` text COLLATE utf8mb4_unicode_ci,
  `copyright_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'FluxCMS',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-31 19:48:41','2026-01-31 23:01:52');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shop_pages`
--

DROP TABLE IF EXISTS `shop_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shop_pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_metadata` json DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shop_pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shop_pages`
--

LOCK TABLES `shop_pages` WRITE;
/*!40000 ALTER TABLE `shop_pages` DISABLE KEYS */;
INSERT INTO `shop_pages` VALUES (1,'Sklep','sklep','shop','[{\"id\": \"4858f699-1818-4264-930a-17f43791ee5e\", \"data\": {\"logo\": \"page-content/4mJd9f0IXbYhHcn6Fr6CX6slvyrE3nu1wMospNNC.png\", \"handle\": \"main\", \"paddingTop\": \"2rem\", \"is_container\": true, \"paddingBottom\": \"2rem\"}, \"type\": \"Navigation\"}, {\"id\": \"e11a727d-d9eb-42ab-8d0e-474c54535a9b\", \"data\": {\"label\": \"Sklep\", \"title\": \"Strona sklepu\", \"ctaText\": \"Zobacz nasze produkty\", \"subtitle\": \"Lorem ipsum dolor sit amet consectetur adipisicing elit. Autem ab, dignissimos perspiciatis saepe sequi labore laborum quos voluptates. Assumenda, in sequi? Incidunt accusantium fugit ipsa nesciunt officiis sapiente provident? Temporibus?\", \"is_container\": true, \"background_color\": \"#dbdbdb\"}, \"type\": \"Hero\"}, {\"id\": \"697e72dd04802\", \"data\": {\"columns\": 3, \"marginTop\": \"100px\", \"showFilters\": true, \"marginBottom\": \"100px\"}, \"type\": \"ProductGrid\"}, {\"id\": \"30aa0b11-0ad1-4c22-9f77-cd663f481980\", \"data\": {\"about\": \"Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem natus quas debitis facilis suscipit omnis, sunt totam iste ut vel labore tempora nesciunt est! Laboriosam voluptate odit beatae corporis mollitia!\", \"copyright\": null, \"paddingTop\": \"4rem\", \"text_color\": \"#ffffff\", \"company_name\": \"FluxCMS\", \"is_container\": true, \"menu_handle_1\": \"main\", \"menu_handle_2\": \"main\", \"menu_handle_3\": \"main\", \"background_color\": \"#616161\"}, \"type\": \"Footer\"}]','2026-01-31 21:23:41','2026-02-01 15:50:55',NULL,NULL,NULL,NULL),(2,'Produkt','produkt','product','[{\"id\": \"9b7f7810-6713-40f2-a7aa-073740435ed3\", \"data\": {\"logo\": \"page-content/NeAZiwlNQXfVJOhdQaJX8jt90rAtKpxED14pqpbB.png\", \"handle\": \"main\", \"paddingTop\": \"2rem\", \"is_container\": true, \"paddingBottom\": \"2rem\"}, \"type\": \"Navigation\"}, {\"id\": \"697e72dd04803\", \"data\": [], \"type\": \"ProductInfo\"}]','2026-01-31 21:23:41','2026-02-01 16:05:58','Sklep',NULL,NULL,NULL),(3,'Koszyk','koszyk','cart','[{\"id\": \"697e72dd04804\", \"data\": [], \"type\": \"Cart\"}]','2026-01-31 21:23:41','2026-01-31 21:23:41',NULL,NULL,NULL,NULL),(4,'Zamówienie','zamowienie','checkout','[{\"id\": \"697e72dd04805\", \"data\": [], \"type\": \"Checkout\"}]','2026-01-31 21:23:41','2026-01-31 21:23:41',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `shop_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `templates`
--

DROP TABLE IF EXISTS `templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `templates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `structure` json NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `templates_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `templates`
--

LOCK TABLES `templates` WRITE;
/*!40000 ALTER TABLE `templates` DISABLE KEYS */;
INSERT INTO `templates` VALUES (1,'Szablon wpisu na blogu','szablon-wpisu-na-blogu','Szablon blog',NULL,'[{\"id\": \"block-0\", \"data\": {\"uuid\": \"6b3c9ba4-e381-4a0f-a7d2-05a5c6e71b4f\", \"fields_data\": {\"logo\": \"page-content/BOS47WOcFts68XeT1IAtdeYSty4iaiGQ4ZFZTCXC.png\", \"handle\": \"main\", \"shadow\": \"shadow-sm\", \"maxWidth\": null, \"marginTop\": null, \"marginLeft\": null, \"paddingTop\": \"2rem\", \"text_color\": null, \"marginRight\": null, \"paddingLeft\": null, \"borderRadius\": null, \"is_container\": true, \"marginBottom\": null, \"paddingRight\": null, \"paddingBottom\": \"2rem\", \"background_color\": null, \"background_image\": null}, \"component_id\": 4, \"display_name\": \"Nawigacja\", \"component_name\": \"Navigation\"}, \"type\": \"component\", \"locked\": false}, {\"id\": \"block-1\", \"data\": {\"uuid\": \"87730715-44e7-496d-8620-a72c97cdcb5b\", \"fields_data\": {\"label\": \"Strona główna\", \"title\": \"Strona główna\", \"shadow\": null, \"ctaLink\": null, \"ctaText\": \"Lorem Ipsum\", \"maxWidth\": null, \"subtitle\": \"Lorem ipsum dolor sit amet consectetur adipisicing elit. Quidem hic obcaecati eum fugit id. Molestias voluptate, dignissimos repellendus officia asperiores placeat omnis exercitationem doloribus explicabo? Porro, ullam? Porro, iusto nam?\", \"alignment\": null, \"marginTop\": null, \"marginLeft\": null, \"paddingTop\": null, \"text_color\": null, \"marginRight\": null, \"paddingLeft\": \"0\", \"borderRadius\": null, \"is_container\": true, \"marginBottom\": \"100px\", \"paddingRight\": \"0\", \"paddingBottom\": null, \"overlayOpacity\": null, \"backgroundImage\": null, \"background_color\": \"#e0e0e0\", \"background_image\": null, \"ctaSecondaryLink\": null, \"ctaSecondaryText\": \"Lorem Ipsum\"}, \"component_id\": 1, \"display_name\": \"Hero\", \"component_name\": \"Hero\"}, \"type\": \"component\", \"locked\": false}, {\"id\": \"block-2\", \"data\": {\"uuid\": \"a7f67aeb-9229-4b5e-8b49-c43cfa30129d\", \"fields_data\": [], \"component_id\": 16, \"display_name\": \"Treść strony\", \"component_name\": \"PageContent\"}, \"type\": \"component\", \"locked\": false}, {\"id\": \"block-3\", \"data\": {\"uuid\": \"179a384e-6989-4163-a7a6-4351ee2f4872\", \"fields_data\": {\"img\": \"page-content/b8xCxHDT1sqdGvLVv1ut1LcLNSIoeyU73iCkcV2x.jpg\", \"title\": \"Sekcja ze zdjęciem na stronie głównej.\", \"shadow\": null, \"content\": \"<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore doloremque beatae possimus nesciunt magnam dolorum quaerat! Ipsam, nobis atque sequi, ipsa vitae aut in, temporibus architecto impedit veniam voluptatibus enim.</p><p><br></p><p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore doloremque beatae possimus nesciunt magnam dolorum quaerat! Ipsam, nobis atque sequi, ipsa vitae aut in, temporibus architecto impedit veniam voluptatibus enim.Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore doloremque beatae possimus nesciunt magnam dolorum quaerat! Ipsam, nobis atque sequi, ipsa vitae aut in, temporibus architecto impedit veniam voluptatibus enim.</p><p><br></p><p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore doloremque beatae possimus nesciunt magnam dolorum quaerat! Ipsam, nobis atque sequi, ipsa vitae aut in, temporibus architecto impedit veniam voluptatibus enim.</p>\", \"ctaLink\": null, \"ctaText\": \"Call to action\", \"maxWidth\": null, \"subtitle\": \"Sekcja ze zdjęciem\", \"marginTop\": null, \"marginLeft\": null, \"paddingTop\": null, \"text_color\": null, \"marginRight\": null, \"paddingLeft\": null, \"borderRadius\": null, \"is_container\": true, \"marginBottom\": null, \"paddingRight\": null, \"paddingBottom\": null, \"background_color\": null, \"background_image\": null}, \"component_id\": 3, \"display_name\": \"Sekcja ze zdjęciem\", \"component_name\": \"SectionWithImage\"}, \"type\": \"component\", \"locked\": false}, {\"id\": \"block-4\", \"data\": {\"uuid\": \"f04fd240-74d5-4826-b41a-0ce7fb8abd5d\", \"fields_data\": {\"title\": \"Lorem ipsum dolor sit amet.\", \"shadow\": null, \"maxWidth\": null, \"marginTop\": null, \"buttonLink\": null, \"buttonText\": \"Lorem ipsum\", \"marginLeft\": null, \"paddingTop\": null, \"text_color\": \"#000000\", \"description\": \"Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore doloremque beatae possimus nesciunt magnam dolorum quaerat! Ipsam, nobis atque sequi, ipsa vitae aut in, temporibus architecto impedit veniam voluptatibus enim.\", \"marginRight\": null, \"paddingLeft\": null, \"borderRadius\": null, \"is_container\": false, \"marginBottom\": null, \"paddingRight\": null, \"paddingBottom\": null, \"background_color\": \"#e0e0e0\", \"background_image\": null, \"buttonSecondaryLink\": null, \"buttonSecondaryText\": null}, \"component_id\": 10, \"display_name\": \"CTA\", \"component_name\": \"CTA\"}, \"type\": \"component\", \"locked\": false}, {\"id\": \"block-5\", \"data\": {\"uuid\": \"520cfb17-ee78-478e-abb8-79e61c9d8b9f\", \"fields_data\": {\"title\": \"Sekcja na stronie głównej\", \"shadow\": null, \"content\": \"<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore doloremque beatae possimus nesciunt magnam dolorum quaerat! Ipsam, nobis atque sequi, ipsa vitae aut in, temporibus architecto impedit veniam voluptatibus enim.</p><p><br></p><p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore doloremque beatae possimus nesciunt magnam dolorum quaerat! Ipsam, nobis atque sequi, ipsa vitae aut in, temporibus architecto impedit veniam voluptatibus enim.</p>\", \"maxWidth\": null, \"subtitle\": \"Sekcja głowna\", \"marginTop\": null, \"marginLeft\": null, \"paddingTop\": null, \"text_color\": null, \"marginRight\": null, \"paddingLeft\": null, \"borderRadius\": null, \"is_container\": true, \"marginBottom\": null, \"paddingRight\": null, \"paddingBottom\": \"100px\", \"background_color\": null, \"background_image\": null}, \"component_id\": 2, \"display_name\": \"Sekcja\", \"component_name\": \"Section\"}, \"type\": \"component\", \"locked\": false}]',1,'2026-01-31 20:20:18','2026-01-31 20:20:18');
/*!40000 ALTER TABLE `templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'kacper','kacper@gmail.com',NULL,'$2y$12$aZrL7W8PCj4zbrQzeSz0OejBJCVdzfBaiIy4Q25Rx2cJIWYFlLTLW',NULL,'2026-01-19 19:08:01','2026-01-19 19:08:01');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-02-01 18:22:39
