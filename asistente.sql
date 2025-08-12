-- MySQL dump 10.13  Distrib 8.0.41, for Win64 (x86_64)
--
-- Host: localhost    Database: asistente
-- ------------------------------------------------------
-- Server version	9.2.0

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
-- Table structure for table `administradores`
--

DROP TABLE IF EXISTS `administradores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `administradores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `administradores`
--

LOCK TABLES `administradores` WRITE;
/*!40000 ALTER TABLE `administradores` DISABLE KEYS */;
INSERT INTO `administradores` VALUES (1,'asterio','$2y$10$fVAqehN0q9pdwlXVAzfyLOlMuzT6X8fbY9aktzUzFcgaKF7KTU0YK'),(6,'admin','$2y$10$ejHd9Ooz8BXRhrEkL/9UOOArAljzBWO8KdDZUCmnQpFj3/e0OpY0S');
/*!40000 ALTER TABLE `administradores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chats_guardados`
--

DROP TABLE IF EXISTS `chats_guardados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chats_guardados` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `fecha_creacion` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chats_guardados`
--

LOCK TABLES `chats_guardados` WRITE;
/*!40000 ALTER TABLE `chats_guardados` DISABLE KEYS */;
INSERT INTO `chats_guardados` VALUES (36,'Nuevo chat','2025-07-10 11:52:32'),(37,'Nuevo chat','2025-07-10 12:02:06'),(52,'Es Ia','2025-07-10 21:31:40'),(69,'Gato','2025-07-10 23:35:45'),(73,'Nuevo Chat','2025-07-14 15:38:19'),(75,'Nuevo chat','2025-07-15 13:30:33'),(76,'Nuevo chat','2025-07-16 20:19:39'),(77,'Nuevo chat','2025-07-16 20:23:23'),(78,'Nuevo chat','2025-07-16 20:24:15'),(79,'Nuevo chat','2025-07-16 20:25:03'),(80,'Nuevo chat','2025-07-16 20:32:18');
/*!40000 ALTER TABLE `chats_guardados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `claves_acceso`
--

DROP TABLE IF EXISTS `claves_acceso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `claves_acceso` (
  `id` int NOT NULL AUTO_INCREMENT,
  `clave` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `claves_acceso`
--

LOCK TABLES `claves_acceso` WRITE;
/*!40000 ALTER TABLE `claves_acceso` DISABLE KEYS */;
INSERT INTO `claves_acceso` VALUES (1,'9999'),(2,'admin2025');
/*!40000 ALTER TABLE `claves_acceso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documentos`
--

DROP TABLE IF EXISTS `documentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documentos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) DEFAULT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  `url_descarga` varchar(2048) DEFAULT NULL,
  `palabras_clave` text,
  PRIMARY KEY (`id`),
  FULLTEXT KEY `nombre` (`nombre`),
  FULLTEXT KEY `nombre_2` (`nombre`,`palabras_clave`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documentos`
--

LOCK TABLES `documentos` WRITE;
/*!40000 ALTER TABLE `documentos` DISABLE KEYS */;
INSERT INTO `documentos` VALUES (2,'Comprobante del registro nacional','Comprobante del registro nacional','https://drive.google.com/file/d/1kGA6JeN8Ng2KARtlEJUwDxXGrftlRaeS/view?usp=sharing','registro,nacional, ficha,comprobante');
/*!40000 ALTER TABLE `documentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensajes_chat`
--

DROP TABLE IF EXISTS `mensajes_chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mensajes_chat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `chat_id` int NOT NULL,
  `emisor` enum('usuario','asistente') NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `chat_id` (`chat_id`),
  CONSTRAINT `mensajes_chat_ibfk_1` FOREIGN KEY (`chat_id`) REFERENCES `chats_guardados` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensajes_chat`
--

LOCK TABLES `mensajes_chat` WRITE;
/*!40000 ALTER TABLE `mensajes_chat` DISABLE KEYS */;
INSERT INTO `mensajes_chat` VALUES (9,36,'usuario','QUE ES UNA IA','2025-07-10 11:52:36'),(10,36,'asistente','IA son las siglas de **Inteligencia Artificial**.\n\nEn términos sencillos, la Inteligencia Artificial (IA) se refiere a la **capacidad de una máquina para imitar o replicar las funciones cognitivas de los humanos**, como aprender, razonar, resolver problemas y tomar decisiones.\n\nAquí te dejo una explicación más detallada:\n\n*   **Es un campo de la informática** que se centra en la creación de sistemas informáticos capaces de realizar tareas que normalmente requieren inteligencia humana.\n*   **Implica el desarrollo de algoritmos y modelos** que permiten a las máquinas aprender de los datos, identificar patrones, y realizar predicciones o tomar acciones basadas en esa información.\n*   **Hay diferentes tipos de IA**, desde sistemas que realizan tareas específicas (como un filtro de spam) hasta sistemas más complejos que pueden aprender y adaptarse a diferentes situaciones.\n*   **Ejemplos de IA en la vida cotidiana:** Asistentes virtuales como Siri o Alexa, recomendaciones de Netflix, coches autónomos, sistemas de reconocimiento facial, etc.\n\nEn resumen, la IA busca crear máquinas inteligentes que puedan pensar y actuar como humanos.\n','2025-07-10 11:52:39'),(11,37,'usuario','QUE ES UNA IA','2025-07-10 12:02:11'),(12,37,'asistente','La IA, o Inteligencia Artificial, es la capacidad de una máquina o programa informático para realizar tareas que normalmente requieren inteligencia humana. En otras palabras, se busca que las máquinas piensen, aprendan, razonen y resuelvan problemas como lo haría un ser humano.\n\nAquí te dejo un desglose de los componentes clave de la IA:\n\n*   **Aprendizaje:** La capacidad de aprender de los datos, sin necesidad de ser programadas explícitamente para cada situación. Esto incluye:\n    *   **Aprendizaje automático (Machine Learning):** Algoritmos que permiten a las máquinas aprender de los datos.\n    *   **Aprendizaje profundo (Deep Learning):** Un tipo de aprendizaje automático que utiliza redes neuronales artificiales con múltiples capas para analizar datos.\n\n*   **Razonamiento:** La capacidad de usar la información disponible para llegar a conclusiones y tomar decisiones.\n\n*   **Percepción:** La capacidad de interpretar información del mundo real a través de sensores (como cámaras o micrófonos). Esto incluye:\n    *   **Visión por computadora:**  La capacidad de \"ver\" e interpretar imágenes.\n    *   **Procesamiento del lenguaje natural (PNL):** La capacidad de entender y generar lenguaje humano.\n\n*   **Resolución de problemas:** La capacidad de encontrar soluciones a problemas complejos.\n\n**En resumen, la IA busca simular la inteligencia humana en máquinas, permitiéndoles realizar tareas que requieren pensamiento y aprendizaje.**\n\n**Ejemplos de IA en la vida cotidiana:**\n\n*   Asistentes virtuales (Siri, Alexa, Google Assistant)\n*   Recomendaciones de productos en tiendas online\n*   Filtros de spam en el correo electrónico\n*   Sistemas de navegación GPS\n*   Vehículos autónomos (en desarrollo)\n*   Diagnóstico médico asistido por computadora\n\nEs importante mencionar que la IA es un campo en constante evolución y existen diferentes niveles de desarrollo, desde la IA estrecha (enfocada en tareas específicas) hasta la IA general (con capacidades cognitivas similares a las humanas, que aún está en desarrollo).\n','2025-07-10 12:02:15'),(46,52,'asistente','La IA, o Inteligencia Artificial, es un campo de la informática que se dedica a la creación de sistemas y programas capaces de realizar tareas que normalmente requieren inteligencia humana.  Estas tareas pueden incluir:\n\n*   **Aprendizaje:** Adquirir información y reglas para mejorar su rendimiento futuro.\n*   **Razonamiento:** Utilizar la información disponible para llegar a conclusiones lógicas.\n*   **Resolución de problemas:** Identificar y resolver problemas de manera efectiva.\n*   **Percepción:** Interpretar y comprender información sensorial como imágenes, sonido o texto.\n*   **Lenguaje natural:** Comprender y generar lenguaje humano.\n\nEn resumen, la IA busca emular la inteligencia humana en las máquinas.  Existe una gran variedad de enfoques y técnicas dentro de la IA, desde sistemas simples basados en reglas hasta redes neuronales complejas que aprenden a partir de grandes cantidades de datos.  La IA se utiliza en una amplia gama de aplicaciones, como asistentes virtuales, coches autónomos, sistemas de recomendación, diagnóstico médico, y muchos más.\n','2025-07-10 21:32:52'),(47,52,'usuario','ME Puedes ayudar buscando informacion sobre la vinculacion en la carrera de TI de la UNESUM','2025-07-10 21:34:04'),(48,52,'usuario','QUIENES TRABAJA ALLI EN SECRETARIA DE LA UNESUM DE LA CARRERA TI CONOZCO A UNA ING QUE SE LLAMA KARINA BAQUE, ALLI HAY UN ING QUE SE LLAMA JONATHAN QUE TRABAJA ALLI EN SECRETARIA PERO NO SE MAS SU INFORMACION','2025-07-10 21:51:21'),(49,52,'usuario','POR QUE NO PUEDO ENVIAR MAS','2025-07-10 21:51:29'),(50,52,'asistente','Para poder ayudarte, necesito más información sobre qué es lo que no puedes enviar.  Por favor, dime:\n\n*   **¿Qué estás intentando enviar?** (¿Un correo electrónico? ¿Un mensaje en una red social? ¿Un archivo a través de una plataforma?)\n*   **¿Qué plataforma o aplicación estás utilizando?** (Gmail, WhatsApp, Instagram, etc.)\n*   **¿Qué mensaje de error recibes?** (Si lo hay, por favor, copia y pega el mensaje exacto).\n*   **¿Has intentado enviar algo recientemente con éxito?**\n*   **¿Has cambiado algo en tu dispositivo o cuenta recientemente?**\n\nCon esta información, podré entender mejor el problema y ofrecerte una solución.\n','2025-07-10 21:51:31'),(51,52,'usuario','MAS PALABRAS DE AQUI ME SALE ERROR AL OBTENER RESPUESTA','2025-07-10 21:56:18'),(52,52,'asistente','Entiendo que estás teniendo un error al intentar obtener una respuesta y que mencionaste la frase \"MAS PALABRAS DE AQUI ME SALE ERROR AL OBTENER RESPUESTA\". También veo que el único documento relacionado es \"Comprobante del registro nacional\".\n\nPara ayudarte mejor, necesito más información:\n\n*   **¿Dónde estás ingresando la frase \"MAS PALABRAS DE AQUI ME SALE ERROR AL OBTENER RESPUESTA\"?** ¿Es en un campo de búsqueda? ¿En un formulario? ¿En una aplicación específica?\n*   **¿Qué esperabas obtener como respuesta?** ¿Estás intentando buscar información sobre el \"Comprobante del registro nacional\"?\n*   **¿Cuál es el error exacto que te aparece?** El mensaje de error específico me ayudará a entender el problema.\n*   **¿Qué sistema o herramienta estás usando?** ¿Es un motor de búsqueda, una base de datos interna, un sistema de soporte técnico, etc.?\n\n**Posibles causas del error y soluciones generales (si no me das más información):**\n\n*   **Error de sintaxis:** La frase que estás ingresando podría no ser entendida por el sistema. Intenta usar palabras clave más precisas relacionadas con el \"Comprobante del registro nacional\".\n*   **Base de datos limitada:** Es posible que la información que buscas no esté disponible en la base de datos o en los documentos indexados.\n*   **Error de la aplicación/sistema:** Podría haber un error técnico en el sistema que estás utilizando. Intenta reiniciar la aplicación o contactar al soporte técnico.\n*   **Restricciones de búsqueda:** Es posible que haya limitaciones en la cantidad de palabras o caracteres que puedes usar en tu búsqueda.\n\n**En resumen, necesito que me des más detalles sobre el contexto y el error para poder ayudarte a solucionar el problema.**\n\nPor ejemplo, si estás buscando en una base de datos interna sobre el \"Comprobante del registro nacional\" y el error aparece al ingresar la frase en el campo de búsqueda, podrías intentar buscar solo por las palabras clave \"Comprobante\" o \"Registro Nacional\" y ver si eso te da resultados.\n','2025-07-10 21:56:23'),(53,52,'usuario','ME Puedes ayudar buscando informacion sobre la vinculacion en la carrera de TI de la UNESUM','2025-07-10 21:58:33'),(80,69,'asistente','¡Miau! ¿Qué quieres saber sobre gatos? Puedo contarte sobre:\n\n*   **Diferentes razas:** Persa, siamés, Maine Coon, etc.\n*   **Comportamiento felino:** ¿Por qué ronronean, amasan, o les gusta meterse en cajas?\n*   **Cuidado del gato:** Alimentación, higiene, salud, etc.\n*   **Curiosidades sobre gatos:** Datos interesantes y divertidos sobre estos animales.\n\n¡Pregúntame lo que quieras!\n','2025-07-10 23:35:57'),(81,69,'usuario','unesum','2025-07-10 23:36:08');
/*!40000 ALTER TABLE `mensajes_chat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `respuestas_vinculacion`
--

DROP TABLE IF EXISTS `respuestas_vinculacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `respuestas_vinculacion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `palabra_clave` varchar(100) NOT NULL,
  `respuesta` longtext,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `respuestas_vinculacion`
--

LOCK TABLES `respuestas_vinculacion` WRITE;
/*!40000 ALTER TABLE `respuestas_vinculacion` DISABLE KEYS */;
INSERT INTO `respuestas_vinculacion` VALUES (1,'Unesum','Sí, claro que conozco sobre la Universidad Estatal del Sur de Manabí (UNESUM).\\r\\n\\r\\nEs una universidad pública ecuatoriana ubicada en el cantón Jipijapa, provincia de Manabí. Fue creada mediante Ley No. 38, publicada en el Registro Oficial No. 261 el 7 de febrero de 2001, y se encuentra acreditada dentro del sistema de educación superior de Ecuador.\\r\\n\\r\\n¿Qué ofrece la UNESUM?\\r\\nLa UNESUM orienta sus actividades a la docencia, investigación, posgrado, vinculación con la sociedad y gestión, con el objetivo de servir a la población del sur de Manabí y trascender a nivel nacional.\\r\\n\\r\\nOfrece una variedad de carreras en diferentes modalidades:\\r\\n\\r\\nPresencial\\r\\n\\r\\nSemipresencial\\r\\n\\r\\nEn línea\\r\\n\\r\\nSus unidades académicas incluyen:\\r\\n\\r\\nFacultad de Ciencias Naturales y de la Agricultura: Carreras como Ingeniería Agroforestal, Ingeniería Ambiental, Medicina Veterinaria, Biotecnología, Agropecuaria, etc.\\r\\n\\r\\nFacultad de Ciencias Sociales Humanísticas y de la Educación: Carreras como Pedagogía de los Idiomas Nacionales y Extranjeros, Pedagogía de la Actividad Física y Deporte, Educación Inicial, Psicopedagogía, Trabajo Social, Derecho, Educación, etc.\\r\\n\\r\\nCiencias Económicas: Carreras como Administración de Empresas, Ingeniería en Contabilidad y Auditoría, Turismo, Finanzas y Negocios Digitales, Gastronomía, etc.\\r\\n\\r\\nCiencias de la Salud: Ofrecen carreras como Enfermería y Laboratorio Clínico.\\r\\n\\r\\nLa UNESUM también cuenta con programas de becas por excelencia académica, situación socioeconómica, movilidad, discapacidad, entre otras categorías.\\r\\n\\r\\nSi estás interesado en estudiar allí, el proceso de admisión generalmente involucra el Registro Nacional a través de la SENESCYT, una inscripción en el sistema de admisión de la universidad, asignación y aceptación de cupos, y finalmente la matriculación.\\r\\n\\r\\n¿Hay algo más específico que te gustaría saber sobre la UNESUM?');
/*!40000 ALTER TABLE `respuestas_vinculacion` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-07-16 20:48:35
