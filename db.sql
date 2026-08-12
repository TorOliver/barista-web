-- MySQL dump 10.13  Distrib 9.7.1, for Win64 (x86_64)
--
-- Host: localhost    Database: a7905356_sigdb
-- ------------------------------------------------------
-- Server version	9.7.1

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
-- Table structure for table `h_about`
--

DROP TABLE IF EXISTS `h_about`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_about` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_about`
--

LOCK TABLES `h_about` WRITE;
/*!40000 ALTER TABLE `h_about` DISABLE KEYS */;
INSERT INTO `h_about` VALUES (1,'O Teste de Título','<p>\r\n	Teste de conte&uacute;do da &aacute;rea Sobre do website.</p>\r\n<p>\r\n	Por meio deste teste podemos verificar a formata&ccedil;&atilde;o do <strong>texto</strong> e a estrutura&ccedil;&atilde;o deste na p&aacute;gina.</p>\r\n','09eb80c85187e0cbdb661323341f282fa.jpg');
/*!40000 ALTER TABLE `h_about` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `h_about_images`
--

DROP TABLE IF EXISTS `h_about_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_about_images` (
  `id` int NOT NULL AUTO_INCREMENT,
  `image` varchar(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_about_images`
--

LOCK TABLES `h_about_images` WRITE;
/*!40000 ALTER TABLE `h_about_images` DISABLE KEYS */;
INSERT INTO `h_about_images` VALUES (90,'08e7b131a804d68ab4b41c17d402f51b5.jpg'),(91,'00c4dc5b754b3000d32f33c705215da31.jpg');
/*!40000 ALTER TABLE `h_about_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `h_contact`
--

DROP TABLE IF EXISTS `h_contact`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_contact` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `message` longtext NOT NULL,
  `date` varchar(20) NOT NULL,
  `readed` varchar(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_contact`
--

LOCK TABLES `h_contact` WRITE;
/*!40000 ALTER TABLE `h_contact` DISABLE KEYS */;
INSERT INTO `h_contact` VALUES (13,'asdasds','asdsadas@asdasd.com','4423','sadasd','sadasdasdasd','20-05-2012 08:29:06','1'),(14,'sdasd','dadsad@lala.com','312312','asdad','asdasda','20-05-2012 08:29:21','0'),(15,'sadasdad','adasd@tsdsd.com','213213','asdasd','asdasd','20-05-2012 08:29:34','0'),(16,'dasdasdasd','dasdasdasd@lala.com','232132213','asdsdasd','adasdasdad','20-05-2012 08:29:48','1'),(17,'sadasd','asdasdasd@lala.com','213312321','sadsad','asdasdasd','20-05-2012 08:30:03','0'),(18,'asasdasd','sadasd@lala.com','1232312312','asdasd','adsasdasd','20-05-2012 08:30:17','0'),(19,'asdasdasd','asdasdasdas@alasas.com','23123213','adasdasdasd','asdasdadasd','20-05-2012 08:30:45','0'),(20,'asdasdasdad','sadads@asas.com','2312321','asdasdsad','asdasdasd','20-05-2012 08:30:59','0'),(21,'fasdsadd','asdasdad@lala.com','231232','asdasds','asdsadas','20-05-2012 08:31:11','0'),(22,'asdasdasd','dasdasdasd@lala.com','2321323','sdasdasd','asdsadzxczxc','20-05-2012 08:31:23','0'),(23,'xzczxcxcz','xzcxzc@lala.com','232323','zcxzxczxc','zxczxcz','20-05-2012 08:31:39','0'),(24,'asdasdasd','dasdas@lala.com','2132321','sdasd','xczxczxc','20-05-2012 08:38:48','0'),(25,'fasdasd','sadasdasd@lala.com','232132','sadasd','asdasdasdsa','20-05-2012 08:45:27','0'),(26,'sadasdas','asdadasd@lala.com','23213213','asdasdasd','asdsadasd','20-05-2012 08:47:14','0'),(27,'sdasdas','dasdasdasd@lala.com','23213123','asdasdaa','dasdadasd','20-05-2012 08:47:45','0'),(28,'asdasd','aadasdasd@lala.com','2123123123','adadad','adadasdasd','20-05-2012 08:48:20','0'),(29,'asdadsad','asdasd@lala.com','432423432','sdasdasda','asdasdasda','20-05-2012 08:48:44','0'),(30,'asdsdasd','asdasdasdas@alasas.com','23232332','sadasd','asdsadas','20-05-2012 08:49:00','0'),(31,'adasdasd','asdasd@asa.com','23132123','asdadasd','sadsadsa','20-05-2012 08:49:37','0');
/*!40000 ALTER TABLE `h_contact` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `h_home_content`
--

DROP TABLE IF EXISTS `h_home_content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_home_content` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `short_cont` text NOT NULL,
  `image` varchar(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_home_content`
--

LOCK TABLES `h_home_content` WRITE;
/*!40000 ALTER TABLE `h_home_content` DISABLE KEYS */;
INSERT INTO `h_home_content` VALUES (8,'Café','Aqui você encontra o melhor café da cidade, feito com qualidade e bom gosto.','021b0506f64ea096d2c9e4cb0d1b4442e.jpg'),(9,'Chás','Vendemos chás da melhor qualidade e variedade, venha conferir!','0561f0834b0ca932e71ba53a0e7852f5c.jpg'),(10,'Lanches','Venha conferir nossos lanches, feito na hora conforme o pedido do cliente e com grande variedade.','0cd1ccea4b3fe2c5a553827c2add58737.jpg'),(11,'Sobremesas','Venha conferir nossas deliciosas sobremesas, são mais de 36 tipos diferentes.','0e27c7896c108b8fad2fc9b7a0697bd9d.jpg');
/*!40000 ALTER TABLE `h_home_content` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `h_log`
--

DROP TABLE IF EXISTS `h_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `content` longtext NOT NULL,
  `date` varchar(20) NOT NULL,
  `user` varchar(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=389 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_log`
--

LOCK TABLES `h_log` WRITE;
/*!40000 ALTER TABLE `h_log` DISABLE KEYS */;
INSERT INTO `h_log` VALUES (384,'Video inserido na &aacute;rea Videos.','12-08-2026 16:44:53','Victor Guilherme'),(385,'Video inserido na &aacute;rea Videos.','12-08-2026 16:45:22','Victor Guilherme'),(386,'Video inserido na &aacute;rea Videos.','12-08-2026 16:47:01','Victor Guilherme'),(387,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:53:01','Victor Guilherme'),(388,'Administrador se logou no sistema.','12-08-2026 18:47:57','Victor Guilherme'),(329,'Item deletado da &aacute;rea de Servi&ccedil;os.','20-05-2012 13:51:03','Victor Guilherme'),(331,'Administrador se logou no sistema.','20-05-2012 18:17:41','Victor Guilherme'),(332,'Servi&ccedil;o atualizado na &aacute;rea Inicial.','20-05-2012 18:25:13','Victor Guilherme'),(381,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:30:43','Victor Guilherme'),(383,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:31:27','Victor Guilherme'),(375,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:25:56','Victor Guilherme'),(330,'Administrador se logou no sistema.','20-05-2012 13:56:19','Victor Guilherme'),(374,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:24:54','Victor Guilherme'),(376,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:26:54','Victor Guilherme'),(377,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:27:25','Victor Guilherme'),(378,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:28:26','Victor Guilherme'),(379,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:28:52','Victor Guilherme'),(380,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:29:26','Victor Guilherme'),(382,'Item atualizado na &aacute;rea de Servi&ccedil;os.','12-08-2026 16:30:55','Victor Guilherme');
/*!40000 ALTER TABLE `h_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `h_promo`
--

DROP TABLE IF EXISTS `h_promo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_promo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `content` varchar(300) NOT NULL,
  `date` varchar(20) NOT NULL,
  `show` varchar(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_promo`
--

LOCK TABLES `h_promo` WRITE;
/*!40000 ALTER TABLE `h_promo` DISABLE KEYS */;
INSERT INTO `h_promo` VALUES (1,'Suco','Desconto de 20% em nossos sucos. Válido até 22/05','21-05-2012','1'),(2,'Salgados','Neste sábado estaremos com um desconto de 50% em nossos salgados. Corra!!!','12-05-2012','1');
/*!40000 ALTER TABLE `h_promo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `h_services`
--

DROP TABLE IF EXISTS `h_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_services` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `content` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_services`
--

LOCK TABLES `h_services` WRITE;
/*!40000 ALTER TABLE `h_services` DISABLE KEYS */;
INSERT INTO `h_services` VALUES (1,'Café','<p>\r\n	Aqui voc&ecirc; encontra o melhor caf&eacute; da cidade, feito com qualidade e bom gosto.</p>\r\n'),(2,'Chás','<p>\r\n	Vendemos ch&aacute;s da melhor qualidade e variedade, venha conferir!</p>\r\n'),(3,'Lanches','<p>\r\n	Venha conferir nossos lanches, feito na hora conforme o pedido do cliente. Temos grande variedade e todos por um pre&ccedil;o acess&iacute;vel.</p>\r\n'),(4,'Sobremesas','Venha conferir nossas deliciosas sobremesas, s├úo mais de 36 tipos diferentes.');
/*!40000 ALTER TABLE `h_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `h_services_content`
--

DROP TABLE IF EXISTS `h_services_content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_services_content` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `content` varchar(300) NOT NULL,
  `price` varchar(10) NOT NULL,
  `image` varchar(150) NOT NULL,
  `id_service` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_services_content`
--

LOCK TABLES `h_services_content` WRITE;
/*!40000 ALTER TABLE `h_services_content` DISABLE KEYS */;
INSERT INTO `h_services_content` VALUES (4,'Chá de Camomila','O chá de camomila é indicado para dias movimentados e cansativos por ser um excelente calmante.','2.50','09c06d92e06ea474ee598bdd3f695f038.jpg',2),(5,'Sanduiche Dourado','Lanche salgado contendo, tomate, requeijão, ovos e alface.','3.29','02369136611dd373abb842164663557ba.jpg',3),(30,'Sorvete de Café','Uma ótima escolha de sobremesa para suas tardes.','2.81','07c440bbba6614b81464febf240661f2e.jpg',4),(7,'Café Preto','Café em sua comum essência, preto sem nenhum aditivo.','2.90','00cead91c9766a8f304da5e12e73d8082.jpg',1),(8,'Lanche Quente','Lanche assado em forno, contendo tomate, cebola, e queijo mussarela ralado.','3.67','0eaf47aa5ea6634abcd2e9c52b83040b6.jpg',3),(9,'Sanduiche de Banana','Lanche doce contendo, banana, mel, queijo prato e canela em pó.','3.27','0dbe25fac8e76d664c34b646cab23bdb3.jpg',3),(10,'Sanduiche de Atum','Lanche composto de, atum, creme de leite, cenoura e queijo prato.','3.62','06b9075e88be36f79909fb7f6c7963d1d.jpg',3),(11,'Café Brulêt','Consiste em uma mistura de café, especiarias, casca de laranja, limão e brandy.','3.65','05aea03c7412cfbd13c392c75669e2f99.jpg',1),(12,'Cappucino','Café-com-leite á moda italiana. Sua cor marrom-escura lembra de onde deriva seu nome.','3.25','0a4edb8ea4445db2c3ce89b2034c15da2.jpg',1),(13,'Café Vienense','Café preto, frio, coberto de creme chantilly, servido em copos long drink.','3.85','0c23ab578f3e79da4eceed9b4fd935883.jpg',1),(14,'Café Macchiato','Um café expresso combinado com uma boa quantidade de leite cremoso vaporizado.','4.10','09eb3cee7c09195c8ac0e13c2b4ba1a77.jpg',1),(15,'Café Mocha','É preparado com um café expresso misturado com uma calda de chocolate e leite cremoso vaporizado.','4.29','0969c6f2811cc3a713773b5ad9564023f.jpg',1),(16,'Chá Preto','Tipo preferido nos países ocidentais é produzido pela secagem e fermentação das folhas.','2.10','0c3210d83ea8959b8b03867e9c0f5e7ce.jpg',2),(17,'Chá Verde','Este é o preferido dos países asiáticos, é colocado no vapor e não é fermentado.','2.29','0cd4e761badfb22ca206b192bb3599661.jpg',2),(18,'Chá de Cidreira','É considerado calmante natural e muito utilizado para o alivio de dores.','2.45','0134dfd584bdd3e4ced6429b483531302.jpg',2),(19,'Chá de Hortelã','Conhecido por ser refrescante. E um excelente promotor do metabolismo.','2.56','062bbdcf3e08d2da42ac29b460722d8f7.jpg',2),(20,'Chá Mate','No Brasil o chá mais comum é o tipo mate, que é tomado gelado ou quente.','2.32','0aa8a37d2d1b3a5ba128c15017c228cfc.jpg',2),(21,'Chimarrão','Servido quente, bebida originária do sul do brasil. Conhecido por erva-mate por ser chá mate verde.','2.89','044f26e92582810a9a3597dac434522e5.jpg',2),(22,'Sanduiche de Frango','Lanche composto de, cebola, tomate picado, frango desfiado, maionese e mussarela em cubos.','4.19','09685a9770a698f290ae1afbecf8203f7.jpg',3),(23,'Sanduiche Frito','Lanche frito composto de, tomate, mussarela fatiada, ovos e leite.','3.39','0a8f3e4ac5ea52918887fe7e9f4f07623.jpg',3),(24,'Sonhos','Uma excelente escolha de sobremesa para seu almoço.','2.95','0318d134a669ab2a4c5ddae8160f74def.jpg',4),(25,'Churros','Churros de doce de leite, e calda de chocolate.','2.75','0499b80368748d09285a96c5b77fb9a7c.jpg',4),(26,'Biscoitos de Mel','Biscoitos de Mel e coco ralado.','2.25','06eac9cf73cdbc6625fc79727992a45f4.jpg',4),(27,'Bolo de Coco','Bolo gelado de coco e leite condensado.','3.19','0750a22c08ec9a8c1e19112c90fe97db0.jpg',4),(28,'Sequilhos','Composto de leite condensado, amido de milho e essência de baunilha.','2.68','0572b29fa7ddaa3629b154ddffc20fb85.jpg',4),(29,'Pudim de Banana','Uma leve e refrescante sobremesa.','2.47','01833ed13628cbd7d7cf3836cca83ffbc.jpg',4);
/*!40000 ALTER TABLE `h_services_content` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `h_users`
--

DROP TABLE IF EXISTS `h_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `login` varchar(150) NOT NULL,
  `password` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `quote` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_users`
--

LOCK TABLES `h_users` WRITE;
/*!40000 ALTER TABLE `h_users` DISABLE KEYS */;
INSERT INTO `h_users` VALUES (1,'Victor Guilherme','victor','123','victor@hotmail.com','Desabilitar a possibilidade de se apagar servi?â?ºos, ao inv?â?®s, permitir somente que os edite.');
/*!40000 ALTER TABLE `h_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `h_videos`
--

DROP TABLE IF EXISTS `h_videos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `h_videos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `video_id` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `h_videos`
--

LOCK TABLES `h_videos` WRITE;
/*!40000 ALTER TABLE `h_videos` DISABLE KEYS */;
INSERT INTO `h_videos` VALUES (9,'velUcAgO1sk'),(10,'gSrdOQG8B_w');
/*!40000 ALTER TABLE `h_videos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'a7905356_sigdb'
--

--
-- Dumping routines for database 'a7905356_sigdb'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-08-12 19:00:51
