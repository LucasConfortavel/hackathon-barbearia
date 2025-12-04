-- MySQL dump 10.13  Distrib 8.0.41, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: premium_barber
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
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `tipo` enum('admin','barbeiro','cliente') DEFAULT 'cliente',
  `ativo` tinyint(1) DEFAULT 1,
  `foto` varchar(255) DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `ultima_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_tipo` (`tipo`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Administrador','admin@premiumbarber.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','(67) 99999-9999','admin',1,NULL,'2025-12-02 23:39:22','2025-12-02 23:39:22'),(2,'yuri maeda','yurimaedanick019@gmail.com','$2y$10$9dSnc1k9cpwb/BvhvDcST.bo9aeRFaBEfGcinSSeyosZou7210VjW','(67) 99999-7777','admin',1,NULL,'2025-12-03 00:39:59','2025-12-03 16:22:44'),(3,'cliente1','cliente@gmail.com','$2y$10$5PO8/DHMVM.dA7GtVzm7/uoGAcqFoSbxX1s4TpYjF8iQ8.8PKFUa2','(77) 7777-7777','cliente',1,NULL,'2025-11-03 15:14:03','2025-12-04 15:13:49'),(4,'cliente2','cliente2@gmail.com','$2y$10$wFA8O9f1ll7XnsqslNXBMumus./vp5HBSY2DDold3pb1BL.YVN9iW','(77) 77777-7777','cliente',1,NULL,'2025-12-03 21:56:26','2025-12-03 21:56:26'),(5,'cliente3','cliente3@gmail.com','$2y$10$nL2upBGu6PsFoaWNplowvunu2thxDCcMBarJ.stq9Tq7kKkcRFlG6','(77) 77777-7777','cliente',1,NULL,'2025-12-03 21:59:07','2025-12-03 21:59:07'),(6,'cliente4','cliente4@gmail.com','$2y$10$7KxmXnmOCKraEIYzkjC3pumf.NRCEkt72AAVATvxCLCUM9RfoyfyG','(77) 77777-7777','cliente',1,NULL,'2025-12-03 21:59:25','2025-12-04 15:32:14'),(8,'barbeiro1','barbeiro@gmail.com','$2y$10$x6wwJeVmiP.mIXoWCZD5nek/H47rcpmeFD8X1KyUuA6J8nw8tGqV.','(11) 11111-1111','barbeiro',1,NULL,'2025-12-04 02:36:00','2025-12-04 16:18:38'),(9,'barbeiro2','barbeiro2@gmail.com','$2y$10$BbPLAAUatMZxLCZgV6CczeCUx4Q1rrWrVfgpfsf5cWpgcVYOQ3ZD2','(11) 11111-1111','barbeiro',1,NULL,'2025-12-04 02:36:28','2025-12-04 02:37:47'),(10,'barbeiro3','barbeiro3@gmail.com','$2y$10$clNGxaKMSiMxEJwjAwR0XunTZaq1gUUGUE0n11m7bKGoykGH7InaK','(11) 11111-1111','barbeiro',1,NULL,'2025-12-04 02:36:49','2025-12-04 02:37:47'),(11,'barbeiro4','barbeiro4@gmail.com','$2y$10$biQG6X6plGxlMvwK2TaTouEx4Ngsf3tJDohxcGPBew3l1nLEOdvz6','(11) 11111-1111','barbeiro',1,NULL,'2025-12-04 02:37:05','2025-12-04 02:37:47'),(12,'barbeiro5','barbeiro5@gmail.com','$2y$10$NQc86XpVAgBtcxHGPck48.H0puq40MAe3ZlK9SVxFyZ2Gegees736','(11) 11111-1111','barbeiro',1,NULL,'2025-12-04 02:37:20','2025-12-04 02:37:47');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-04 13:26:56
