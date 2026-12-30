/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `myshop` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `myshop`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES
(1,'Dell','dell','Máy tính và phụ kiện Dell',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(2,'ASUS','asus','Máy tính và phụ kiện ASUS',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(3,'Lenovo','lenovo','Máy tính và phụ kiện Lenovo',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(4,'HP','hp','Máy tính và phụ kiện HP',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(5,'Acer','acer','Máy tính và phụ kiện Acer',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Laptop văn phòng','laptop-van-phong','Laptop cho công việc và học tập',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(2,'Laptop gaming','laptop-gaming','Laptop dành cho trò chơi',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(3,'Laptop đồ họa','laptop-do-hoa','Laptop cho thiết kế và dựng phim',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(4,'Chuột','chuot','Chuột có dây và không dây',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(5,'Bàn phím','ban-phim','Bàn phím cho công việc và giải trí',NULL,1,'2026-12-30 12:44:08','2026-12-30 12:44:08');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  KEY `brand_id` (`brand_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,1,1,'DE-V01','Dell Inspiron 14','dell-inspiron-14',16990000.00,NULL,12,NULL,NULL,1,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(2,1,2,'AS-V01','ASUS Vivobook 15','asus-vivobook-15',14990000.00,13990000.00,15,NULL,NULL,1,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(3,1,3,'LE-V01','Lenovo IdeaPad Slim 3','lenovo-ideapad-slim-3',13990000.00,NULL,10,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(4,1,4,'HP-V01','HP Pavilion 14','hp-pavilion-14',18990000.00,NULL,8,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(5,2,1,'DE-G01','Dell G15','dell-g15',27990000.00,25990000.00,7,NULL,NULL,1,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(6,2,2,'AS-G01','ASUS TUF Gaming A15','asus-tuf-gaming-a15',28990000.00,NULL,9,NULL,NULL,1,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(7,2,3,'LE-G01','Lenovo LOQ 15','lenovo-loq-15',26990000.00,NULL,11,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(8,2,5,'AC-G01','Acer Nitro V 15','acer-nitro-v-15',24990000.00,NULL,13,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(9,3,1,'DE-D01','Dell XPS 15','dell-xps-15',42990000.00,NULL,4,NULL,NULL,1,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(10,3,2,'AS-D01','ASUS ProArt P16','asus-proart-p16',45990000.00,43990000.00,3,NULL,NULL,1,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(11,3,3,'LE-D01','Lenovo ThinkPad P1','lenovo-thinkpad-p1',49990000.00,NULL,5,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(12,3,4,'HP-D01','HP ZBook Studio','hp-zbook-studio',46990000.00,NULL,4,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(13,4,1,'DE-C01','Chuột Dell MS116','chuot-dell-ms116',190000.00,NULL,30,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(14,4,2,'AS-C01','Chuột ASUS TUF M3','chuot-asus-tuf-m3',390000.00,340000.00,20,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(15,4,3,'LE-C01','Chuột Lenovo 300','chuot-lenovo-300',220000.00,NULL,25,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(16,4,5,'AC-C01','Chuột Acer OMR','chuot-acer-omr',180000.00,NULL,18,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(17,5,1,'DE-P01','Bàn phím Dell KB216','ban-phim-dell-kb216',290000.00,NULL,22,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(18,5,2,'AS-P01','Bàn phím ASUS TUF K3','ban-phim-asus-tuf-k3',1290000.00,1090000.00,12,NULL,NULL,1,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(19,5,3,'LE-P01','Bàn phím Lenovo 510','ban-phim-lenovo-510',590000.00,NULL,16,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(20,5,4,'HP-P01','Bàn phím HP 100','ban-phim-hp-100',250000.00,NULL,24,NULL,NULL,0,1,'2026-12-30 12:44:08','2026-12-30 12:44:08');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Quản trị viên','admin','admin@example.com','$2y$10$8D0fRzfJYHsL9p4.3vcJ4edYDxwpnEahTQl.nT3./SxoaFCFogR9q',NULL,NULL,NULL,'admin',1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(2,'Nhân viên cửa hàng','staff','staff@example.com','$2y$10$8D0fRzfJYHsL9p4.3vcJ4edYDxwpnEahTQl.nT3./SxoaFCFogR9q',NULL,NULL,NULL,'staff',1,'2026-12-30 12:44:08','2026-12-30 12:44:08'),
(3,'Khách hàng mẫu','customer','customer@example.com','$2y$10$8D0fRzfJYHsL9p4.3vcJ4edYDxwpnEahTQl.nT3./SxoaFCFogR9q',NULL,NULL,NULL,'customer',1,'2026-12-30 12:44:08','2026-12-30 12:44:08');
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

