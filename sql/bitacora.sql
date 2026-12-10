-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 12:15 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bitacora`
--
CREATE DATABASE IF NOT EXISTS `bitacora` DEFAULT CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish_ci;
USE `bitacora`;

-- --------------------------------------------------------

--
-- Table structure for table `archivos`
--

CREATE TABLE `archivos` (
  `idArchivo` int NOT NULL,
  `idUsuario` int DEFAULT NULL,
  `nombreOriginal` varchar(100) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `extensionOriginal` varchar(4) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `directorio` varchar(100) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `nombreCifrado` varchar(100) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `extensionCifrada` varchar(100) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `fechaSubida` date DEFAULT NULL,
  `compartido` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `idCategoria` int NOT NULL,
  `nombreCategoria` varchar(50) COLLATE utf8mb4_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`idCategoria`, `nombreCategoria`) VALUES
(1, 'Deportes'),
(2, 'Música'),
(3, 'Literatura'),
(4, 'Cine'),
(5, 'Tecnología'),
(6, 'Viajes'),
(7, 'Cocina'),
(8, 'Ciencia'),
(9, 'Historia'),
(10, 'Videojuegos'),
(11, 'Arte'),
(12, 'Salud y bienestar'),
(13, 'Fotografía'),
(14, 'Naturaleza'),
(15, 'Economía');

-- --------------------------------------------------------

--
-- Table structure for table `codigosrecuperacion`
--

CREATE TABLE `codigosrecuperacion` (
  `idCodigo` int NOT NULL,
  `codigo` varchar(100) COLLATE utf8mb4_spanish_ci NOT NULL,
  `caducidad` datetime NOT NULL,
  `idUsuario` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `idPost` int NOT NULL,
  `idCategoria` int DEFAULT NULL,
  `idUsuario` int DEFAULT NULL,
  `titulo` varchar(200) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `subtitulo` varchar(200) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `texto` longtext COLLATE utf8mb4_spanish_ci,
  `imagenFondo` varchar(5000) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `fechaCreacion` date DEFAULT NULL,
  `publicado` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`idPost`, `idCategoria`, `idUsuario`, `titulo`, `subtitulo`, `texto`, `imagenFondo`, `fechaCreacion`, `publicado`) VALUES
(1, 4, 1, 'Qué es un plano secuencia y por qué impresiona', 'Una toma larga, sin cortes y sin red', '<p>Un plano secuencia es una escena rodada de una sola vez, sin cortes de montaje. Puede durar unos segundos o varios minutos, y exige que actores, cámara y equipo técnico funcionen como una máquina bien engrasada.</p><p>Su efecto es doble: nos sumerge en la acción como si estuviéramos allí y nos hace conscientes del esfuerzo que hay detrás. Cualquier fallo obliga a repetir desde el principio.</p><p>La próxima vez que veas una película, fíjate en cuándo la cámara se resiste a cortar: casi siempre es una decisión deliberada.</p>', '', '2026-01-10', 1),
(2, 12, 3, 'Dormir bien: hábitos sencillos', 'Pequeños cambios para descansar mejor', '<p>Dormir bien no depende solo de cuántas horas pasas en la cama, sino de cómo llegas a ella. Algunos hábitos sencillos pueden ayudar.</p><ul><li>Acostarte y levantarte a la misma hora, también los fines de semana.</li><li>Evitar pantallas brillantes en la última hora antes de dormir.</li><li>Mantener el dormitorio oscuro, silencioso y fresco.</li><li>Limitar la cafeína por la tarde.</li></ul><p>Si tienes problemas de sueño persistentes, lo más recomendable es consultarlo con un profesional sanitario.</p>', '', '2026-01-17', 1),
(3, 6, 1, 'Un fin de semana en Lisboa', 'Tranvías, miradores y pasteles de nata', '<p>Lisboa es una ciudad hecha de cuestas, azulejos y luz. En dos días da tiempo a conocer lo esencial sin ir con el cronómetro en la mano.</p><h2>Una ruta mínima</h2><ul><li>Sábado por la mañana: Alfama a pie, con parada en un par de miradores.</li><li>Sábado por la tarde: el tranvía 28 y un paseo por el Chiado.</li><li>Domingo: Belém, su monasterio y, por supuesto, un pastel de nata recién hecho.</li></ul><p>Lleva calzado cómodo: las cuestas y los adoquines no perdonan.</p>', '', '2026-01-24', 1),
(4, 3, 3, 'Cómo crear el hábito de leer', 'Pequeños trucos para leer todos los días', '<p>Casi todo el mundo quiere leer más y casi nadie encuentra el momento. La solución no suele ser la fuerza de voluntad, sino el diseño del entorno.</p><ul><li>Deja un libro a la vista en la mesilla y el móvil en otra habitación.</li><li>Empieza con diez minutos diarios, siempre a la misma hora.</li><li>Abandona sin culpa los libros que no te enganchen.</li><li>Apunta lo que lees: ver la lista crecer motiva.</li></ul><p>En unas semanas, los diez minutos se convierten en treinta casi sin darte cuenta.</p>', '', '2026-01-31', 1),
(5, 9, 1, 'La imprenta y la difusión del saber', 'Cómo los tipos móviles cambiaron Europa', '<p>A mediados del siglo XV, Johannes Gutenberg perfeccionó en Europa un sistema de impresión con tipos móviles de metal. Hasta entonces, los libros se copiaban a mano y eran un artículo escaso y caro.</p><p>La imprenta abarató los libros, aceleró la difusión de ideas y favoreció la alfabetización. Las discusiones religiosas, científicas y políticas llegaron a mucha más gente y mucho más deprisa.</p><p>Es un buen recordatorio de que una tecnología de la comunicación puede cambiar una sociedad entera.</p>', '', '2026-02-07', 1),
(6, 15, 3, 'Qué es la inflación y cómo te afecta', 'Por qué la cesta de la compra cuesta cada vez más', '<p>La inflación es el aumento generalizado y sostenido de los precios. Cuando es alta, con el mismo dinero se compran menos cosas que antes.</p><p>Sus causas son variadas: aumento de la demanda, subida de costes de energía o materias primas, problemas en las cadenas de suministro. Los bancos centrales intentan controlarla, entre otras herramientas, con los tipos de interés.</p><p>A nivel personal, conviene revisar los gastos y no dejar el ahorro parado durante años, porque la inflación le resta valor poco a poco. Este texto es solo divulgativo y no constituye asesoramiento financiero.</p>', '', '2026-02-14', 1),
(7, 12, 1, 'Pausas activas en la oficina', 'Cinco minutos para cuidar la espalda y la cabeza', '<p>Pasar muchas horas sentado cansa el cuerpo y la mente. Levantarse un rato cada hora, aunque sea poco tiempo, marca la diferencia.</p><ul><li>Ponte de pie y estira brazos y hombros.</li><li>Camina hasta la ventana y mira lejos para descansar la vista.</li><li>Haz unas rotaciones suaves de cuello y de tobillos.</li><li>Bebe agua mientras te mueves.</li></ul><p>Una alarma en el móvil puede ayudarte a no olvidarte. Con el tiempo, la pausa se convierte en costumbre.</p>', '', '2026-02-21', 1),
(8, 7, 3, 'La tortilla de patatas, paso a paso', 'Con cebolla o sin cebolla, esa es la cuestión', '<p>Pocos platos despiertan tanta pasión. Esta es una receta sencilla para cuatro personas.</p><h2>Ingredientes</h2><ul><li>Medio kilo de patatas.</li><li>Seis huevos.</li><li>Una cebolla pequeña, si eres del equipo con cebolla.</li><li>Aceite de oliva y sal.</li></ul><h2>Elaboración</h2><ol><li>Pela y corta las patatas en láminas finas y pocha a fuego suave con la cebolla.</li><li>Escúrrelas bien y mézclalas con los huevos batidos y sal.</li><li>Cuaja la mezcla en una sartén antigrasa por un lado y dale la vuelta con ayuda de un plato.</li><li>Deja que repose un par de minutos antes de servir.</li></ol>', '', '2026-02-28', 1),
(9, 3, 1, 'El arte del cuento breve', 'Decir mucho con pocas palabras', '<p>Un cuento breve no es una novela recortada: es otro género, con sus propias reglas. Cada frase tiene que cargar con más peso, y lo que se calla importa tanto como lo que se cuenta.</p><p>Los mejores cuentistas confían en el lector. Sugieren, dejan huecos y terminan antes de explicarlo todo. Por eso un buen cuento se queda dando vueltas en la cabeza mucho después de leerlo.</p><p>Si quieres escribir uno, empieza por un solo momento, un solo conflicto y muy pocos personajes. Después, tacha todo lo que no sea imprescindible.</p>', '', '2026-03-07', 1),
(10, 5, 3, 'Qué es una API y para qué sirve', 'La forma en que los programas hablan entre sí', '<p>Una API es un conjunto de reglas que permite que un programa pida cosas a otro. Funciona como el camarero de un restaurante: tú haces el pedido siguiendo la carta, él lo lleva a la cocina y te trae el resultado sin que tengas que entrar a cocinar.</p><p>Esta propia Bitácora tiene una: haciendo una petición GET a <code>/api/posts</code> se obtiene la lista de artículos publicados en formato JSON. Para crear, editar o borrar artículos hay que identificarse con usuario y contraseña.</p><p>Gracias a las API, una aplicación móvil, una web y un script pueden usar los mismos datos sin duplicar el trabajo.</p>', '', '2026-03-14', 1),
(11, 4, 1, 'Ciencia ficción: el cine que se hace preguntas', 'Cuando el futuro sirve para hablar del presente', '<p>La ciencia ficción rara vez trata del futuro: trata de lo que nos preocupa hoy. Las máquinas que piensan, los viajes en el tiempo o las sociedades distópicas son espejos con los que el cine examina nuestras dudas sobre la tecnología, el poder o la identidad.</p><p>Las mejores películas del género no se conforman con los efectos especiales. Plantean una pregunta incómoda y dejan que el espectador salga de la sala sin una respuesta cómoda.</p><p>Si nunca has visto ninguna, empieza por un clásico y deja que una película te lleve a la siguiente.</p>', '', '2026-03-21', 1),
(12, 9, 3, 'Cómo se construyeron las catedrales góticas', 'Arcos apuntados, bóvedas y arbotantes', '<p>Las catedrales góticas lograron algo que parecía imposible: edificios muy altos, con muros llenos de ventanales y mucha luz en su interior. Lo hicieron gracias a tres soluciones técnicas.</p><ul><li>El arco apuntado, que reparte mejor el peso hacia abajo.</li><li>La bóveda de crucería, que concentra la carga en puntos concretos.</li><li>Los arbotantes, que desvían el empuje de la bóveda hacia contrafuertes exteriores.</li></ul><p>Muchas de estas obras se levantaron a lo largo de generaciones: quienes las empezaban sabían que no las verían terminadas.</p>', '', '2026-03-28', 1),
(13, 2, 1, 'Guía para escuchar jazz por primera vez', 'Seis puertas de entrada a un género enorme', '<p>El jazz tiene fama de género difícil, pero la mejor forma de entrar es dejar de pensar en él como un bloque. Hay jazz para bailar, para cenar, para concentrarse y para desconcertarse.</p><h2>Seis discos para empezar</h2><ol><li><em>Kind of Blue</em>, de Miles Davis: sereno, elegante y muy accesible.</li><li><em>Time Out</em>, del Dave Brubeck Quartet: ritmos poco habituales que enganchan.</li><li><em>A Love Supreme</em>, de John Coltrane: intenso y casi espiritual.</li><li><em>Ella and Louis</em>, de Ella Fitzgerald y Louis Armstrong: voces cálidas y canciones reconocibles.</li><li><em>Waltz for Debby</em>, de Bill Evans: piano íntimo para escuchar de noche.</li><li><em>Mingus Ah Um</em>, de Charles Mingus: energía, humor y mucho carácter.</li></ol><p>No hace falta entenderlo todo a la primera. Escucha con atención el solo de un instrumento, vuelve sobre el tema principal y deja que el oído se acostumbre.</p>', '', '2026-04-04', 1),
(14, 8, 3, 'Por qué el cielo es azul', 'La luz del sol y las moléculas del aire', '<p>La luz blanca del sol contiene todos los colores. Cuando atraviesa la atmósfera, las moléculas del aire dispersan mucho más la luz azul que la roja, porque la longitud de onda del azul es más corta. A ese fenómeno se le llama dispersión de Rayleigh.</p><p>El resultado es que la luz azul llega a nuestros ojos desde todas las direcciones del cielo y por eso lo vemos de ese color.</p><p>Al atardecer, la luz recorre un camino mucho más largo por la atmósfera y casi todo el azul se pierde por el camino. Lo que nos llega son los rojos y los naranjas.</p>', '', '2026-04-11', 1),
(15, 13, 1, 'La regla de los tercios y cuándo romperla', 'El truco de composición más famoso de la fotografía', '<p>Imagina que divides la imagen con dos líneas horizontales y dos verticales, como un tres en raya. La regla de los tercios sugiere colocar los elementos importantes sobre esas líneas o en sus cruces, no en el centro.</p><p>Esta distribución resulta más dinámica y natural a la vista. Es especialmente útil con los horizontes: si el cielo es lo interesante, deja dos tercios para él; si lo es el suelo, hazlo al revés.</p><p>Como todas las reglas, está para romperla. Una simetría perfecta, un retrato centrado o un sujeto muy pequeño en un gran vacío también pueden funcionar muy bien.</p>', '', '2026-04-18', 1),
(16, 15, 3, 'Un presupuesto mensual en tres pasos', 'Saber adónde va tu dinero', '<p>Un presupuesto no consiste en privarte de todo, sino en decidir conscientemente en qué gastas.</p><ol><li>Anota tus ingresos y tus gastos fijos: alquiler, suministros, transporte y seguros.</li><li>Estima los gastos variables mirando los últimos meses: comida, ocio, ropa.</li><li>Aparta primero el ahorro, y gasta lo que sobre.</li></ol><p>Una pauta muy popular es la regla 50/30/20: la mitad para necesidades, el 30 % para deseos y el 20 % para ahorro. Es solo una guía orientativa que cada cual debe adaptar a su situación.</p>', '', '2026-04-25', 1),
(17, 6, 1, 'Viajar ligero: la maleta de cabina', 'Menos peso, menos esperas y menos preocupaciones', '<p>Viajar solo con equipaje de mano ahorra dinero en aerolíneas de bajo coste, evita esperas en la cinta y te obliga a quedarte con lo esencial.</p><ul><li>Elige prendas que combinen entre sí y de colores neutros.</li><li>Enrolla la ropa en lugar de doblarla.</li><li>Lleva los líquidos en frascos pequeños y en una bolsa transparente.</li><li>Deja espacio libre para las compras del viaje.</li></ul><p>La primera vez cuesta, pero después de un viaje así es difícil volver a facturar una maleta enorme.</p>', '', '2026-05-02', 1),
(18, 1, 3, 'Cómo empezar a correr sin lesionarte', 'Un plan sencillo para las primeras ocho semanas', '<p>Correr es uno de los deportes más accesibles que existen: bastan unas zapatillas y ganas de salir. El error más común de quien empieza es querer ir demasiado rápido y acabar con molestias en las rodillas o en las espinillas a las dos semanas.</p><h2>Alterna caminar y correr</h2><ul><li>Semanas 1 y 2: un minuto corriendo suave y dos caminando, durante veinte minutos.</li><li>Semanas 3 y 4: dos minutos corriendo y uno caminando.</li><li>Semanas 5 a 8: bloques de cinco a diez minutos seguidos, con pausas cortas.</li></ul><p>Tres días a la semana son suficientes. Si puedes mantener una conversación mientras corres, vas al ritmo adecuado. Y si algo duele de verdad, descansa un par de días en lugar de apretar los dientes.</p>', '', '2026-05-09', 1),
(19, 2, 1, 'Aprender guitarra en casa sin desanimarte', 'Veinte minutos al día valen más que dos horas el domingo', '<p>Los primeros meses con la guitarra son los más duros: duelen los dedos, los acordes suenan raros y parece que no hay progreso. La constancia pesa mucho más que el talento.</p><h2>Una rutina realista</h2><ul><li>Cinco minutos de calentamiento con cuerdas al aire y escalas sencillas.</li><li>Diez minutos para practicar cambios de acorde, con metrónomo y despacio.</li><li>Cinco minutos para tocar algo que te guste, aunque sea mal.</li></ul><p>Graba un fragmento cada semana. Al cabo de un mes, escuchar la diferencia es la mejor motivación que existe.</p>', '', '2026-05-16', 1),
(20, 8, 3, 'Agujeros negros sin fórmulas', 'Regiones del espacio de las que nada puede escapar', '<p>Un agujero negro es una región donde la gravedad es tan intensa que ni siquiera la luz puede salir de ella. Su frontera se llama horizonte de sucesos: lo que cruza ese límite no vuelve.</p><p>Como no emiten luz, no se ven directamente. Los detectamos por sus efectos: el movimiento de las estrellas cercanas, el gas muy caliente que cae hacia ellos o las ondas gravitacionales que producen cuando dos de ellos se fusionan.</p><p>Siguen siendo uno de los objetos más fascinantes de la física, porque ponen a prueba nuestras mejores teorías.</p>', '', '2026-05-23', 1),
(21, 10, 1, 'Juegos independientes: creatividad con pocos recursos', 'Equipos pequeños que se atreven con ideas distintas', '<p>Los videojuegos independientes los crean equipos pequeños, a veces una sola persona, sin el presupuesto de una gran compañía. Esa limitación es también su mayor virtud: obliga a tener una idea clara.</p><p>En este terreno han nacido propuestas muy personales: juegos narrativos, de puzles, de exploración o experimentos con mecánicas poco habituales que las grandes producciones no se atreverían a probar.</p><p>Si buscas algo distinto a lo que ves en los grandes escaparates, las plataformas digitales y los festivales dedicados a lo indie son un buen punto de partida.</p>', '', '2026-05-30', 1),
(22, 5, 3, 'Copias de seguridad: la regla 3-2-1', 'Cuando pierdes los datos ya es tarde para pensar en ellos', '<p>Los discos se estropean, los portátiles se pierden y los virus secuestran archivos. La pregunta no es si perderás datos algún día, sino si tendrás una copia cuando ocurra.</p><h2>La regla 3-2-1</h2><ul><li>Tres copias de tus datos: el original y dos más.</li><li>En dos soportes distintos, por ejemplo un disco externo y la nube.</li><li>Una de ellas fuera de casa.</li></ul><p>Y lo más importante: comprueba de vez en cuando que puedes restaurar un archivo. Una copia que nunca has probado es solo una esperanza.</p>', '', '2026-06-06', 1),
(23, 13, 1, 'Revelar en blanco y negro: primeros pasos', 'Un proceso lento que engancha', '<p>Aunque la fotografía digital domina, el revelado químico sigue atrayendo a quien quiere conocer el proceso de principio a fin. El blanco y negro es la mejor puerta de entrada, porque requiere pocos materiales.</p><ol><li>Cargar el carrete en un tanque, en total oscuridad.</li><li>Aplicar revelador, baño de paro y fijador, con tiempos y temperaturas controlados.</li><li>Lavar el carrete y dejarlo secar colgado.</li><li>Escanearlo o ampliarlo en papel.</li></ol><p>Es un proceso lento, pero ver aparecer una imagen en el papel es una experiencia que no se olvida.</p>', '', '2026-06-13', 1),
(24, 11, 3, 'El impresionismo y la obsesión por la luz', 'Pintar lo que se ve, no lo que se sabe', '<p>A finales del siglo XIX, un grupo de pintores en Francia decidió salir del taller y pintar al aire libre. Lo que les interesaba no era dibujar los objetos con exactitud, sino captar cómo cambiaba la luz a lo largo del día.</p><p>Sus pinceladas rápidas y sueltas escandalizaron a la crítica de la época. Tenían tanta prisa por captar el instante que dejaban las obras «sin terminar», según los académicos.</p><p>Hoy sus cuadros están entre los más queridos por el público, y es fácil entender por qué: parecen transmitir una sensación más que una imagen.</p>', '', '2026-06-20', 1),
(25, 1, 1, 'Por qué el contraataque sigue siendo tan eficaz', 'Velocidad, espacios y decisiones en pocos segundos', '<p>En casi todos los deportes de equipo, el momento más peligroso es el que sigue a una pérdida de balón del rival. La defensa está desordenada, los jugadores miran hacia su propia portería y hay espacio para correr.</p><p>La clave del contraataque no es solo la velocidad, sino la calidad de las decisiones. El primer pase tiene que ganar metros, el segundo debe abrir el campo y el tercero, finalizar antes de que el rival se reorganice.</p><p>Por eso los entrenadores insisten tanto en las transiciones: ensayar qué hacer en los cinco segundos posteriores a recuperar el balón vale más que muchas horas de posesión estéril.</p>', '', '2026-06-27', 1),
(26, 7, 3, 'Fermentados caseros para empezar', 'Chucrut con solo dos ingredientes', '<p>Fermentar es una técnica milenaria para conservar alimentos, y el chucrut es la forma más fácil de probarla: solo necesitas col y sal.</p><ol><li>Corta la col en tiras finas y mézclala con una cucharadita de sal por cada medio kilo.</li><li>Masajea hasta que suelte líquido y colócala bien apretada en un frasco limpio.</li><li>Asegúrate de que la col queda cubierta por su propio líquido.</li><li>Déjala a temperatura ambiente unos días y pruébala hasta que te guste el punto.</li></ol><p>Usa siempre recipientes limpios y desconfía de cualquier olor o aspecto raro: ante la duda, tira el frasco.</p>', '', '2026-07-04', 1),
(27, 8, 1, 'Cómo enseñan las vacunas al sistema inmunitario', 'Un ensayo general antes de la función', '<p>Una vacuna muestra al organismo una versión inofensiva de un agente infeccioso, o una pieza de él, para que el sistema inmunitario aprenda a reconocerlo sin tener que enfrentarse a la enfermedad.</p><p>Si más adelante el cuerpo se encuentra con el microbio real, ya tiene preparadas las defensas y puede reaccionar con rapidez. Es una especie de ensayo general.</p><p>Por eso algunas vacunas requieren varias dosis o refuerzos: sirven para consolidar esa memoria inmunitaria con el paso del tiempo.</p>', '', '2026-07-11', 1),
(28, 9, 3, 'El Camino de Santiago a lo largo de los siglos', 'De peregrinación medieval a ruta para todos', '<p>Desde la Edad Media, miles de peregrinos han recorrido distintas rutas hasta Santiago de Compostela. A su alrededor surgieron hospitales, albergues, iglesias y pueblos enteros que vivían del paso de los caminantes.</p><p>Con el tiempo, la peregrinación perdió fuerza, pero a finales del siglo XX la ruta recuperó su protagonismo, y hoy recorre el Camino gente de todo el mundo, por motivos religiosos, deportivos o simplemente personales.</p><p>Más allá de la fe, el Camino es una forma de viajar despacio y conocer el territorio a pie.</p>', '', '2026-07-18', 1),
(29, 6, 1, 'Rutas en tren por el norte de España', 'Montañas, costa y estaciones con encanto', '<p>Viajar en tren es la mejor manera de ver un paisaje sin tener que mirar la carretera. En el norte de España, algunas líneas recorren la costa cantábrica entre valles verdes, túneles y pequeñas estaciones.</p><p>Ir más despacio tiene ventajas: puedes leer, mirar por la ventana y bajarte en un pueblo del que no habías oído hablar.</p><p>Antes de salir, consulta los horarios con antelación, porque en algunos trayectos solo hay uno o dos trenes al día.</p>', '', '2026-07-25', 1),
(30, 1, 3, 'Moverse por la ciudad en bici: guía para principiantes', 'Seguridad, equipo básico y rutas tranquilas', '<p>La bicicleta es la forma más rápida de recorrer distancias medias en una ciudad: no hay atascos, no hay que buscar aparcamiento y, de paso, haces ejercicio.</p><h2>Lo imprescindible</h2><ul><li>Casco bien ajustado.</li><li>Luces delantera y trasera, también de día si hay poca visibilidad.</li><li>Un candado en U de calidad.</li><li>Timbre, para avisar sin gritar.</li></ul><p>Al principio, elige carriles bici o calles de poco tráfico, señaliza los giros con el brazo y mantén la distancia de seguridad con los coches aparcados para que una puerta que se abre no te sorprenda.</p>', '', '2026-08-01', 1),
(31, 2, 1, 'El regreso del vinilo', 'Por qué escuchar un disco entero vuelve a tener sentido', '<p>Hace unos años parecía una rareza para nostálgicos, pero el vinilo ha vuelto a las tiendas y a los salones. Más allá de la moda, el formato tiene algo que el streaming no ofrece: obliga a elegir un disco y escucharlo entero.</p><p>Poner una cara, levantarse a darle la vuelta y mirar la portada con calma convierten la música en un plan en sí mismo. Además, escuchar un álbum en el orden que pensó su autor permite apreciar su estructura.</p><p>No hace falta una instalación carísima. Un giradiscos sencillo, unos altavoces con amplificador y un poco de cuidado con la limpieza de los discos bastan para empezar.</p>', '', '2026-08-08', 1),
(32, 7, 3, 'Legumbres: la despensa que nunca falla', 'Baratas, nutritivas y muy versátiles', '<p>Lentejas, garbanzos y alubias son la base de la cocina de aprovechamiento. Se conservan durante meses, cuestan poco y admiten mil preparaciones, desde un guiso de cuchara hasta una ensalada fría.</p><p>Si usas legumbre seca, déjala en remojo la noche anterior. Si tienes prisa, las de bote ya cocidas son una alternativa perfectamente válida; solo hay que escurrirlas y enjuagarlas.</p><p>Un truco: cocina una olla grande y congela raciones. Tendrás comida casera lista en cinco minutos.</p>', '', '2026-08-15', 1),
(33, 14, 1, 'Un huerto en el balcón: por dónde empezar', 'Poco espacio, mucho aprendizaje', '<p>No hace falta tener terreno para cultivar. Un balcón soleado, unas macetas y un poco de constancia bastan para empezar.</p><ul><li>Hierbas aromáticas: perejil, albahaca o menta son agradecidas.</li><li>Rabanitos: crecen rápido y animan al principiante.</li><li>Lechugas de hoja: se recogen poco a poco, sin arrancar la planta.</li><li>Tomates cherry: necesitan sol y una caña como guía.</li></ul><p>Riega con regularidad, evita encharcar y aprende de cada fracaso. Lo normal es que se te mueran algunas plantas al principio.</p>', '', '2026-08-22', 1),
(34, 3, 3, 'Cinco novelas cortas para una tarde de lluvia', 'Historias breves que se leen de una sentada', '<p>A veces no apetece empezar un tocho de ochocientas páginas. Estas cinco novelas cortas caben en una tarde y dejan huella.</p><ol><li><em>El viejo y el mar</em>, de Ernest Hemingway.</li><li><em>La metamorfosis</em>, de Franz Kafka.</li><li><em>Bartleby, el escribiente</em>, de Herman Melville.</li><li><em>Crónica de una muerte anunciada</em>, de Gabriel García Márquez.</li><li><em>Pedro Páramo</em>, de Juan Rulfo.</li></ol><p>Todas se pueden releer años después y descubrir cosas nuevas, que es una de las pruebas de fuego de la buena literatura.</p>', '', '2026-08-29', 1),
(35, 14, 1, 'Aves comunes de ciudad y cómo reconocerlas', 'Pasan a diario ante tus ojos', '<p>Las ciudades están llenas de aves si sabes mirar. Estas son algunas de las más fáciles de ver.</p><ul><li>Gorrión común: pequeño, pardo y siempre en grupo.</li><li>Paloma bravía: la omnipresente paloma urbana, de plumaje gris.</li><li>Mirlo: macho negro con pico anaranjado, muy aficionado a los parques.</li><li>Vencejo: de vuelo veloz, chilla en bandadas sobre los tejados en verano.</li><li>Cotorra argentina: verde y ruidosa, ya habitual en muchas ciudades españolas.</li></ul><p>Con unos prismáticos baratos y un poco de paciencia, cualquier parque se convierte en una pequeña reserva natural.</p>', '', '2026-09-05', 1),
(36, 11, 3, 'Cómo mirar un cuadro en cinco minutos', 'Un método sencillo para museos con prisa', '<p>Delante de una obra famosa solemos hacer lo mismo: mirar la etiqueta, hacer una foto y pasar a la siguiente. Hay una forma mejor de aprovechar cinco minutos.</p><ol><li>Mira el conjunto durante un minuto sin leer nada.</li><li>Fíjate en la composición: ¿dónde te lleva la vista?</li><li>Observa la luz: ¿de dónde viene y qué ilumina?</li><li>Acércate a los detalles: pinceladas, rostros, fondos.</li><li>Solo entonces lee el título y la cartela, y comprueba qué habías visto.</li></ol><p>Con la práctica, cinco minutos bien empleados dicen más que media hora de visita rápida.</p>', '', '2026-09-12', 1),
(37, 14, 1, 'Senderismo responsable: no dejes rastro', 'Siete principios para disfrutar sin dañar', '<p>Cuanta más gente sale a la naturaleza, más importante es cuidar lo que encontramos. Hay unas normas básicas que conviene recordar.</p><ul><li>Planifica la ruta y consulta el tiempo.</li><li>Lleva contigo toda la basura que generes.</li><li>Respeta los senderos y no cortes camino.</li><li>Observa la fauna desde lejos y no la alimentes.</li><li>Evita hacer fuego salvo en zonas habilitadas.</li></ul><p>Se trata de dejar el lugar tal y como lo encontraste o, mejor aún, un poco mejor.</p>', '', '2026-09-19', 1),
(38, 4, 3, 'Clásicos que merecen verse en pantalla grande', 'Algunas películas no se disfrutan igual en el móvil', '<p>Ver cine en casa es cómodo, pero hay películas pensadas para una sala oscura y una pantalla enorme: paisajes inmensos, sonido envolvente, silencios que pesan.</p><ul><li>Las de aventuras épicas y paisajes abiertos.</li><li>Las de ciencia ficción con grandes escenarios.</li><li>Los musicales, donde la música y la imagen se alimentan.</li><li>Los clásicos mudos con acompañamiento en directo.</li></ul><p>Muchas filmotecas y cines de barrio programan ciclos de cine clásico a precios muy asequibles. Es una forma estupenda de descubrir joyas.</p>', '', '2026-09-26', 1),
(39, 5, 1, 'Contraseñas seguras sin dolor de cabeza', 'Gestores, frases largas y verificación en dos pasos', '<p>Memorizar quince contraseñas complicadas es imposible, y por eso mucha gente acaba usando la misma en todas partes. Es justo lo que no hay que hacer: si una web se filtra, todas tus cuentas quedan expuestas.</p><h2>Qué sí funciona</h2><ul><li>Usar un gestor de contraseñas y recordar solo una clave maestra.</li><li>Elegir frases largas en lugar de palabras cortas con símbolos.</li><li>No reutilizar contraseñas entre servicios.</li><li>Activar la verificación en dos pasos en el correo y la banca.</li></ul><p>Una contraseña larga y única en cada sitio, guardada en un gestor, es mucho más segura que cualquier invento que puedas memorizar.</p>', '', '2026-10-03', 1),
(40, 13, 3, 'La hora dorada: luz natural para tus fotos', 'Los mejores momentos del día para fotografiar', '<p>Se llama hora dorada a la hora posterior al amanecer y a la previa al atardecer. El sol está bajo, la luz es cálida y suave, y las sombras alargan las formas sin endurecerlas.</p><p>Es el momento preferido de muchos paisajistas y retratistas, porque con esa luz casi cualquier escena gana en atmósfera y volumen.</p><p>Si tienes que fotografiar a mediodía, busca una sombra abierta o un día nublado: la luz dura del sol alto es mucho más difícil de dominar.</p>', '', '2026-10-10', 1),
(41, 11, 1, 'Arte urbano: del grafiti al mural', 'Cuando la ciudad se convierte en lienzo', '<p>El arte urbano nació de forma espontánea en las calles y durante años se consideró vandalismo. Con el tiempo, muchos artistas empezaron a trabajar con permisos, y hoy hay barrios enteros que atraen visitantes por sus murales.</p><p>Su gran valor es que lleva el arte a quien no entra en museos. Un muro gris puede cambiar de carácter con una buena pintura y alegrar el trayecto diario de miles de personas.</p><p>Si paseas por una ciudad, dedica unos minutos a mirar los muros: puede que descubras obras que nadie te ha señalado.</p>', '', '2026-10-17', 1),
(42, 15, 3, 'El fondo de emergencia: tu red de seguridad', 'Un colchón para los imprevistos', '<p>Una avería, una factura inesperada o un periodo sin ingresos pueden poner en apuros a cualquiera. El fondo de emergencia es una reserva de dinero pensada solo para esos casos.</p><p>Una pauta habitual es reunir el equivalente a entre tres y seis meses de gastos básicos, aunque la cantidad adecuada depende de cada situación. Lo importante es empezar con poco y aportar de forma constante.</p><p>Debe estar en un lugar seguro y accesible, separado de tu cuenta del día a día para no gastarlo sin querer. Información orientativa, no asesoramiento financiero.</p>', '', '2026-10-24', 1),
(43, 10, 1, 'Del arcade a la nube: breve historia del videojuego', 'Medio siglo de pantallas y mandos', '<p>La historia del videojuego es la de una industria que ha cambiado de forma varias veces.</p><ol><li>Los años setenta: máquinas recreativas en bares y salones.</li><li>Los ochenta: consolas y ordenadores domésticos.</li><li>Los noventa: el salto al 3D y los juegos en red.</li><li>Los 2000: los móviles convierten a casi todo el mundo en jugador.</li><li>La actualidad: servicios de suscripción y juego en la nube.</li></ol><p>Cada etapa ha traído nuevos públicos y nuevas formas de jugar.</p>', '', '2026-10-31', 0),
(44, 12, 3, 'Una semana de comidas equilibradas sin complicarse', 'Planificar un poco para comer mejor', '<p>Comer equilibrado es mucho más fácil cuando se ha planificado. Dedicar una hora el domingo a pensar el menú y hacer la compra evita improvisar con lo primero que haya a mano.</p><ul><li>Un plato con verduras en la comida y en la cena.</li><li>Legumbres varias veces por semana.</li><li>Fruta como postre habitual.</li><li>Cocinar de más para tener tápers de repuesto.</li></ul><p>Esto es solo una orientación general: si tienes necesidades concretas, consulta con un dietista o un profesional sanitario.</p>', '', '2026-11-07', 0),
(45, 10, 1, 'Qué hace buena la banda sonora de un videojuego', 'La música que acompaña y también se adapta', '<p>A diferencia de una película, un videojuego no sabe cuánto tiempo pasará el jugador en cada escena. Por eso su música tiene que funcionar en bucle, adaptarse a lo que ocurre y no cansar al cabo de horas.</p><p>Las mejores bandas sonoras tienen una melodía que se reconoce al instante y capas que cambian con la acción: más instrumentos en el combate, más calma en la exploración.</p><p>Muchas de ellas funcionan perfectamente fuera del juego, y es cada vez más habitual escucharlas en conciertos sinfónicos.</p>', '', '2026-11-14', 0);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `idRol` int NOT NULL,
  `nombreRol` varchar(20) COLLATE utf8mb4_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`idRol`, `nombreRol`) VALUES
(1, 'administradores'),
(2, 'editores'),
(3, 'lectores');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `idUsuario` int NOT NULL,
  `username` varchar(30) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `contraseña` varchar(255) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `nombreUsuario` varchar(50) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `apellido1` varchar(50) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `apellido2` varchar(50) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `avatar` varchar(150) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `fechaRegistro` date DEFAULT NULL,
  `ultimoAcceso` date DEFAULT NULL,
  `idRol` int DEFAULT NULL,
  `cookie` varchar(100) COLLATE utf8mb4_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`idUsuario`, `username`, `contraseña`, `nombreUsuario`, `apellido1`, `apellido2`, `email`, `avatar`, `fechaRegistro`, `ultimoAcceso`, `idRol`, `cookie`) VALUES
(1, 'admin', '$2y$10$IwYJmEAOXMIggufC1thYR.gaAgsmSRg2cPFKHYSnMREOzBy80YhBW', 'Administrador', 'Perez', 'Fernandez', 'admin@example.com', NULL, '2026-07-16', '2026-12-10', 1, NULL),
(2, 'lector', '$2y$10$mKkLykFeGkKpaYjk56Vnxu/OFq4xplFdmUwFvLAVcarYMX5RXchcy', 'Lector', 'Dominguez', 'Cano', 'lector@example.com', NULL, '2026-07-20', NULL, 3, NULL),
(3, 'editor', '$2y$10$4CmDAkMhTiVix52LsHKDmuWQQC1cta6aBcLkm/u04MGrqkhok3hxG', 'Editor', 'Rodriguez', 'Valencia', 'editor@example.com', NULL, '2026-07-20', NULL, 2, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `archivos`
--
ALTER TABLE `archivos`
  ADD PRIMARY KEY (`idArchivo`),
  ADD KEY `idUsuario` (`idUsuario`);

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`idCategoria`);

--
-- Indexes for table `codigosrecuperacion`
--
ALTER TABLE `codigosrecuperacion`
  ADD PRIMARY KEY (`idCodigo`),
  ADD UNIQUE KEY `codigo` (`codigo`),
  ADD KEY `idUsuario` (`idUsuario`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`idPost`),
  ADD KEY `idCategoria` (`idCategoria`),
  ADD KEY `idUsuario` (`idUsuario`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`idRol`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`idUsuario`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idRol` (`idRol`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `archivos`
--
ALTER TABLE `archivos`
  MODIFY `idArchivo` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `idCategoria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `codigosrecuperacion`
--
ALTER TABLE `codigosrecuperacion`
  MODIFY `idCodigo` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `idPost` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `idRol` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `idUsuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `archivos`
--
ALTER TABLE `archivos`
  ADD CONSTRAINT `archivos_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`);

--
-- Constraints for table `codigosrecuperacion`
--
ALTER TABLE `codigosrecuperacion`
  ADD CONSTRAINT `codigosrecuperacion_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`idCategoria`) REFERENCES `categorias` (`idCategoria`),
  ADD CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`);

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`idRol`) REFERENCES `roles` (`idRol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
