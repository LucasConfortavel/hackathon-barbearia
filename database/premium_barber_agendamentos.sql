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
-- Table structure for table `agendamentos`
--

DROP TABLE IF EXISTS `agendamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agendamentos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `barbeiro_id` int(11) NOT NULL,
  `servico_id` int(11) NOT NULL,
  `data_agendamento` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fim` time NOT NULL,
  `status` enum('pendente','confirmado','em_andamento','finalizado','cancelado') NOT NULL DEFAULT 'pendente',
  `valor` decimal(10,2) NOT NULL,
  `observacoes` text DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_atualizacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `cancelado` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_ag_cliente` (`cliente_id`),
  KEY `fk_ag_barbeiro` (`barbeiro_id`),
  KEY `fk_ag_servico` (`servico_id`),
  CONSTRAINT `fk_ag_barbeiro` FOREIGN KEY (`barbeiro_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ag_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ag_servico` FOREIGN KEY (`servico_id`) REFERENCES `servicos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agendamentos`
--

LOCK TABLES `agendamentos` WRITE;
/*!40000 ALTER TABLE `agendamentos` DISABLE KEYS */;
INSERT INTO `agendamentos` VALUES (11,1,1,2,'2025-12-04','09:00:00','09:30:00','confirmado',35.00,'Primeira visita','2025-12-03 23:05:50','2025-12-03 22:24:31',0),(12,2,1,1,'2025-12-04','10:00:00','10:40:00','pendente',45.00,'','2025-12-03 22:05:50','2025-12-03 22:05:50',0),(13,3,2,3,'2025-12-05','14:00:00','14:30:00','confirmado',30.00,'Cliente pediu degradê baixo','2025-12-03 22:05:50','2025-12-03 22:05:50',0),(14,4,1,4,'2025-12-05','15:00:00','15:50:00','em_andamento',55.00,'','2025-12-03 22:05:50','2025-12-03 22:05:50',0),(15,5,3,2,'2025-12-06','11:00:00','11:30:00','pendente',35.00,NULL,'2025-12-03 22:05:50','2025-12-03 22:05:50',0),(16,1,2,5,'2025-12-07','13:00:00','13:45:00','confirmado',60.00,'Cliente quer barba navalhada','2025-12-03 22:05:50','2025-12-03 22:05:50',0),(17,2,3,1,'2025-12-08','09:30:00','10:10:00','pendente',45.00,'','2025-12-03 22:05:50','2025-12-03 22:05:50',0),(18,5,1,6,'2025-12-09','16:00:00','17:00:00','confirmado',70.00,NULL,'2025-12-03 22:05:50','2025-12-03 22:05:50',0),(19,4,3,1,'2025-12-10','08:00:00','08:40:00','cancelado',45.00,'Cancelado pelo cliente','2025-12-03 22:05:50','2025-12-03 22:05:50',0),(20,3,2,2,'2025-12-11','17:00:00','17:30:00','pendente',35.00,'','2025-12-03 22:05:50','2025-12-03 22:05:50',0);
/*!40000 ALTER TABLE `agendamentos` ENABLE KEYS */;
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
