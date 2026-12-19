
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

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `sweettreats_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `sweettreats_db`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Cakes','images/cake.svg'),(2,'Cookies','images/cookies.svg'),(3,'Desserts','images/brownies.svg'),(4,'Pastries','images/pastries.svg');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recipes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `ingredients` text NOT NULL,
  `preparation_steps` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_recipes_category` (`category_id`),
  CONSTRAINT `fk_recipes_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `recipes` DISABLE KEYS */;
INSERT INTO `recipes` VALUES (1,1,'Chocolate Cake','images/cake.svg','2 cups of flour\n1 cup of sugar\n2 eggs\n1 cup of milk\n1/2 cup of cocoa powder','Preheat the oven.\nMix the dry ingredients.\nAdd eggs and milk.\nMix all ingredients together.\nPour the mixture into a baking pan.\nBake until ready.'),(2,1,'Vanilla Cake',NULL,'1 1/2 cups flour\n1 1/2 teaspoons baking powder\n1/2 cup butter\n3/4 cup sugar\n2 eggs\n1/2 cup milk\n1 teaspoon vanilla','Heat the oven to 175°C and grease a cake pan.\nCream butter and sugar, then beat in eggs and vanilla.\nAdd flour and baking powder alternately with milk.\nBake for 30–35 minutes, until a toothpick comes out clean.'),(3,2,'Chocolate Cookies','images/cookies.svg','1 cup flour\n1/4 cup cocoa\n1/2 teaspoon baking soda\n1/2 cup butter\n3/4 cup sugar\n1 egg','Heat the oven to 175°C.\nCream butter and sugar and beat in the egg.\nMix in dry ingredients and scoop onto a lined tray.\nBake for 9–11 minutes and cool on the tray.'),(4,2,'Butter Cookies',NULL,'1/2 cup butter\n1/3 cup sugar\n1 cup flour\n1 teaspoon vanilla','Cream butter and sugar, then mix in vanilla and flour.\nRoll the dough and cut into rounds.\nBake at 175°C for 10–12 minutes, until the edges are golden.'),(5,3,'Chocolate Brownies','images/brownies.svg','1/2 cup butter\n1 cup sugar\n2 eggs\n1/3 cup cocoa\n1/2 cup flour','Heat the oven to 175°C and line a square pan.\nMix melted butter with sugar and eggs.\nFold in the cocoa and flour.\nBake for 20–25 minutes, until a toothpick carries moist crumbs.'),(6,3,'Chocolate Pudding',NULL,'2 cups milk\n1/4 cup sugar\n3 tablespoons cocoa\n3 tablespoons cornstarch','Whisk the dry ingredients with cold milk in a saucepan.\nHeat while stirring until thick, then gently boil for one minute.\nPour into cups and chill before serving.'),(7,4,'Croissants','images/pastries.svg','1 sheet chilled puff pastry\n1 egg','Heat the oven to 200°C and line a baking tray.\nCut the pastry into triangles and roll from the wide end.\nBrush with beaten egg.\nBake for 15–20 minutes, until golden.'),(8,4,'Cinnamon Rolls',NULL,'1 sheet ready-made sweet yeast dough\n2 tablespoons soft butter\n1/4 cup brown sugar\n2 teaspoons cinnamon','Spread butter over the rolled-out dough and sprinkle with sugar and cinnamon.\nRoll the dough and slice it into rounds.\nArrange in a greased pan and let rise according to the package.\nBake at 180°C for 20–25 minutes, until golden.');
/*!40000 ALTER TABLE `recipes` ENABLE KEYS */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL DEFAULT '',
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`,`full_name`,`email`,`password_hash`) VALUES (1,'Demo Admin','demo@sweettreats.test','$2b$12$VXi9FkYyd6/TmvDUZ2WDWuMn9rZLCB9jVR3HyW2iEwLjcScuBN7YG');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

