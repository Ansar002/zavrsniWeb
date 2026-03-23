-- MySQL dump 10.13  Distrib 8.0.36, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: web
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `favoriti`
--

DROP TABLE IF EXISTS `favoriti`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `favoriti` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `korisnici_id` int(11) NOT NULL,
  `oglasi_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `korisnici_id` (`korisnici_id`,`oglasi_id`),
  KEY `oglasi_id` (`oglasi_id`),
  CONSTRAINT `favoriti_ibfk_1` FOREIGN KEY (`korisnici_id`) REFERENCES `korisnici` (`id`),
  CONSTRAINT `favoriti_ibfk_2` FOREIGN KEY (`oglasi_id`) REFERENCES `oglasi` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favoriti`
--

LOCK TABLES `favoriti` WRITE;
/*!40000 ALTER TABLE `favoriti` DISABLE KEYS */;
INSERT INTO `favoriti` VALUES (1,1,2),(6,1,5),(2,1,8),(3,1,14),(4,2,14);
/*!40000 ALTER TABLE `favoriti` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `korisnici`
--

DROP TABLE IF EXISTS `korisnici`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `korisnici` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `korisnici`
--

LOCK TABLES `korisnici` WRITE;
/*!40000 ALTER TABLE `korisnici` DISABLE KEYS */;
INSERT INTO `korisnici` VALUES (1,'admin','admin'),(2,'user','user');
/*!40000 ALTER TABLE `korisnici` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marka`
--

DROP TABLE IF EXISTS `marka`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marka` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naziv` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marka`
--

LOCK TABLES `marka` WRITE;
/*!40000 ALTER TABLE `marka` DISABLE KEYS */;
INSERT INTO `marka` VALUES (1,'Audi'),(2,'BMW'),(3,'Mercedes');
/*!40000 ALTER TABLE `marka` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model`
--

DROP TABLE IF EXISTS `model`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `marka_id` int(11) NOT NULL,
  `naziv` varchar(50) NOT NULL,
  `godina` int(11) DEFAULT NULL,
  `cijena` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `marka_id` (`marka_id`),
  CONSTRAINT `model_ibfk_1` FOREIGN KEY (`marka_id`) REFERENCES `marka` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model`
--

LOCK TABLES `model` WRITE;
/*!40000 ALTER TABLE `model` DISABLE KEYS */;
INSERT INTO `model` VALUES (1,1,'A4',2015,12.00),(2,1,'A6',2017,17.00),(3,1,'Q5',2019,25.00),(4,2,'320d',2018,15.50),(5,2,'X3',2020,28.00),(6,2,'118i',2016,13.00),(7,3,'C220',2017,16.00),(8,3,'E200',2019,24.00),(9,3,'GLA',2021,31.00);
/*!40000 ALTER TABLE `model` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `oglasi`
--

DROP TABLE IF EXISTS `oglasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `oglasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `marka_id` int(11) NOT NULL,
  `model_id` int(11) NOT NULL,
  `godina` int(11) NOT NULL,
  `cijena` decimal(10,2) NOT NULL,
  `opis` text DEFAULT NULL,
  `korisnik_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `marka_id` (`marka_id`),
  KEY `model_id` (`model_id`),
  CONSTRAINT `oglasi_ibfk_1` FOREIGN KEY (`marka_id`) REFERENCES `marka` (`id`),
  CONSTRAINT `oglasi_ibfk_2` FOREIGN KEY (`model_id`) REFERENCES `model` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `oglasi`
--

LOCK TABLES `oglasi` WRITE;
/*!40000 ALTER TABLE `oglasi` DISABLE KEYS */;
INSERT INTO `oglasi` VALUES (2,1,2,2023,14500.00,'Audi A6, odličan auto, bez ulaganja.',NULL),(3,1,3,2019,25000.00,'Audi Q5, kao nov, mali broj kilometara.',NULL),(4,2,4,2018,15500.00,'BMW 320d, odličan motor, garancija.',NULL),(5,2,5,2020,28000.00,'BMW X3, full oprema, prvi vlasnik.',NULL),(6,2,6,2016,13000.00,'BMW 118i, povoljno, hitna prodaja.',NULL),(7,3,7,2017,16000.00,'Mercedes C220, automatik, registrovan.',NULL),(8,3,8,2019,24000.00,'Mercedes E200, crna boja, očuvan.',NULL),(12,1,2,2025,120000.00,'Najnoviji Audi A6',NULL),(13,2,4,2010,17000.00,'BMW, solidno stanje',NULL),(14,1,2,2025,120000.00,'Najnoviji Audi A6',2),(15,3,9,2017,17500.00,'Auto u losijem stanju',2);
/*!40000 ALTER TABLE `oglasi` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-09-17 15:05:20
