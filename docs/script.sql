CREATE DATABASE  IF NOT EXISTS `selesteexdb` /*!40100 DEFAULT CHARACTER SET utf8 */;
USE `selesteexdb`;
-- MySQL dump 10.13  Distrib 8.0.25, for Win64 (x86_64)
--
-- Host: localhost    Database: selesteexdb
-- ------------------------------------------------------
-- Server version	5.5.66-MariaDB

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
-- Table structure for table `ci_sessions`
--

DROP TABLE IF EXISTS `ci_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ci_sessions` (
  `id` varchar(40) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) unsigned NOT NULL DEFAULT '0',
  `data` blob NOT NULL,
  UNIQUE KEY `timestamp_UNIQUE` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ci_sessions`
--

LOCK TABLES `ci_sessions` WRITE;
/*!40000 ALTER TABLE `ci_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `ci_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cla_ciudades`
--

DROP TABLE IF EXISTS `cla_ciudades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cla_ciudades` (
  `ciudad` int(11) NOT NULL AUTO_INCREMENT,
  `pais` varchar(2) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  `user_add` int(11) NOT NULL DEFAULT '1',
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`ciudad`),
  KEY `Paises_Codigo` (`pais`),
  KEY `Nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=269414 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cla_ciudades`
--

LOCK TABLES `cla_ciudades` WRITE;
/*!40000 ALTER TABLE `cla_ciudades` DISABLE KEYS */;
INSERT INTO `cla_ciudades` VALUES (440,'US','Miami',0,1,'2020-04-17 03:38:40',NULL,NULL),(7302,'GT','Guatemala City',0,1,'2020-04-17 03:38:40',1,'2020-04-22 12:08:57'),(7303,'GT','El Salvador',0,1,'2020-04-17 03:38:40',1,'2020-04-22 12:08:27'),(7306,'GT','Reforma',0,1,'2020-04-17 03:38:40',NULL,NULL),(12316,'GT','San José',0,1,'2020-04-17 03:38:40',1,'2020-04-22 12:08:28'),(12318,'GT','Puerto Barrios',0,1,'2020-04-17 03:38:40',NULL,NULL),(13266,'GT','La Reforma',0,1,'2020-04-17 03:38:40',NULL,NULL),(13291,'GT','Central',0,1,'2020-04-17 03:38:40',NULL,NULL),(13367,'GT','Lomas',0,1,'2020-04-17 03:38:40',NULL,NULL),(13414,'GT','Ciudad De Guatemala',0,1,'2020-04-17 03:38:40',NULL,NULL),(13427,'GT','Las Margaritas',0,1,'2020-04-17 03:38:40',NULL,NULL),(14403,'GT','Aurora',0,1,'2020-04-17 03:38:40',NULL,NULL),(14404,'GT','El Limón',0,1,'2020-04-17 03:38:40',NULL,NULL),(14489,'GT','Mixco',0,1,'2020-04-17 03:38:40',NULL,NULL),(14491,'GT','Tikal',0,1,'2020-04-17 03:38:40',NULL,NULL),(85287,'GT','Quetzaltenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(86236,'GT','Chiché',0,1,'2020-04-17 03:38:40',NULL,NULL),(86870,'GT','Comalapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(86871,'GT','San Pedro Sacatepéquez',0,1,'2020-04-17 03:38:40',NULL,NULL),(86872,'GT','Panajachel',0,1,'2020-04-17 03:38:40',NULL,NULL),(86873,'GT','Villa Nueva',0,1,'2020-04-17 03:38:40',NULL,NULL),(102895,'GT','San Andrés Itzapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(102896,'GT','Chiquimulilla',0,1,'2020-04-17 03:38:40',NULL,NULL),(102897,'GT','San Pedro Ayampuc',0,1,'2020-04-17 03:38:40',NULL,NULL),(102898,'GT','San Lucas Tolimán',0,1,'2020-04-17 03:38:40',NULL,NULL),(102899,'GT','San José Chacayá',0,1,'2020-04-17 03:38:40',NULL,NULL),(102900,'GT','Pastores',0,1,'2020-04-17 03:38:40',NULL,NULL),(102901,'GT','Santo Domingo Xenacoj',0,1,'2020-04-17 03:38:40',NULL,NULL),(102902,'GT','San Antonio Palopó',0,1,'2020-04-17 03:38:40',NULL,NULL),(102903,'GT','Fraijanes',0,1,'2020-04-17 03:38:40',NULL,NULL),(102904,'GT','Palencia',0,1,'2020-04-17 03:38:40',NULL,NULL),(102905,'GT','Patzité',0,1,'2020-04-17 03:38:40',NULL,NULL),(102906,'GT','Tecpán Guatemala',0,1,'2020-04-17 03:38:40',NULL,NULL),(102907,'GT','Mataquescuintla',0,1,'2020-04-17 03:38:40',NULL,NULL),(102908,'GT','Sumpango',0,1,'2020-04-17 03:38:40',NULL,NULL),(102909,'GT','Chimaltenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(102910,'GT','Patzicía',0,1,'2020-04-17 03:38:40',NULL,NULL),(102911,'GT','Pochuta',0,1,'2020-04-17 03:38:40',NULL,NULL),(102912,'GT','Sololá',0,1,'2020-04-17 03:38:40',NULL,NULL),(102913,'GT','El Chol',0,1,'2020-04-17 03:38:40',NULL,NULL),(102914,'GT','Usumatlán',0,1,'2020-04-17 03:38:40',NULL,NULL),(102915,'GT','El Jícaro',0,1,'2020-04-17 03:38:40',NULL,NULL),(102916,'GT','Santa Lucía Utatlán',0,1,'2020-04-17 03:38:40',NULL,NULL),(102917,'GT','Santa Apolonia',0,1,'2020-04-17 03:38:40',NULL,NULL),(102918,'GT','San José Poaquil',0,1,'2020-04-17 03:38:40',NULL,NULL),(104019,'GT','Villa Canales',0,1,'2020-04-17 03:38:40',NULL,NULL),(104296,'GT','Acatenango',0,1,'2020-04-17 03:38:40',1,'2020-04-22 12:17:26'),(104298,'GT','San Bartolomé Milpas Altas',0,1,'2020-04-17 03:38:40',NULL,NULL),(104299,'GT','San Mateo',0,1,'2020-04-17 03:38:40',NULL,NULL),(104300,'GT','Jalapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(104361,'GT','Santa Lucía Milpas Altas',0,1,'2020-04-17 03:38:40',NULL,NULL),(104362,'GT','San Juan Sacatepéquez',0,1,'2020-04-17 03:38:40',NULL,NULL),(104363,'GT','San Martín Jilotepeque',0,1,'2020-04-17 03:38:40',NULL,NULL),(104364,'GT','Chichicastenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(104382,'GT','Santa Cruz Balanyá',0,1,'2020-04-17 03:38:40',NULL,NULL),(104383,'GT','El Tejar',0,1,'2020-04-17 03:38:40',NULL,NULL),(104384,'GT','Alotenango',0,1,'2020-04-17 03:38:40',NULL,'2020-04-28 09:13:43'),(104385,'GT','Yepocapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(104679,'GT','Patzún',0,1,'2020-04-17 03:38:40',NULL,NULL),(104680,'GT','San Lucas Sacatepéquez',0,1,'2020-04-17 03:38:40',NULL,NULL),(104681,'GT','Santiago Sacatepéquez',0,1,'2020-04-17 03:38:40',NULL,NULL),(104682,'GT','Salcajá',0,1,'2020-04-17 03:38:40',NULL,NULL),(104683,'GT','Totonicapán',0,1,'2020-04-17 03:38:40',NULL,NULL),(104684,'GT','San Carlos Sija',0,1,'2020-04-17 03:38:40',NULL,NULL),(104685,'GT','Guastatoya',0,1,'2020-04-17 03:38:40',NULL,NULL),(104686,'GT','Sansare',0,1,'2020-04-17 03:38:40',NULL,NULL),(104687,'GT','Chiquimula',0,1,'2020-04-17 03:38:40',NULL,NULL),(104688,'GT','Morazán',0,1,'2020-04-17 03:38:40',NULL,NULL),(104689,'GT','Concepción',0,1,'2020-04-17 03:38:40',NULL,NULL),(104690,'GT','San Cristóbal Acasaguastlán',0,1,'2020-04-17 03:38:40',NULL,NULL),(104691,'GT','San Jerónimo',0,1,'2020-04-17 03:38:40',NULL,NULL),(104692,'GT','San Agustín Acasaguastlán',0,1,'2020-04-17 03:38:40',NULL,NULL),(107002,'GT','San Andrés Semetabaj',0,1,'2020-04-17 03:38:40',NULL,NULL),(107005,'GT','Huehuetenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(109299,'GT','San Diego',0,1,'2020-04-17 03:38:40',NULL,NULL),(114834,'GT','San Miguel Chicaj',0,1,'2020-04-17 03:38:40',NULL,NULL),(115085,'GT','Escuintla',0,1,'2020-04-17 03:38:40',NULL,NULL),(115086,'GT','San José Pinula',0,1,'2020-04-17 03:38:40',NULL,NULL),(115087,'GT','Magdalena Milpas Altas',0,1,'2020-04-17 03:38:40',NULL,NULL),(115088,'GT','Sanarate',0,1,'2020-04-17 03:38:40',NULL,NULL),(115633,'GT','Santa Catarina Pinula',0,1,'2020-04-17 03:38:40',NULL,NULL),(115634,'GT','Ciudad Vieja',0,1,'2020-04-17 03:38:40',NULL,NULL),(115640,'GT','Santa María Visitación',0,1,'2020-04-17 03:38:40',NULL,NULL),(115711,'GT','Santa Cruz Naranjo',0,1,'2020-04-17 03:38:40',NULL,NULL),(115712,'GT','Antigua Guatemala',0,1,'2020-04-17 03:38:40',NULL,NULL),(115713,'GT','Petapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(115714,'GT','Zacapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(115715,'GT','Tucurú',0,1,'2020-04-17 03:38:40',NULL,NULL),(115716,'GT','San Pedro Pinula',0,1,'2020-04-17 03:38:40',NULL,NULL),(116545,'GT','San Cristóbal',0,1,'2020-04-17 03:38:40',NULL,NULL),(117762,'GT','Joyabaj',0,1,'2020-04-17 03:38:40',NULL,NULL),(117807,'GT','El Palmar',0,1,'2020-04-17 03:38:40',NULL,NULL),(121446,'GT','Parramos',0,1,'2020-04-17 03:38:40',NULL,NULL),(121447,'GT','Jocotenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(121448,'GT','Casillas',0,1,'2020-04-17 03:38:40',NULL,NULL),(121449,'GT','Santa María De Jesús',0,1,'2020-04-17 03:38:40',NULL,NULL),(121450,'GT','Amatitlán',0,1,'2020-04-17 03:38:40',NULL,NULL),(121451,'GT','San Francisco El Alto',0,1,'2020-04-17 03:38:40',NULL,NULL),(121831,'GT','Ostuncalco',0,1,'2020-04-17 03:38:40',NULL,NULL),(121832,'GT','Granados',0,1,'2020-04-17 03:38:40',NULL,NULL),(121849,'GT','Izabal',0,1,'2020-04-17 03:38:40',NULL,NULL),(121916,'GT','Sibilia',0,1,'2020-04-17 03:38:40',NULL,NULL),(121917,'GT','San Antonio Ilotenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(123564,'GT','Retalhuleu',0,1,'2020-04-17 03:38:40',NULL,NULL),(123593,'GT','Puerta Parada',0,1,'2020-04-17 03:38:40',NULL,NULL),(123594,'GT','Mazatenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(127732,'GT','Jutiapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(127733,'GT','Panzós',0,1,'2020-04-17 03:38:40',NULL,NULL),(128097,'GT','Chicacao',0,1,'2020-04-17 03:38:40',NULL,NULL),(128159,'GT','Esquipulas',0,1,'2020-04-17 03:38:40',NULL,NULL),(131911,'GT','Barberena',0,1,'2020-04-17 03:38:40',NULL,NULL),(132081,'GT','San Martín Sacatepéquez',0,1,'2020-04-17 03:38:40',NULL,NULL),(133146,'GT','Salamá',0,1,'2020-04-17 03:38:40',NULL,NULL),(134954,'GT','Petén',0,1,'2020-04-17 03:38:40',NULL,NULL),(134955,'GT','Cabañas',0,1,'2020-04-17 03:38:40',NULL,NULL),(136149,'GT','Comapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(137755,'GT','Cobán',0,1,'2020-04-17 03:38:40',NULL,NULL),(137762,'GT','Jalpatagua',0,1,'2020-04-17 03:38:40',NULL,NULL),(137993,'GT','Coatepeque',0,1,'2020-04-17 03:38:40',NULL,NULL),(140754,'GT','Santa Catarina Barahona',0,1,'2020-04-17 03:38:40',NULL,NULL),(142463,'GT','Siquinalá',0,1,'2020-04-17 03:38:40',NULL,NULL),(143919,'GT','Cuilapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(143920,'GT','El Progreso',0,1,'2020-04-17 03:38:40',NULL,NULL),(143921,'GT','San Cristóbal Verapaz',0,1,'2020-04-17 03:38:40',NULL,NULL),(144035,'GT','Santa Lucía Cotzumalguapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(145304,'GT','Patulul',0,1,'2020-04-17 03:38:40',NULL,NULL),(145387,'GT','Santiago Atitlán',0,1,'2020-04-17 03:38:40',NULL,NULL),(148806,'GT','San Pedro Carchá',0,1,'2020-04-17 03:38:40',NULL,NULL),(148889,'GT','San Marcos',0,1,'2020-04-17 03:38:40',NULL,NULL),(148890,'GT','Palín',0,1,'2020-04-17 03:38:40',NULL,NULL),(148891,'GT','Los Amates',0,1,'2020-04-17 03:38:40',NULL,NULL),(148892,'GT','Gualán',0,1,'2020-04-17 03:38:40',NULL,NULL),(148893,'GT','Cabricán',0,1,'2020-04-17 03:38:40',1,'2020-05-27 01:16:48'),(148918,'GT','Santo Tomás Milpas Altas',0,1,'2020-04-17 03:38:40',NULL,NULL),(149261,'GT','Chisec',0,1,'2020-04-17 03:38:40',NULL,NULL),(149262,'GT','Don Justo',0,1,'2020-04-17 03:38:40',NULL,NULL),(149265,'GT','Santa Cruz Del Quiché',0,1,'2020-04-17 03:38:40',NULL,NULL),(149310,'GT','Malacatán',0,1,'2020-04-17 03:38:40',NULL,NULL),(152050,'GT','Rabinal',0,1,'2020-04-17 03:38:40',NULL,NULL),(153879,'GT','Asunción Mita',0,1,'2020-04-17 03:38:40',NULL,NULL),(154011,'GT','Malacatancito',0,1,'2020-04-17 03:38:40',NULL,NULL),(155519,'GT','Flores Costa Cuca',0,1,'2020-04-17 03:38:40',NULL,NULL),(157161,'GT','Teculután',0,1,'2020-04-17 03:38:40',NULL,NULL),(157162,'GT','San Felipe',0,1,'2020-04-17 03:38:40',NULL,NULL),(157163,'GT','Tamahú',0,1,'2020-04-17 03:38:40',NULL,NULL),(157164,'GT','San Francisco Zapotitlán',0,1,'2020-04-17 03:38:40',NULL,NULL),(157303,'GT','Flores',0,1,'2020-04-17 03:38:40',NULL,NULL),(157307,'GT','San Miguel',0,1,'2020-04-17 03:38:40',NULL,NULL),(157327,'GT','Los Órganos',0,1,'2020-04-17 03:38:40',NULL,NULL),(158600,'GT','York',0,1,'2020-04-17 03:38:40',NULL,NULL),(159098,'GT','Morales',0,1,'2020-04-17 03:38:40',NULL,NULL),(160446,'GT','Melchor De Mencos',0,1,'2020-04-17 03:38:40',NULL,NULL),(160537,'GT','San Bernardino',0,1,'2020-04-17 03:38:40',NULL,NULL),(160540,'GT','Momostenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(160837,'GT','Taxisco',0,1,'2020-04-17 03:38:40',NULL,NULL),(164048,'GT','Quezaltepeque',0,1,'2020-04-17 03:38:40',NULL,NULL),(164730,'GT','Jacaltenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(166371,'GT','Poptún',0,1,'2020-04-17 03:38:40',NULL,NULL),(166378,'GT','Santo Domingo Suchitepéquez',0,1,'2020-04-17 03:38:40',NULL,NULL),(171506,'GT','Champerico',0,1,'2020-04-17 03:38:40',NULL,NULL),(171833,'GT','Sipacapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(174549,'GT','San Pedro La Laguna',0,1,'2020-04-17 03:38:40',NULL,NULL),(175350,'GT','San Antonio Suchitepéquez',0,1,'2020-04-17 03:38:40',NULL,NULL),(176383,'GT','Cubulco',0,1,'2020-04-17 03:38:40',NULL,NULL),(176384,'GT','Santa Elena',0,1,'2020-04-17 03:38:40',NULL,NULL),(178110,'GT','San Juan',0,1,'2020-04-17 03:38:40',NULL,NULL),(181065,'GT','La Democracia',0,1,'2020-04-17 03:38:40',NULL,NULL),(182375,'GT','Lourdes',0,1,'2020-04-17 03:38:40',NULL,NULL),(182420,'GT','San Antonio Sacatepéquez',0,1,'2020-04-17 03:38:40',NULL,NULL),(183712,'GT','Aguacatán',0,1,'2020-04-17 03:38:40',1,'2020-05-27 01:16:57'),(183713,'GT','Río Hondo',0,1,'2020-04-17 03:38:40',NULL,NULL),(185127,'GT','Santa Rosa',0,1,'2020-04-17 03:38:40',NULL,NULL),(187316,'GT','Tactic',0,1,'2020-04-17 03:38:40',NULL,NULL),(187317,'GT','Tiquisate',0,1,'2020-04-17 03:38:40',NULL,NULL),(189615,'GT','Ayutla',0,1,'2020-04-17 03:38:40',NULL,NULL),(190692,'GT','Antigua',0,1,'2020-04-17 03:38:40',NULL,NULL),(191842,'GT','Florida',0,1,'2020-04-17 03:38:40',NULL,NULL),(194183,'GT','Guazacapán',0,1,'2020-04-17 03:38:40',NULL,NULL),(195121,'GT','Boca Del Monte',0,1,'2020-04-17 03:38:40',NULL,NULL),(196362,'GT','Monjas',0,1,'2020-04-17 03:38:40',NULL,NULL),(196363,'GT','Cuyotenango',0,1,'2020-04-17 03:38:40',NULL,NULL),(197486,'GT','La Esperanza',0,1,'2020-04-17 03:38:40',NULL,NULL),(197487,'GT','Chinique',0,1,'2020-04-17 03:38:40',NULL,NULL),(197502,'GT','Colomba',0,1,'2020-04-17 03:38:40',NULL,NULL),(199584,'GT','Sotzil',0,1,'2020-04-17 03:38:40',NULL,NULL),(199585,'GT','Uspantán',0,1,'2020-04-17 03:38:40',NULL,NULL),(199586,'GT','Playa Grande',0,1,'2020-04-17 03:38:40',NULL,NULL),(199587,'GT','San Sebastián',0,1,'2020-04-17 03:38:40',NULL,NULL),(200411,'GT','Lívingston',0,1,'2020-04-17 03:38:40',NULL,NULL),(201535,'GT','San Pedro',0,1,'2020-04-17 03:38:40',NULL,NULL),(201551,'GT','Xelacán',0,1,'2020-04-17 03:38:40',NULL,NULL),(205627,'GT','Los Mezcales',0,1,'2020-04-17 03:38:40',NULL,NULL),(205631,'GT','Chirrum',0,1,'2020-04-17 03:38:40',NULL,NULL),(207419,'GT','San Martín',0,1,'2020-04-17 03:38:40',NULL,NULL),(207426,'GT','Génova',0,1,'2020-04-17 03:38:40',NULL,NULL),(211454,'GT','San Vicente',0,1,'2020-04-17 03:38:40',NULL,NULL),(213813,'GT','Puerto Santo Tomás De Castilla',0,1,'2020-04-17 03:38:40',NULL,NULL),(213814,'GT','Estanzuela',0,1,'2020-04-17 03:38:40',NULL,NULL),(213815,'GT','Boca Monte',0,1,'2020-04-17 03:38:40',NULL,NULL),(213828,'GT','Amachel',0,1,'2020-04-17 03:38:40',NULL,'2020-04-28 09:13:43'),(215805,'GT','Nueva Santa Rosa',0,1,'2020-04-17 03:38:40',NULL,NULL),(217606,'GT','La Unión',0,1,'2020-04-17 03:38:40',NULL,NULL),(217857,'GT','El Hato',0,1,'2020-04-17 03:38:40',NULL,NULL),(218464,'GT','Tzalamabaj',0,1,'2020-04-17 03:38:40',NULL,NULL),(219628,'GT','Camotán',0,1,'2020-04-17 03:38:40',NULL,NULL),(219669,'GT','Santa Catarina Mita',0,1,'2020-04-17 03:38:40',NULL,NULL),(223191,'GT','Chinautla',0,1,'2020-04-17 03:38:40',NULL,NULL),(225282,'GT','Mixcos',0,1,'2020-04-17 03:38:40',NULL,NULL),(225785,'GT','Santo Tomás La Unión',0,1,'2020-04-17 03:38:40',NULL,NULL),(226042,'GT','San Miguel Sigüilá',0,1,'2020-04-17 03:38:40',NULL,NULL),(226111,'GT','Guacamaya',0,1,'2020-04-17 03:38:40',NULL,NULL),(226856,'GT','Salam',0,1,'2020-04-17 03:38:40',NULL,NULL),(229088,'GT','Zacualpa',0,1,'2020-04-17 03:38:40',NULL,NULL),(229093,'GT','Valencia',0,1,'2020-04-17 03:38:40',NULL,NULL),(229572,'GT','San Raymundo',0,1,'2020-04-17 03:38:40',NULL,NULL),(231901,'GT','Manzanillo',0,1,'2020-04-17 03:38:40',NULL,NULL),(234425,'GT','Pajapita',0,1,'2020-04-17 03:38:40',NULL,NULL),(242671,'GT','San Juan Chamelco',0,1,'2020-04-17 03:38:40',NULL,NULL),(242691,'GT','Vista Hermosa',0,1,'2020-04-17 03:38:40',NULL,NULL),(243865,'GT','Nuevo Pajonal',0,1,'2020-04-17 03:38:40',NULL,NULL),(244828,'GT','Ipala',0,1,'2020-04-17 03:38:40',NULL,NULL),(246894,'GT','Las Victorias',0,1,'2020-04-17 03:38:40',NULL,NULL),(249311,'GT','San Luis Jilotepeque',0,1,'2020-04-17 03:38:40',NULL,NULL),(250684,'GT','San Miguel Petapa',0,1,'2020-04-17 03:38:40',NULL,NULL),(251610,'GT','Santa Lucía',0,1,'2020-04-17 03:38:40',NULL,NULL),(251851,'GT','Carchá',0,1,'2020-04-17 03:38:40',NULL,NULL),(251918,'GT','San Lucas',0,1,'2020-04-17 03:38:40',NULL,NULL),(252477,'GT','El Chaparrón',0,1,'2020-04-17 03:38:40',NULL,NULL),(253812,'GT','San Juan Ostuncalco',0,1,'2020-04-17 03:38:40',NULL,NULL),(253825,'GT','San Andrés Sajcabajá',0,1,'2020-04-17 03:38:40',NULL,NULL),(253932,'GT','El Rodeo',0,1,'2020-04-17 03:38:40',NULL,NULL),(255237,'GT','Santa Cruz El Chol',0,1,'2020-04-17 03:38:40',NULL,NULL),(256321,'GT','Atlántida',0,1,'2020-04-17 03:38:40',NULL,NULL),(258620,'GT','Ixpaco',0,1,'2020-04-17 03:38:40',NULL,NULL),(259613,'GT','Santa Cruz',0,1,'2020-04-17 03:38:40',NULL,NULL),(261362,'GT','Catarina',0,1,'2020-04-17 03:38:40',NULL,NULL),(261780,'GT','Olintepeque',0,1,'2020-04-17 03:38:40',NULL,NULL),(264628,'GT','Cambote',0,1,'2020-04-17 03:38:40',NULL,NULL),(266581,'GT','Chiantla',0,1,'2020-04-17 03:38:40',NULL,NULL),(268354,'GT','Los Ángeles',0,1,'2020-04-17 03:38:40',NULL,NULL),(269413,'US','Resto de US',0,1,'2020-05-01 23:31:37',NULL,NULL);
/*!40000 ALTER TABLE `cla_ciudades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cla_paises`
--

DROP TABLE IF EXISTS `cla_paises`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cla_paises` (
  `pais` char(2) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  `user_add` int(11) NOT NULL DEFAULT '1',
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`pais`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cla_paises`
--

LOCK TABLES `cla_paises` WRITE;
/*!40000 ALTER TABLE `cla_paises` DISABLE KEYS */;
INSERT INTO `cla_paises` VALUES ('GT','Guatemala',0,1,'2020-04-17 03:21:58',NULL,NULL),('US','United States',0,1,'2020-04-17 03:21:58',1,'2020-04-22 11:20:46');
/*!40000 ALTER TABLE `cla_paises` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cla_productos`
--

DROP TABLE IF EXISTS `cla_productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cla_productos` (
  `producto` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_producto` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `descripcion` text,
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`producto`),
  KEY `fk_cla_producto_cla_tipo_producto1_idx` (`tipo_producto`),
  CONSTRAINT `fk_cla_producto_cla_tipo_producto1` FOREIGN KEY (`tipo_producto`) REFERENCES `cla_tipo_producto` (`tipo_producto`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cla_productos`
--

LOCK TABLES `cla_productos` WRITE;
/*!40000 ALTER TABLE `cla_productos` DISABLE KEYS */;
INSERT INTO `cla_productos` VALUES (1,1,'Blister Pastillas','Cualquier tipo de medicina que sea blister o pastilla suelta que no venga en caja propia.',1,'2020-04-22 04:41:08',1,'2020-05-27 01:15:47',0),(2,3,'Laptop','',1,'2020-05-27 01:58:05',NULL,NULL,0),(3,3,'Celulares','',1,'2020-05-27 01:58:14',NULL,NULL,0),(4,1,'Jarabe','',1,'2021-02-04 01:25:17',NULL,NULL,0),(5,4,'Todo tipo','',1,'2021-02-04 01:34:28',1,'2021-02-04 01:36:15',0),(6,4,'Almohadas','',1,'2021-02-04 01:34:38',1,'2021-05-19 02:59:12',0),(7,4,'Cuadros','',1,'2021-02-04 01:34:45',1,'2021-05-19 02:59:20',0),(8,2,'Pan','',1,'2021-05-19 23:34:24',NULL,NULL,0),(9,5,'Locion','',1,'2021-05-19 23:37:36',NULL,NULL,0),(10,5,'Crema','',1,'2021-05-19 23:37:44',NULL,NULL,0);
/*!40000 ALTER TABLE `cla_productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cla_tarifas`
--

DROP TABLE IF EXISTS `cla_tarifas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cla_tarifas` (
  `tarifa` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_producto` int(11) NOT NULL,
  `producto` int(11) DEFAULT NULL,
  `pais` char(2) NOT NULL,
  `ciudad` int(11) DEFAULT NULL,
  `monto` decimal(4,2) NOT NULL,
  `descripcion` varchar(45) DEFAULT NULL,
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`tarifa`),
  KEY `fk_tarifa_pais_idx` (`pais`),
  KEY `fk_tarifa_ciudad1_idx` (`ciudad`),
  KEY `fk_tarifa_tipo_producto1_idx` (`tipo_producto`),
  KEY `index_producto_destino` (`producto`,`ciudad`),
  CONSTRAINT `fk_tarifa_ciudad1` FOREIGN KEY (`ciudad`) REFERENCES `cla_ciudades` (`ciudad`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_tarifa_pais1` FOREIGN KEY (`pais`) REFERENCES `cla_paises` (`pais`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_tarifa_producto_destino_cla_producto1` FOREIGN KEY (`producto`) REFERENCES `cla_productos` (`producto`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_tarifa_tipo_producto1` FOREIGN KEY (`tipo_producto`) REFERENCES `cla_tipo_producto` (`tipo_producto`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cla_tarifas`
--

LOCK TABLES `cla_tarifas` WRITE;
/*!40000 ALTER TABLE `cla_tarifas` DISABLE KEYS */;
INSERT INTO `cla_tarifas` VALUES (1,1,1,'US',269413,5.00,'Blister de pastillas de todo tipo.',1,'2020-05-02 01:14:28',1,'2020-05-02 09:14:28',0),(4,1,1,'US',440,10.00,'Blister de pastillas de todo tipo.',1,'2020-05-27 01:26:52',1,'2020-05-27 01:26:52',0),(5,3,2,'US',269413,25.00,'Todo tipo de laptop',1,'2020-07-13 22:07:30',NULL,NULL,0),(6,3,3,'US',440,15.00,'Celulares de todo tipo',1,'2020-09-07 01:37:08',NULL,NULL,0),(7,1,4,'US',440,15.00,'15 dolares la libra',1,'2021-02-04 01:26:27',NULL,NULL,0),(8,4,5,'US',440,7.00,'Caja decorada',1,'2021-02-04 01:35:24',NULL,NULL,0),(9,4,6,'US',269413,8.00,'todo tipo de almohada',1,'2021-05-19 02:59:47',NULL,NULL,0),(10,4,6,'US',440,6.00,'todo tipo de almohadas',1,'2021-05-19 03:00:26',1,'2021-05-19 03:00:26',0),(11,5,9,'US',440,10.00,'no aplica',1,'2021-05-19 23:38:31',NULL,NULL,0),(12,5,10,'US',440,7.00,'producto no inflamable',1,'2021-05-19 23:39:31',NULL,NULL,0);
/*!40000 ALTER TABLE `cla_tarifas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cla_tipo_asociado`
--

DROP TABLE IF EXISTS `cla_tipo_asociado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cla_tipo_asociado` (
  `tipo_asociado` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) NOT NULL,
  `descripcion` text,
  `porcentaje_ventas` decimal(7,2) NOT NULL,
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`tipo_asociado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cla_tipo_asociado`
--

LOCK TABLES `cla_tipo_asociado` WRITE;
/*!40000 ALTER TABLE `cla_tipo_asociado` DISABLE KEYS */;
/*!40000 ALTER TABLE `cla_tipo_asociado` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cla_tipo_cambio`
--

DROP TABLE IF EXISTS `cla_tipo_cambio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cla_tipo_cambio` (
  `tipo_cambio` int(11) NOT NULL AUTO_INCREMENT,
  `fecha_cambio` date NOT NULL,
  `cambio` decimal(7,4) NOT NULL,
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `comentario` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`tipo_cambio`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cla_tipo_cambio`
--

LOCK TABLES `cla_tipo_cambio` WRITE;
/*!40000 ALTER TABLE `cla_tipo_cambio` DISABLE KEYS */;
INSERT INTO `cla_tipo_cambio` VALUES (1,'2020-05-04',7.0000,1,'2020-05-05 17:40:43',NULL),(2,'2020-05-05',7.8500,1,'2020-05-05 21:08:15',NULL),(6,'2020-05-05',7.9500,1,'2020-05-05 21:11:38',NULL),(7,'2020-05-05',8.1000,1,'2020-05-05 21:12:45',NULL),(8,'2020-05-05',7.9800,1,'2020-05-05 21:14:24',NULL),(22,'2020-05-18',7.6993,1,'2020-05-19 01:15:25','{\"VarDolar\":{\"fecha\":\"18\\/05\\/2020\",\"referencia\":\"7.69932\"}}'),(26,'2020-05-19',7.6944,1,'2020-05-19 16:02:48','{\"VarDolar\":{\"fecha\":\"19\\/05\\/2020\",\"referencia\":\"7.69441\"}}'),(27,'2020-05-20',7.6955,1,'2020-05-20 20:15:24','{\"VarDolar\":{\"fecha\":\"20\\/05\\/2020\",\"referencia\":\"7.69551\"}}'),(28,'2020-05-25',7.6935,1,'2020-05-25 14:55:31','{\"VarDolar\":{\"fecha\":\"25\\/05\\/2020\",\"referencia\":\"7.69347\"}}'),(29,'2020-06-03',7.6857,1,'2020-06-03 23:27:45','{\"VarDolar\":{\"fecha\":\"03\\/06\\/2020\",\"referencia\":\"7.68571\"}}'),(30,'2020-06-08',7.6883,1,'2020-06-08 23:45:20','{\"VarDolar\":{\"fecha\":\"08\\/06\\/2020\",\"referencia\":\"7.68829\"}}'),(31,'2020-07-13',7.6930,1,'2020-07-13 21:28:55','{\"VarDolar\":{\"fecha\":\"13\\/07\\/2020\",\"referencia\":\"7.69296\"}}'),(32,'2020-07-19',7.6899,1,'2020-07-20 00:25:41','{\"VarDolar\":{\"fecha\":\"19\\/07\\/2020\",\"referencia\":\"7.68992\"}}'),(33,'2020-08-03',7.7089,1,'2020-08-03 15:29:54','{\"VarDolar\":{\"fecha\":\"03\\/08\\/2020\",\"referencia\":\"7.70888\"}}'),(34,'2020-08-07',7.7007,1,'2020-08-07 17:49:51','{\"VarDolar\":{\"fecha\":\"07\\/08\\/2020\",\"referencia\":\"7.7007\"}}'),(35,'2020-08-20',7.7000,1,'2020-08-21 04:07:24','{\"VarDolar\":{\"fecha\":\"20\\/08\\/2020\",\"referencia\":\"7.69998\"}}'),(36,'2020-08-31',7.7299,1,'2020-08-31 21:14:49','{\"VarDolar\":{\"fecha\":\"31\\/08\\/2020\",\"referencia\":\"7.72991\"}}'),(37,'2020-09-06',7.7349,1,'2020-09-07 01:28:22','{\"VarDolar\":{\"fecha\":\"06\\/09\\/2020\",\"referencia\":\"7.7349\"}}'),(38,'2020-09-30',7.7860,1,'2020-09-30 18:47:00','{\"VarDolar\":{\"fecha\":\"30\\/09\\/2020\",\"referencia\":\"7.78602\"}}'),(39,'2020-10-01',7.7838,1,'2020-10-01 22:44:27','{\"VarDolar\":{\"fecha\":\"01\\/10\\/2020\",\"referencia\":\"7.78375\"}}'),(40,'2020-10-06',7.7785,1,'2020-10-06 16:42:05','{\"VarDolar\":{\"fecha\":\"06\\/10\\/2020\",\"referencia\":\"7.77848\"}}'),(41,'2020-10-11',7.7751,1,'2020-10-11 23:34:30','{\"VarDolar\":{\"fecha\":\"11\\/10\\/2020\",\"referencia\":\"7.77514\"}}'),(42,'2020-10-15',7.7795,1,'2020-10-16 02:19:21','{\"VarDolar\":{\"fecha\":\"15\\/10\\/2020\",\"referencia\":\"7.7795\"}}'),(43,'2020-10-15',7.7823,1,'2020-10-16 00:53:52','{\"VarDolar\":{\"fecha\":\"16\\/10\\/2020\",\"referencia\":\"7.78231\"}}'),(44,'2020-10-16',7.7823,1,'2020-10-17 01:58:14','{\"VarDolar\":{\"fecha\":\"16\\/10\\/2020\",\"referencia\":\"7.78231\"}}'),(45,'2020-10-19',7.7836,1,'2020-10-19 22:08:53','{\"VarDolar\":{\"fecha\":\"19\\/10\\/2020\",\"referencia\":\"7.78355\"}}'),(46,'2020-10-22',7.7805,1,'2020-10-22 15:58:00','{\"VarDolar\":{\"fecha\":\"22\\/10\\/2020\",\"referencia\":\"7.78046\"}}'),(47,'2020-10-29',7.7917,1,'2020-10-29 22:34:39','{\"VarDolar\":{\"fecha\":\"29\\/10\\/2020\",\"referencia\":\"7.79165\"}}'),(48,'2021-02-03',7.7786,1,'2021-02-04 01:17:57','{\"VarDolar\":{\"fecha\":\"03\\/02\\/2021\",\"referencia\":\"7.77857\"}}'),(49,'2021-02-09',7.7629,1,'2021-02-10 00:11:10','{\"VarDolar\":{\"fecha\":\"09\\/02\\/2021\",\"referencia\":\"7.76291\"}}'),(50,'2021-02-10',7.7587,1,'2021-02-11 00:47:36','{\"VarDolar\":{\"fecha\":\"10\\/02\\/2021\",\"referencia\":\"7.75873\"}}'),(51,'2021-02-17',7.7419,1,'2021-02-18 01:40:02','{\"VarDolar\":{\"fecha\":\"17\\/02\\/2021\",\"referencia\":\"7.74185\"}}'),(52,'2021-02-18',7.7370,1,'2021-02-19 01:40:33','{\"VarDolar\":{\"fecha\":\"18\\/02\\/2021\",\"referencia\":\"7.73698\"}}'),(53,'2021-04-04',7.7150,1,'2021-04-04 23:07:51','{\"VarDolar\":{\"fecha\":\"04\\/04\\/2021\",\"referencia\":\"7.71498\"}}'),(54,'2021-04-14',7.7179,1,'2021-04-15 01:03:48','{\"VarDolar\":{\"fecha\":\"14\\/04\\/2021\",\"referencia\":\"7.71791\"}}'),(55,'2021-04-19',7.7122,1,'2021-04-20 01:29:01','{\"VarDolar\":{\"fecha\":\"19\\/04\\/2021\",\"referencia\":\"7.71216\"}}'),(56,'2021-04-20',7.7110,1,'2021-04-21 01:50:57','{\"VarDolar\":{\"fecha\":\"20\\/04\\/2021\",\"referencia\":\"7.71103\"}}'),(57,'2021-04-23',7.7146,1,'2021-04-24 01:26:31','{\"VarDolar\":{\"fecha\":\"23\\/04\\/2021\",\"referencia\":\"7.71463\"}}'),(58,'2021-04-27',7.7117,1,'2021-04-27 23:23:32','{\"VarDolar\":{\"fecha\":\"27\\/04\\/2021\",\"referencia\":\"7.71167\"}}'),(59,'2021-04-28',7.7193,1,'2021-04-29 02:19:25','{\"VarDolar\":{\"fecha\":\"28\\/04\\/2021\",\"referencia\":\"7.71934\"}}'),(60,'2021-05-03',7.7181,1,'2021-05-03 20:45:24','{\"VarDolar\":{\"fecha\":\"03\\/05\\/2021\",\"referencia\":\"7.71812\"}}'),(61,'2021-05-04',7.7134,1,'2021-05-05 03:20:27','{\"VarDolar\":{\"fecha\":\"04\\/05\\/2021\",\"referencia\":\"7.71336\"}}'),(62,'2021-05-05',7.7129,1,'2021-05-06 02:40:44','{\"VarDolar\":{\"fecha\":\"05\\/05\\/2021\",\"referencia\":\"7.71288\"}}'),(63,'2021-05-17',7.7092,1,'2021-05-17 16:30:20','{\"VarDolar\":{\"fecha\":\"17\\/05\\/2021\",\"referencia\":\"7.70923\"}}'),(64,'2021-05-17',7.7092,1,'2021-05-17 16:30:20','{\"VarDolar\":{\"fecha\":\"18\\/05\\/2021\",\"referencia\":\"7.7092\"}}'),(65,'2021-05-18',7.7092,1,'2021-05-19 02:56:38','{\"VarDolar\":{\"fecha\":\"18\\/05\\/2021\",\"referencia\":\"7.7092\"}}'),(66,'2021-05-21',7.7182,1,'2021-05-21 16:05:20','{\"VarDolar\":{\"fecha\":\"21\\/05\\/2021\",\"referencia\":\"7.71822\"}}'),(67,'2021-05-27',7.7219,1,'2021-05-27 17:29:26','{\"VarDolar\":{\"fecha\":\"27\\/05\\/2021\",\"referencia\":\"7.7219\"}}'),(68,'2021-05-31',7.7212,1,'2021-05-31 16:34:56','{\"VarDolar\":{\"fecha\":\"31\\/05\\/2021\",\"referencia\":\"7.72117\"}}'),(69,'2021-07-15',7.7434,1,'2021-07-15 22:55:16','{\"VarDolar\":{\"fecha\":\"15\\/07\\/2021\",\"referencia\":\"7.74341\"}}'),(70,'2021-08-05',7.7477,1,'2021-08-05 21:47:52','{\"VarDolar\":{\"fecha\":\"05\\/08\\/2021\",\"referencia\":\"7.74765\"}}'),(71,'2021-08-07',7.7482,1,'2021-08-07 20:02:49','{\"VarDolar\":{\"fecha\":\"07\\/08\\/2021\",\"referencia\":\"7.74821\"}}'),(72,'2021-08-13',7.7380,1,'2021-08-14 00:04:38','{\"VarDolar\":{\"fecha\":\"13\\/08\\/2021\",\"referencia\":\"7.73802\"}}'),(73,'2021-08-16',7.7380,1,'2021-08-16 18:09:04','{\"VarDolar\":{\"fecha\":\"16\\/08\\/2021\",\"referencia\":\"7.73802\"}}'),(74,'2021-09-13',7.7291,1,'2021-09-14 01:16:56','{\"VarDolar\":{\"fecha\":\"13\\/09\\/2021\",\"referencia\":\"7.72909\"}}'),(75,'2021-10-20',7.7276,1,'2021-10-20 21:15:23','{\"VarDolar\":{\"fecha\":\"20\\/10\\/2021\",\"referencia\":\"7.72756\"}}'),(76,'2023-12-29',7.8270,1,'2023-12-29 18:15:24','{\"VarDolar\":{\"fecha\":\"29\\/12\\/2023\",\"referencia\":\"7.82702\"}}');
/*!40000 ALTER TABLE `cla_tipo_cambio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cla_tipo_producto`
--

DROP TABLE IF EXISTS `cla_tipo_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cla_tipo_producto` (
  `tipo_producto` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) NOT NULL,
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`tipo_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cla_tipo_producto`
--

LOCK TABLES `cla_tipo_producto` WRITE;
/*!40000 ALTER TABLE `cla_tipo_producto` DISABLE KEYS */;
INSERT INTO `cla_tipo_producto` VALUES (1,'Medicamentos',1,'2020-04-17 03:21:58',NULL,NULL,0),(2,'Productos perecederos',1,'2020-04-17 03:22:29',1,'2020-04-22 10:32:05',0),(3,'Electronicos',1,'2020-05-27 01:54:38',NULL,NULL,0),(4,'Manualidades',1,'2021-02-04 01:34:14',NULL,NULL,0),(5,'Productos de Belleza',1,'2021-05-19 23:37:18',NULL,NULL,0);
/*!40000 ALTER TABLE `cla_tipo_producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `neg_cliente`
--

DROP TABLE IF EXISTS `neg_cliente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `neg_cliente` (
  `cliente` int(11) NOT NULL AUTO_INCREMENT,
  `cui` varchar(15) DEFAULT NULL,
  `nombres` varchar(45) NOT NULL,
  `apellidos` varchar(45) NOT NULL,
  `correo` varchar(45) DEFAULT NULL,
  `telefono` varchar(18) DEFAULT NULL,
  `pais` char(2) NOT NULL,
  `ciudad` int(11) NOT NULL,
  `direccion1` varchar(150) NOT NULL,
  `direccion2` varchar(100) DEFAULT NULL,
  `direccion3` varchar(80) DEFAULT NULL,
  `telefono2` varchar(18) DEFAULT NULL,
  `telefono3` varchar(18) DEFAULT NULL,
  `codigo_postal` varchar(8) DEFAULT NULL,
  `nit` varchar(15) DEFAULT NULL,
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`cliente`),
  KEY `nombres` (`nombres`,`apellidos`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neg_cliente`
--

LOCK TABLES `neg_cliente` WRITE;
/*!40000 ALTER TABLE `neg_cliente` DISABLE KEYS */;
INSERT INTO `neg_cliente` VALUES (1,'1835766082201','Walter Anibal','Cordova Zeceña','wcordova007@gmail.com','50136787','GT',127732,'Barrio 5 calles, El Progreso','22 Calle 13,  Parque 11, zona 11, Ciudad de Guatemala.',NULL,NULL,NULL,'01011','61172626',1,'2021-08-17 01:10:51',1,'2021-08-17 01:10:51',0),(2,'612','A','Lopez','chrys.lopezr@gmail.com','01800293404','US',440,'Virginia','Alexandría, USA',NULL,NULL,NULL,NULL,NULL,1,'2020-10-22 17:38:51',1,'2020-10-22 17:38:51',0),(3,NULL,'Roxana','Escobar','roxyescobar@gmail.com',NULL,'GT',127732,'El progreso ','Ciudad de guatemala',NULL,NULL,NULL,'011101',NULL,1,'2020-05-27 01:37:16',NULL,NULL,0),(4,NULL,'Jose','Adilio','',NULL,'US',269413,'Virginia',NULL,NULL,NULL,NULL,NULL,NULL,1,'2020-05-27 01:36:07',NULL,NULL,0),(5,NULL,'Edna Malu','Zeceña Ramirez','edna.zecena@gmail.com','30345177','GT',127732,'El progreso jutiapa',NULL,NULL,NULL,NULL,NULL,'9886257',1,'2020-10-22 17:38:51',1,'2020-10-22 17:38:51',0),(6,NULL,'Suly ','Ramirez',NULL,'1800329012','US',440,'Virginia',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-08-17 01:10:51',1,'2021-08-17 01:10:51',0),(7,NULL,'Gerson David','Montufar Zeceña','gerson.montufar@gmail.com','30355013','GT',104300,'Ciudad',NULL,NULL,NULL,NULL,'10090',NULL,1,'2021-05-06 03:05:36',1,'2021-05-06 03:05:21',0),(8,NULL,'Amy ','Lopez','amy.lopez@gmail.com','0801902329402','US',269413,'Virginia',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-05-31 16:39:23',1,'2021-05-31 16:39:23',0),(9,NULL,'Lessen Eli','Montufar Zeceña','','78435275','GT',104300,'Ciudad',NULL,NULL,NULL,NULL,NULL,NULL,1,'2020-10-01 23:13:28',NULL,NULL,0),(10,NULL,'Samuel ','Ramirez',NULL,'1','US',269413,'Virginia',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-02-10 01:02:13',1,'2021-02-10 01:02:13',0),(11,NULL,'Blanca Roxana','Escobar Contreras',NULL,'57655013','GT',7302,'Ciudad',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-05-19 22:26:35',1,'2021-05-19 22:26:35',0),(12,NULL,'Omar','Escobar',NULL,'0','US',440,'Miami',NULL,NULL,NULL,NULL,NULL,NULL,1,'2020-10-22 18:07:55',1,'2020-10-22 18:07:55',0),(13,NULL,'Sergio','Gomez','segio@gmail.com','78390909','GT',143920,'El Progreso',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-02-04 01:37:26',1,'2021-02-04 01:37:26',0),(14,NULL,'Anadby ','Carrillo','anadby@gmail.com','1920302030000','US',440,'Ciudad',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-08-17 00:46:05',1,'2021-08-17 00:46:05',0),(15,NULL,'Juan','Perez',NULL,'78439439','GT',7302,'Ciudad',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-02-10 01:24:46',1,'2021-02-10 01:24:46',0),(16,NULL,'Mynor','Ramirez','','24300430001232','US',440,'Miami',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-02-10 01:12:19',NULL,NULL,0),(17,NULL,'Fabio','Vargas Loza',NULL,'28393943033','US',440,'Maami',NULL,NULL,NULL,NULL,NULL,NULL,0,'2021-02-10 01:24:46',1,'2021-02-10 01:24:46',0),(18,NULL,'Felipe','Castro',NULL,'27843943','GT',7302,'Ciudad',NULL,NULL,NULL,NULL,NULL,NULL,0,'2021-05-19 23:40:00',1,'2021-05-19 23:40:00',0),(19,NULL,'Melissa','Vargas',NULL,'2392493403','US',440,'Miami florida',NULL,NULL,NULL,NULL,NULL,NULL,0,'2021-02-10 01:27:17',1,'2021-02-10 01:27:17',0),(20,NULL,'Hilcia Maribel','Dominguez Guerra','','78943900','GT',7302,'Guatemala',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-05-19 03:01:57',NULL,NULL,0),(21,NULL,'Anibal Ezequiel','Ramirez Ramos','','78943900','US',440,'Ciudad',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-05-19 03:01:57',NULL,NULL,0),(22,NULL,'Douglas','Ramirez',NULL,'011','US',269413,'Ciudad',NULL,NULL,NULL,NULL,NULL,NULL,0,'2021-05-19 22:26:35',1,'2021-05-19 22:26:35',0),(23,NULL,'Wilson ','Vicente',NULL,'3365265561','US',269413,'Miami',NULL,NULL,NULL,NULL,NULL,NULL,0,'2021-08-14 00:08:32',1,'2021-08-14 00:08:31',0),(24,NULL,'Edgar Oswaldo','Martinez Salguero',NULL,'784566121','GT',7302,'El Progreso Jutiapa',NULL,NULL,NULL,NULL,NULL,NULL,0,'2021-08-17 00:46:05',1,'2021-08-17 00:46:05',0),(25,NULL,'Jenner Ernesto','Perez Regalado',NULL,'30548505','GT',7302,'Zona 18, barrio al libertad',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-08-17 00:48:22',1,'2021-08-17 00:48:22',0),(26,NULL,'Carlos Anibal','Cerna Salguero',NULL,'454588502','US',269413,'Arlinton Virginia del Oeste',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-08-17 00:48:22',1,'2021-08-17 00:48:22',0),(27,NULL,'Wilbert Adrian','Gonzales Ramirez',NULL,'78459551','GT',7302,'Ciudad',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-10-20 21:25:36',1,'2021-10-20 21:25:36',0),(28,NULL,'Carlos ','Martinez Gonzales',NULL,'5035815154','US',269413,'Miami Florida',NULL,NULL,NULL,NULL,NULL,NULL,1,'2021-10-20 21:25:36',1,'2021-10-20 21:25:36',0);
/*!40000 ALTER TABLE `neg_cliente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `neg_cliente_tel`
--

DROP TABLE IF EXISTS `neg_cliente_tel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `neg_cliente_tel` (
  `tel` int(11) NOT NULL AUTO_INCREMENT,
  `cliente` int(11) NOT NULL,
  `tipo_tel` int(11) NOT NULL COMMENT '1-movil\n2-casa\n3-oficina\n4-otro',
  `codigo` varchar(5) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  `inactivo` int(11) NOT NULL,
  PRIMARY KEY (`tel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neg_cliente_tel`
--

LOCK TABLES `neg_cliente_tel` WRITE;
/*!40000 ALTER TABLE `neg_cliente_tel` DISABLE KEYS */;
/*!40000 ALTER TABLE `neg_cliente_tel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `neg_consolidado`
--

DROP TABLE IF EXISTS `neg_consolidado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `neg_consolidado` (
  `consolidado` int(11) NOT NULL AUTO_INCREMENT,
  `anio` int(11) NOT NULL,
  `no_referencia` varchar(45) DEFAULT NULL,
  `cantidad_guias` int(11) NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `observaciones` text,
  `embarque` int(11) DEFAULT NULL,
  `estado` int(11) NOT NULL DEFAULT '0' COMMENT '0 iniciado\n1 enviado/en ruta\n2 recibido\n9 cerrado',
  PRIMARY KEY (`consolidado`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neg_consolidado`
--

LOCK TABLES `neg_consolidado` WRITE;
/*!40000 ALTER TABLE `neg_consolidado` DISABLE KEYS */;
INSERT INTO `neg_consolidado` VALUES (16,2021,'GT-2021-40-CO-16',2,1,'2021-08-17 00:13:21','Esta es una prueba',6,9),(17,2021,'GT-2021-41-CO-17',1,1,'2021-08-17 01:19:30','Segundo consolidado de esta semana',6,9);
/*!40000 ALTER TABLE `neg_consolidado` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `neg_consolidado_orden`
--

DROP TABLE IF EXISTS `neg_consolidado_orden`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `neg_consolidado_orden` (
  `consolidado` int(11) NOT NULL,
  `orden` int(11) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user` int(11) NOT NULL,
  `guia_madre` int(11) NOT NULL DEFAULT '0',
  `desconsolidado` int(11) NOT NULL DEFAULT '0' COMMENT 'Guia desconsolidada',
  PRIMARY KEY (`consolidado`,`orden`),
  KEY `fk_consolidado_neg_orden1_idx` (`orden`),
  CONSTRAINT `fk_consolidado_neg_consolidado1` FOREIGN KEY (`consolidado`) REFERENCES `neg_consolidado` (`consolidado`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_consolidado_neg_orden1` FOREIGN KEY (`orden`) REFERENCES `neg_orden` (`orden`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neg_consolidado_orden`
--

LOCK TABLES `neg_consolidado_orden` WRITE;
/*!40000 ALTER TABLE `neg_consolidado_orden` DISABLE KEYS */;
INSERT INTO `neg_consolidado_orden` VALUES (16,40,'2021-08-17 01:18:12',0,1,1),(16,42,'2021-08-17 01:18:15',0,0,1),(17,41,'2021-08-17 01:19:47',0,1,1);
/*!40000 ALTER TABLE `neg_consolidado_orden` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `selesteexdb`.`neg_consolidado_orden_AFTER_INSERT` AFTER INSERT ON `neg_consolidado_orden` FOR EACH ROW
BEGIN

UPDATE neg_consolidado
	SET cantidad_guias = (SELECT count(orden) FROM neg_consolidado_orden WHERE consolidado = NEW.consolidado)
		WHERE consolidado = new.consolidado;
        
UPDATE neg_orden
	SET estado = 11
		WHERE orden = new.orden;

END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `selesteexdb`.`neg_consolidado_orden_AFTER_DELETE` AFTER DELETE ON `neg_consolidado_orden` FOR EACH ROW
BEGIN
UPDATE neg_consolidado
	SET cantidad_guias = (SELECT count(orden) FROM neg_consolidado_orden WHERE consolidado = OLD.consolidado)
		WHERE consolidado = OLD.consolidado;
        
UPDATE neg_orden
	SET estado = 1
		WHERE orden = OLD.orden;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `neg_detalle_orden`
--

DROP TABLE IF EXISTS `neg_detalle_orden`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `neg_detalle_orden` (
  `detalle` int(11) NOT NULL AUTO_INCREMENT,
  `orden` int(11) NOT NULL,
  `tipo_producto` int(11) NOT NULL,
  `producto` int(11) NOT NULL,
  `moneda_tarifa` int(11) DEFAULT NULL,
  `tarifa` decimal(7,2) NOT NULL,
  `moneda` int(11) DEFAULT NULL COMMENT '0 - Dolar\n1- Quetzal',
  `valor_declarado` decimal(7,2) DEFAULT NULL,
  `largo` decimal(5,2) DEFAULT NULL,
  `ancho` decimal(5,2) DEFAULT NULL,
  `alto` decimal(5,2) DEFAULT NULL,
  `unidad_medida` char(2) DEFAULT NULL,
  `peso_volumetrico` decimal(5,2) DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `unidad_peso` char(2) DEFAULT NULL,
  `descripcion` text,
  `medida_peso_volumetrico` char(2) DEFAULT NULL,
  `cambio` decimal(7,2) DEFAULT NULL,
  `envios_domesticos` decimal(7,2) NOT NULL DEFAULT '0.00' COMMENT 'Cargos por otros envios en USA',
  PRIMARY KEY (`detalle`),
  KEY `fk_neg_detalle_orden_cla_producto1_idx` (`producto`),
  KEY `fk_neg_detalle_orden_neg_orden1_idx` (`orden`),
  KEY `fk_neg_detalle_orden_tipo_producto1_idx` (`tipo_producto`),
  CONSTRAINT `fk_neg_detalle_orden_cla_producto1` FOREIGN KEY (`producto`) REFERENCES `cla_productos` (`producto`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_neg_detalle_orden_neg_orden1` FOREIGN KEY (`orden`) REFERENCES `neg_orden` (`orden`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_neg_detalle_orden_tipo_producto1` FOREIGN KEY (`tipo_producto`) REFERENCES `cla_tipo_producto` (`tipo_producto`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neg_detalle_orden`
--

LOCK TABLES `neg_detalle_orden` WRITE;
/*!40000 ALTER TABLE `neg_detalle_orden` DISABLE KEYS */;
INSERT INTO `neg_detalle_orden` VALUES (81,40,1,4,0,15.00,0,200.00,10.00,10.00,14.00,'in',11.00,4.00,'lb','Jarabe para la toz de colombia','lb',7.74,20.00),(82,40,4,5,0,7.00,0,12.00,2.00,5.00,7.00,'in',1.00,3.00,'lb','Almohadas','lb',7.74,15.00),(83,40,4,5,0,7.00,0,240.00,12.00,12.00,8.00,'in',9.00,5.00,'lb','Pintura de Isabel l','lb',7.74,15.00),(84,41,4,7,0,9.00,0,800.00,5.00,8.00,7.00,'in',3.00,4.00,'lb','Cuadro de la divina comedia','lb',7.74,50.00),(85,42,3,3,0,14.00,0,500.00,6.00,7.00,7.00,'in',3.00,2.00,'lb','Telefono samsumg galaxy S3 para devolución\r\nChip tigo','lb',7.74,5.00),(86,42,3,3,0,14.00,0,400.00,4.00,5.00,8.00,'in',2.00,1.00,'lb','Iphone XS\r\nColor rosa','lb',7.74,5.00),(87,43,4,6,0,15.00,0,120.00,5.00,7.00,8.00,'in',3.00,2.00,'lb','Esta es una prueba de dominio','lb',7.73,5.00),(88,43,4,6,0,5.00,0,100.00,5.00,5.00,5.00,'in',1.00,4.00,'lb','Almohada de michael jordan.\r\nEsta es una prueba de espacio.\r\n    -  Se agrega a \r\n   - Se agraga b\r\n- Se agraga b\r\n- Se agraga b\r\n- Se agraga b\r\n- Se agraga b\r\n- Se agraga b\r\n- Se agraga b\r\n- Se agraga b','lb',7.73,5.00);
/*!40000 ALTER TABLE `neg_detalle_orden` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `neg_embarque`
--

DROP TABLE IF EXISTS `neg_embarque`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `neg_embarque` (
  `embarque` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` text,
  `estado` int(11) NOT NULL DEFAULT '0' COMMENT '0- Iniciado\\n1- Cerrado',
  `user_add` int(11) NOT NULL DEFAULT '1',
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`embarque`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neg_embarque`
--

LOCK TABLES `neg_embarque` WRITE;
/*!40000 ALTER TABLE `neg_embarque` DISABLE KEYS */;
INSERT INTO `neg_embarque` VALUES (6,'Prueba de embarque',0,1,'2021-08-16 19:38:49',NULL,NULL);
/*!40000 ALTER TABLE `neg_embarque` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `neg_fletes`
--

DROP TABLE IF EXISTS `neg_fletes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `neg_fletes` (
  `flete` int(11) NOT NULL AUTO_INCREMENT,
  `embarque` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `user` int(11) NOT NULL DEFAULT '1',
  `fecha_creado` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`flete`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neg_fletes`
--

LOCK TABLES `neg_fletes` WRITE;
/*!40000 ALTER TABLE `neg_fletes` DISABLE KEYS */;
/*!40000 ALTER TABLE `neg_fletes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `neg_orden`
--

DROP TABLE IF EXISTS `neg_orden`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `neg_orden` (
  `orden` int(11) NOT NULL AUTO_INCREMENT,
  `anio` int(11) NOT NULL,
  `origen` char(2) DEFAULT NULL,
  `ciudad_origen` int(11) DEFAULT NULL,
  `destino` char(2) DEFAULT NULL,
  `ciudad_destino` int(11) DEFAULT NULL,
  `cliente_origen` int(11) DEFAULT NULL,
  `cliente_destino` int(11) DEFAULT NULL,
  `cobro_origen_destino` int(11) NOT NULL DEFAULT '0',
  `fecha_creado` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` int(11) unsigned zerofill NOT NULL DEFAULT '00000000000' COMMENT 'Podrá nacer con estado 0 como una oportunidad de orden/oportunidad de negocio\\n0- iniciado\\n1- completado\\n..\\n9- cancelado\\n',
  `user` int(11) DEFAULT NULL,
  `embarque` int(11) DEFAULT NULL,
  PRIMARY KEY (`orden`),
  KEY `fk_origen_pais_origen1_idx` (`origen`),
  KEY `fk_origen_ciudad_origen1_idx` (`ciudad_origen`),
  KEY `fk_origen_pais_destino1_idx` (`destino`),
  KEY `fk_origen_ciudad_destino1_idx` (`ciudad_destino`),
  KEY `fk_cliente_origen_cliente1_idx` (`cliente_origen`),
  KEY `fk_cliente_destino_cliente1_idx` (`cliente_destino`),
  CONSTRAINT `fk_cliente_destino_cliente1` FOREIGN KEY (`cliente_destino`) REFERENCES `neg_cliente` (`cliente`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_cliente_origen_cliente1` FOREIGN KEY (`cliente_origen`) REFERENCES `neg_cliente` (`cliente`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_origen_ciudad_destino1` FOREIGN KEY (`ciudad_destino`) REFERENCES `cla_ciudades` (`ciudad`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_origen_ciudad_origen1` FOREIGN KEY (`ciudad_origen`) REFERENCES `cla_ciudades` (`ciudad`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_origen_pais_destino1` FOREIGN KEY (`destino`) REFERENCES `cla_paises` (`pais`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_origen_pais_origen1` FOREIGN KEY (`origen`) REFERENCES `cla_paises` (`pais`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neg_orden`
--

LOCK TABLES `neg_orden` WRITE;
/*!40000 ALTER TABLE `neg_orden` DISABLE KEYS */;
INSERT INTO `neg_orden` VALUES (40,2021,'GT',127732,'US',440,1,6,0,'2021-08-16 19:42:27',00000000011,1,NULL),(41,2021,'GT',7302,'US',440,24,14,0,'2021-08-17 00:45:36',00000000011,1,NULL),(42,2021,'GT',7302,'US',269413,25,26,1,'2021-08-17 00:48:14',00000000011,1,NULL),(43,2021,'GT',7302,'US',269413,27,28,0,'2021-08-17 01:37:18',00000000009,1,6);
/*!40000 ALTER TABLE `neg_orden` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `selesteexdb`.`neg_orden_AFTER_INSERT` AFTER INSERT ON `neg_orden` FOR EACH ROW
BEGIN
INSERT INTO neg_orden_estados
    SET
    orden = new.orden,
    user = NEW.user,
    estado = "INICIADO";
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `selesteexdb`.`neg_orden_AFTER_UPDATE` AFTER UPDATE ON `neg_orden` FOR EACH ROW
BEGIN
	IF new.estado = 1 THEN
		BEGIN
		INSERT INTO neg_orden_estados
			SET
			orden = new.orden,
            user = NEW.user,
			estado = "COMPLETADO";
		END;
	END IF;
    IF new.estado = 2 THEN
		BEGIN
		INSERT INTO neg_orden_estados
			SET
			orden = new.orden,
            user = NEW.user,
			estado = "ENVIADO";
		END;
	END IF;
    IF new.estado = 3 THEN
		BEGIN
		INSERT INTO neg_orden_estados
			SET
			orden = new.orden,
            user = NEW.user,
			estado = "RECIBIDO";
		END;
	END IF;
    IF new.estado = 4 THEN
		BEGIN
		INSERT INTO neg_orden_estados
			SET
			orden = new.orden,
            user = NEW.user,
			estado = "FINALIZADO";
		END;
	END IF;
    IF new.estado = 11 THEN
		BEGIN
		INSERT INTO neg_orden_estados
			SET
			orden = new.orden,
            user = NEW.user,
			estado = "CONSOLIDADO";
		END;
	END IF;
    IF new.estado = 9 THEN
		BEGIN
		INSERT INTO neg_orden_estados
			SET
			orden = new.orden,
            user = NEW.user,
			estado = "CANCELADO";
		END;
	END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `neg_orden_estados`
--

DROP TABLE IF EXISTS `neg_orden_estados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `neg_orden_estados` (
  `orden_estado` int(11) NOT NULL AUTO_INCREMENT,
  `orden` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` varchar(45) NOT NULL,
  `user` int(11) NOT NULL,
  PRIMARY KEY (`orden_estado`),
  KEY `fk_orden_estado_orden1_idx` (`orden`),
  CONSTRAINT `fk_orden_estado_orden1` FOREIGN KEY (`orden`) REFERENCES `neg_orden` (`orden`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=168 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neg_orden_estados`
--

LOCK TABLES `neg_orden_estados` WRITE;
/*!40000 ALTER TABLE `neg_orden_estados` DISABLE KEYS */;
INSERT INTO `neg_orden_estados` VALUES (145,40,'2021-08-16 19:42:27','INICIADO',1),(146,41,'2021-08-17 00:45:36','INICIADO',1),(147,41,'2021-08-17 00:47:04','COMPLETADO',1),(148,40,'2021-08-17 00:47:11','COMPLETADO',1),(149,42,'2021-08-17 00:48:14','INICIADO',1),(150,42,'2021-08-17 00:50:22','COMPLETADO',1),(151,40,'2021-08-17 01:09:58','COMPLETADO',1),(152,40,'2021-08-17 01:10:51','COMPLETADO',1),(153,40,'2021-08-17 01:15:54','CONSOLIDADO',1),(154,41,'2021-08-17 01:15:57','CONSOLIDADO',1),(155,42,'2021-08-17 01:15:58','CONSOLIDADO',1),(156,41,'2021-08-17 01:16:01','COMPLETADO',1),(157,41,'2021-08-17 01:16:03','CONSOLIDADO',1),(158,40,'2021-08-17 01:16:16','COMPLETADO',1),(159,41,'2021-08-17 01:16:18','COMPLETADO',1),(160,42,'2021-08-17 01:16:19','COMPLETADO',1),(161,40,'2021-08-17 01:18:12','CONSOLIDADO',1),(162,41,'2021-08-17 01:18:14','CONSOLIDADO',1),(163,42,'2021-08-17 01:18:15','CONSOLIDADO',1),(164,41,'2021-08-17 01:18:42','COMPLETADO',1),(165,41,'2021-08-17 01:19:47','CONSOLIDADO',1),(166,43,'2021-08-17 01:37:18','INICIADO',1),(167,43,'2023-12-29 18:15:48','CANCELADO',1);
/*!40000 ALTER TABLE `neg_orden_estados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seg_personas`
--

DROP TABLE IF EXISTS `seg_personas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seg_personas` (
  `persona` int(11) NOT NULL AUTO_INCREMENT,
  `nombres` varchar(45) NOT NULL,
  `apellidos` varchar(45) NOT NULL,
  `cui` varchar(18) DEFAULT NULL,
  `email` varchar(60) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `sexo` char(1) NOT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`persona`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seg_personas`
--

LOCK TABLES `seg_personas` WRITE;
/*!40000 ALTER TABLE `seg_personas` DISABLE KEYS */;
INSERT INTO `seg_personas` VALUES (1,'Walter','Cordova','1835766082201','wcordova007@gmail.com','50136787','M',0,1,'2020-03-28 03:06:53',1,'2020-04-22 10:30:36'),(2,'Jose','Ramirez','0','jose@gmail.c.om','1222','M',0,1,'2020-03-28 03:06:53',NULL,NULL),(3,'Wendy','Escobar','0','joseramiressz@gmail.c.om','1','F',1,1,'2020-03-28 03:06:53',NULL,NULL);
/*!40000 ALTER TABLE `seg_personas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seg_roles`
--

DROP TABLE IF EXISTS `seg_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seg_roles` (
  `rol` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` int(11) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`rol`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seg_roles`
--

LOCK TABLES `seg_roles` WRITE;
/*!40000 ALTER TABLE `seg_roles` DISABLE KEYS */;
INSERT INTO `seg_roles` VALUES (1,'Administrador','Tiene todos los permisos del sistema.',0,1,'2020-03-28 03:22:42',NULL,NULL),(2,'Consultas','Rol para consultar información. Permiso de solo lectura.',1,1,'2020-03-28 03:25:47',1,'2021-05-27 21:32:12'),(3,'Reportes','Para visualizar repotería.',1,1,'2020-03-28 20:22:10',1,'2020-04-22 10:31:45'),(4,'Envíos','Rol para envios',0,1,'2021-05-27 21:32:29',NULL,NULL),(5,'Receptor US','Recibe pedidos en Estados Unidos',0,1,'2021-05-27 21:32:49',NULL,NULL);
/*!40000 ALTER TABLE `seg_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seg_usuarios`
--

DROP TABLE IF EXISTS `seg_usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seg_usuarios` (
  `usuario` int(11) NOT NULL AUTO_INCREMENT,
  `persona` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `pass` varchar(45) NOT NULL,
  `fecha_expira` date NOT NULL,
  `user_add` int(11) NOT NULL,
  `date_add` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_update` varchar(45) DEFAULT NULL,
  `date_update` timestamp NULL DEFAULT NULL,
  `inactivo` int(11) NOT NULL DEFAULT '0',
  `rol` int(11) DEFAULT NULL,
  `tipo_asociado` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`usuario`),
  UNIQUE KEY `name_UNIQUE` (`name`),
  KEY `fk_usuarios_persona_1_idx` (`persona`),
  KEY `fk_usuarios_roles_1_idx` (`rol`),
  CONSTRAINT `fk_usuarios_persona_1` FOREIGN KEY (`persona`) REFERENCES `seg_personas` (`persona`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_usuarios_roles_1` FOREIGN KEY (`rol`) REFERENCES `seg_roles` (`rol`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seg_usuarios`
--

LOCK TABLES `seg_usuarios` WRITE;
/*!40000 ALTER TABLE `seg_usuarios` DISABLE KEYS */;
INSERT INTO `seg_usuarios` VALUES (1,1,'wcordova','a3992772cb4aade01eabe9536619ae6694fe5407','2024-12-31',1,'2020-03-28 04:13:34',NULL,NULL,0,1,1),(2,2,'jramirez','3d73450d2cc8e19097d8a21d1784c0bfcb9cf2db','2024-12-31',1,'2020-03-28 04:20:25',NULL,NULL,0,1,1),(3,3,'wescobar','da39a3ee5e6b4b0d3255bfef95601890afd80709','2024-12-31',1,'2020-03-28 04:20:52','1','2020-04-22 10:31:25',1,2,1);
/*!40000 ALTER TABLE `seg_usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'selesteexdb'
--

--
-- Dumping routines for database 'selesteexdb'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2023-12-29 16:08:06
