<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
  <meta name="description" content="Portafolio profesional de Said Carrillo, desarrollador de software especializado en sistemas web modernos y adaptativos." />
  <title>Portafolio | Said Carrillo</title>

  <!-- Favicon -->
  <link rel="icon" href="img/maletin.png" type="image/png" />

  <!-- Google Fonts: Poppins -->
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap"
    rel="stylesheet"
    crossorigin="anonymous"
  />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Estilos personalizados -->
  <link rel="stylesheet" href="estilo/menu.css" />
</head>

<body class="bg-gray-50 text-gray-800">

  <!-- HEADER PASO 1 -->
<header id="header" class="fixed w-full top-0 left-0 bg-white/80 backdrop-blur-md z-50 shadow-sm transition duration-300">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <!-- Logo -->
    <a href="#" class="text-2xl font-bold text-azul hover:text-azulOscuro transition duration-300 animate-fadeInDown">MiPortafolio</a>

    <!-- Menú escritorio -->
    <nav class="hidden md:flex space-x-6 items-center text-gray-700 font-medium">
      <a href="#home" class="hover:text-azul transition duration-300 border-b-2 border-transparent hover:border-azul animate-fadeInDown [animation-delay:.2s]">HOME</a>
      <a href="#sobre-mi" class="hover:text-azul transition duration-300 border-b-2 border-transparent hover:border-azul animate-fadeInDown [animation-delay:.6s]">SOBRE MI</a>
      <a href="#proyectos" class="hover:text-azul transition duration-300 border-b-2 border-transparent hover:border-azul animate-fadeInDown [animation-delay:.4s]">PROYECTOS</a>
      <a href="#servicios" class="hover:text-azul transition duration-300 border-b-2 border-transparent hover:border-azul animate-fadeInDown [animation-delay:.8s]">SERVICIOS</a>
      <a href="#contacto" class="hover:text-azul transition duration-300 border-b-2 border-transparent hover:border-azul animate-fadeInDown [animation-delay:1s]">CONTACTO</a>

      <!-- Botón Descargar CV -->
      <a  href="cvv.php" download class="ml-4 px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg font-semibold transition duration-300 shadow-lg animate-pulse-button" target="_blank" rel="noopener noreferrer">
        Descargar CV
      </a>
    </nav>

    <!-- Menú móvil hamburguesa -->
    <button id="btn-menu" class="md:hidden focus:outline-none" aria-label="Abrir menú">
      <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"
           xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"></path>
      </svg>
    </button>
  </div>

  <!-- Menú móvil -->
<nav id="menu-movil" 
     class="max-h-0 md:hidden bg-white px-6 overflow-hidden transition-all duration-300 ease-in-out shadow-md rounded-b-2xl">
  
  <!-- Links -->
  <div class="flex flex-col space-y-3 py-4">
    <a href="#home" class="block py-2 text-gray-700 font-medium hover:text-cyan-600 transition">🏠 HOME</a>
    <a href="#proyectos" class="block py-2 text-gray-700 font-medium hover:text-cyan-600 transition">💼 PROYECTOS</a>
    <a href="#sobre-mi" class="block py-2 text-gray-700 font-medium hover:text-cyan-600 transition">🙋 SOBRE MÍ</a>
    <a href="#servicios" class="block py-2 text-gray-700 font-medium hover:text-cyan-600 transition">⚙️ SERVICIOS</a>
    <a href="#contacto" class="block py-2 text-gray-700 font-medium hover:text-cyan-600 transition">📩 CONTACTO</a>
  </div>

  <!-- Botón Descargar CV -->
  <div class="pt-4 border-t border-gray-200">
    <a href="cvv.php" download
       class="block w-full text-center mt-2 px-5 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600 
              text-white rounded-xl font-semibold transition transform hover:scale-105 shadow-md">
      📄 Descargar CV
    </a>
  </div>
</nav>


  
</header>

	
	
	
	
	<!--  PASO 2  -->
	
<section id="home" class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#0f172a] to-[#1e293b] text-white pt-24 px-6">
  <div class="max-w-7xl mx-auto grid md:grid-cols-2 items-center gap-16">

    <!-- Texto Hero con animaciones más dinámicas -->
    <div class="space-y-8 animate-fade-in-left">
      <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
        ¡Hola! Soy <span class="text-cyan-400">Said Carrillo</span>
      </h1>
      <p class="text-lg md:text-xl text-gray-300 max-w-lg">
        Desarrollador de software apasionado por crear experiencias web modernas, fluidas y responsivas.
      </p>
      <a href="#sobre-mi" 
         class="inline-block bg-cyan-500 hover:bg-cyan-600 text-white font-semibold px-8 py-4 rounded-2xl transition duration-300 shadow-lg animate-pulse-button">
        Sobre mí
      </a>
    </div>

    <!-- Imagen o ilustración más grande, con movimiento suave y desplazada -->
    <div class="flex justify-end animate-bounce-slow">
      <img src="img/said_Carnet_LE_upscale_balanced_x4.png" alt="Dev image" 
           class="w-96 md:w-[420px] lg:w-[480px] rounded-3xl shadow-2xl transform transition-transform duration-500 hover:scale-105 hover:rotate-2" />
    </div>

  </div>


</section>

	
	
<!-- SOBRE MÍ MEJORADO -->
<section id="sobre-mi" 
  class="bg-gradient-to-b from-white via-gray-100 to-white py-24 px-6 flex items-center justify-center min-h-screen">
  
  <div id="sobreMiContent" class="max-w-3xl text-center">
    
    <!-- Título -->
    <h2 class="sobre-item opacity-0 translate-y-10 text-5xl font-bold text-gray-900 mb-6 relative inline-block transition-all duration-1000 ease-out">
      Sobre mí
      <span class="block h-1 w-20 bg-cyan-500 mt-2 rounded mx-auto"></span>
    </h2>
    
    <!-- Párrafo -->
    <p class="sobre-item opacity-0 translate-y-10 text-gray-800 text-xl leading-relaxed mb-8 transition-all duration-1000 ease-out">
      Soy <span class="font-semibold text-cyan-600">Said Carrillo</span>, un desarrollador de software con experiencia en la creación de sistemas web modernos, adaptativos y orientados a resultados. Mi enfoque se basa en crear soluciones limpias, funcionales y con excelente experiencia de usuario.
    </p>

    <!-- Lista -->
    <ul class="space-y-5 text-lg text-gray-700 text-left max-w-xl mx-auto">
      <li class="sobre-item flex items-start gap-3 opacity-0 translate-y-10 transition-all duration-1000 ease-out">
        <span class="text-cyan-500 text-xl">✔️</span> +2 años de experiencia en desarrollo web
      </li>
      <li class="sobre-item flex items-start gap-3 opacity-0 translate-y-10 transition-all duration-1000 ease-out">
        <span class="text-cyan-500 text-xl">✔️</span> Experto en PHP, Java, SQL y Tailwind CSS
      </li>
      <li class="sobre-item flex items-start gap-3 opacity-0 translate-y-10 transition-all duration-1000 ease-out">
        <span class="text-cyan-500 text-xl">✔️</span> Experiencia trabajando con Postman y consumo de APIs REST
      </li>
      <li class="sobre-item flex items-start gap-3 opacity-0 translate-y-10 transition-all duration-1000 ease-out">
        <span class="text-cyan-500 text-xl">✔️</span> Conocimiento en desarrollo de aplicaciones móviles con Android Studio
      </li>
      <li class="sobre-item flex items-start gap-3 opacity-0 translate-y-10 transition-all duration-1000 ease-out">
        <span class="text-cyan-500 text-xl">✔️</span> Creación de aplicaciones de escritorio usando NetBeans y Java
      </li>
      <li class="sobre-item flex items-start gap-3 opacity-0 translate-y-10 transition-all duration-1000 ease-out">
        <span class="text-cyan-500 text-xl">✔️</span> Manejo básico de Node.js para desarrollo backend
      </li>
      <li class="sobre-item flex items-start gap-3 opacity-0 translate-y-10 transition-all duration-1000 ease-out">
        <span class="text-cyan-500 text-xl">✔️</span> Apasionado por aprender tecnologías como React y Laravel
      </li>
      <li class="sobre-item flex items-start gap-3 opacity-0 translate-y-10 transition-all duration-1000 ease-out">
        <span class="text-cyan-500 text-xl">✔️</span> Capacidad para liderar proyectos desde cero
      </li>
    </ul>
    
  </div>
</section>

<script>
  // Animar los elementos uno por uno
  const sobreItems = document.querySelectorAll(".sobre-item");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        sobreItems.forEach((item, index) => {
          setTimeout(() => {
            item.classList.remove("opacity-0", "translate-y-10");
            item.classList.add("opacity-100", "translate-y-0");
          }, index * 600); // delay entre elementos (200ms cada uno)
        });
      }
    });
  }, { threshold: 0.2 });

  if (sobreItems.length > 0) {
    observer.observe(sobreItems[0]); // observar el primero para disparar la animación
  }
</script>


	
	<section class="bg-gray-100 py-10">
  <div class="max-w-6xl mx-auto px-4">
    <h3 class="text-2xl font-semibold text-center text-gray-800 mb-8">Tecnologías que uso</h3>

    <div class="overflow-hidden relative">
      <div class="flex animate-marquee space-x-12">
        <!-- Tarjetas originales -->
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" alt="Java" class="w-16 h-16">
          <span class="mt-2 text-gray-700">Java</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="PHP" class="w-16 h-16">
          <span class="mt-2 text-gray-700">PHP</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="CSS" class="w-16 h-16">
          <span class="mt-2 text-gray-700">CSS</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="SQL" class="w-16 h-16">
          <span class="mt-2 text-gray-700">SQL</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn-icons-png.flaticon.com/512/5968/5968705.png" alt="Postman" class="w-16 h-16">
          <span class="mt-2 text-gray-700">Postman</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/typescript/typescript-original.svg" alt="TypeScript" class="w-16 h-16">
          <span class="mt-2 text-gray-700">TypeScript</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript" class="w-16 h-16">
          <span class="mt-2 text-gray-700">JavaScript</span>
        </div>

        <!-- Duplicado para efecto bucle -->
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" alt="Java" class="w-16 h-16">
          <span class="mt-2 text-gray-700">Java</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="PHP" class="w-16 h-16">
          <span class="mt-2 text-gray-700">PHP</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="CSS" class="w-16 h-16">
          <span class="mt-2 text-gray-700">CSS</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="SQL" class="w-16 h-16">
          <span class="mt-2 text-gray-700">SQL</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn-icons-png.flaticon.com/512/5968/5968705.png" alt="Postman" class="w-16 h-16">
          <span class="mt-2 text-gray-700">Postman</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/typescript/typescript-original.svg" alt="TypeScript" class="w-16 h-16">
          <span class="mt-2 text-gray-700">TypeScript</span>
        </div>
        <div class="flex flex-col items-center min-w-[120px]">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript" class="w-16 h-16">
          <span class="mt-2 text-gray-700">JavaScript</span>
        </div>
      </div>
    </div>
  </div>
</section>

	
	
	
	<section id="proyectos" class="bg-white py-20 px-6">
  <div class="max-w-7xl mx-auto">
    <h2 class="proyecto-item opacity-0 translate-y-10 text-4xl font-bold text-gray-900 mb-12 text-center transition-all duration-[1500ms] ease-out">
      Proyectos Destacados
    </h2>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10 mb-16">
      <!-- Proyecto 1 -->
      <div class="proyecto-item border rounded-xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-500 bg-gradient-to-tr from-white to-cyan-50 transform hover:-translate-y-1 hover:scale-105 opacity-0 translate-y-10 transition-all duration-[1500ms] ease-out">
        <h3 class="text-2xl font-semibold text-cyan-600 mb-4">Sistema de Gestión para Tienda de Celulares</h3>
        <p class="text-gray-700 mb-6 leading-relaxed">
          Desarrollo completo de sistema de inventario, ventas y facturación electrónica (SRI Ecuador) con PHP MVC, MySQL, Bootstrap y AdminLTE.
        </p>
        <p class="text-sm text-gray-500 italic">Tecnologías: PHP, MySQL, Bootstrap, AdminLTE, TCPDF, XML, MVC</p>
      </div>

      <!-- Proyecto 2 -->
      <div class="proyecto-item border rounded-xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-500 bg-gradient-to-tr from-white to-cyan-50 transform hover:-translate-y-1 hover:scale-105 opacity-0 translate-y-10 transition-all duration-[1500ms] ease-out">
        <h3 class="text-2xl font-semibold text-cyan-600 mb-4">Sistema Web para Restaurante Familiar</h3>
        <p class="text-gray-700 mb-6 leading-relaxed">
          Plataforma para gestión de pedidos, conexión con cocina, ventas y generación de facturas. Interfaz clara para meseros y control financiero básico.
        </p>
        <p class="text-sm text-gray-500 italic">Tecnologías: PHP, MySQL, JavaScript, AJAX, APIs REST, MVC</p>
      </div>

      <!-- Proyecto 3 -->
      <div class="proyecto-item border rounded-xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-500 bg-gradient-to-tr from-white to-cyan-50 transform hover:-translate-y-1 hover:scale-105 opacity-0 translate-y-10 transition-all duration-[1500ms] ease-out">
        <h3 class="text-2xl font-semibold text-cyan-600 mb-4">Sistema de Gestión para Avicultura</h3>
        <p class="text-gray-700 mb-6 leading-relaxed">
          Registro y control de mortalidad, consumo de alimento y stock en avicultura con reportes semanales para toma de decisiones más eficiente.
        </p>
        <p class="text-sm text-gray-500 italic">Tecnologías: PHP, MySQL, JavaScript, AJAX, APIs REST, MVC</p>
      </div>
    </div>

    <!-- Estadísticas -->
    <div class="estadisticas grid grid-cols-3 gap-12 text-center max-w-4xl mx-auto opacity-0 translate-y-10 transition-all duration-[1500ms] ease-out">
      <div>
        <h4 class="text-5xl font-extrabold text-cyan-600 mb-2 counter" data-target="2">0</h4>
        <p class="text-gray-700 font-semibold">Clientes Felices</p>
      </div>
      <div>
        <h4 class="text-5xl font-extrabold text-cyan-600 mb-2 counter" data-target="1453">0</h4>
        <p class="text-gray-700 font-semibold">Horas de Soporte</p>
      </div>
      <div>
        <h4 class="text-5xl font-extrabold text-cyan-600 mb-2 counter" data-target="1">0</h4>
        <p class="text-gray-700 font-semibold">Equipo de Trabajo</p>
      </div>
    </div>
  </div>
</section>

<script>
  const proyectoItems = document.querySelectorAll(".proyecto-item");
  const estadisticas = document.querySelector(".estadisticas");

  const observerProyectos = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        proyectoItems.forEach((item, index) => {
          setTimeout(() => {
            item.classList.remove("opacity-0", "translate-y-10");
            item.classList.add("opacity-100", "translate-y-0");
          }, index * 600); // cada div aparece con 400ms de diferencia
        });

        // Animar estadísticas después de todos los proyectos
        setTimeout(() => {
          estadisticas.classList.remove("opacity-0", "translate-y-10");
          estadisticas.classList.add("opacity-100", "translate-y-0");
        }, proyectoItems.length * 400 + 200); // un poquito después del último proyecto
      }
    });
  }, { threshold: 0.3 });

  if (proyectoItems.length > 0) {
    observerProyectos.observe(proyectoItems[0]);
  }
</script>

	

	
<!-- Sección Sistemas con menú + galería -->
<section id="sistemas" class="bg-gray-50 py-16 px-4 sm:px-6">
  <div class="max-w-7xl mx-auto">
    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-10 text-center">Galería de Sistemas</h2>

    <!-- Menú -->
    <div class="flex flex-wrap justify-center gap-3 mb-8">
      <button class="btn-sistema w-full sm:w-auto text-center px-5 py-2 rounded-full bg-cyan-500 text-white font-semibold hover:bg-cyan-600 transition"
              data-sistema="tienda" aria-selected="true">Tienda Online</button>
      <button class="btn-sistema w-full sm:w-auto text-center px-5 py-2 rounded-full bg-gray-300 text-gray-700 font-semibold hover:bg-gray-400 transition"
              data-sistema="restaurante" aria-selected="false">Restaurante</button>
      <button class="btn-sistema w-full sm:w-auto text-center px-5 py-2 rounded-full bg-gray-300 text-gray-700 font-semibold hover:bg-gray-400 transition"
              data-sistema="avicultura" aria-selected="false">Avicultura</button>
      <button class="btn-sistema w-full sm:w-auto text-center px-5 py-2 rounded-full bg-gray-300 text-gray-700 font-semibold hover:bg-gray-400 transition"
              data-sistema="paginaliving" aria-selected="false">Pagina Web - LivinGood</button>
    </div>

    <!-- Contenedores de imágenes -->
    <div>
      <!-- Tienda Online -->
      <div class="galeria-sistema grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4" data-sistema="tienda">
        <img src="img/Captura de pantalla 2025-07-21 123615.png" alt="Tienda 1"
             class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/Captura de pantalla 2025-07-21 125353.png" alt="Tienda 2"
             class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/Captura de pantalla 2025-07-21 125556.png" alt="Tienda 3"
             class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/Captura de pantalla 2025-07-21 125204.png" alt="Tienda 4"
             class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/Captura de pantalla 2025-07-21 125746.png" alt="Tienda 5"
             class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
      </div>

      <!-- Restaurante -->
      <div class="galeria-sistema hidden grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4" data-sistema="restaurante">
        <img src="img/Captura de pantalla 2025-07-29 180247.png" alt="Restaurante 1"
             class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/Captura de pantalla 2025-07-29 180529.png" alt="Restaurante 2"
             class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/Captura de pantalla 2025-07-29 180721.png" alt="Restaurante 3"
             class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/Captura de pantalla 2025-07-29 180921.png" alt="Restaurante 4"
             class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
      </div>

      <!-- Avicultura -->
      <div class="galeria-sistema hidden grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4" data-sistema="avicultura">
        <img src="img/1.png" alt="Avicultura 1" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/2.png" alt="Avicultura 2" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/3.png" alt="Avicultura 3" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/4.png" alt="Avicultura 4" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/5.png" alt="Avicultura 5" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/6.png" alt="Avicultura 6" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/7.png" alt="Avicultura 7" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/8.png" alt="Avicultura 8" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
      </div>

      <!-- Página Web -->
      <div class="galeria-sistema hidden grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4" data-sistema="paginaliving">
        <img src="img/p1.png" alt="Página 1" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/p2.png" alt="Página 2" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/p3.png" alt="Página 3" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
        <img src="img/p4.png" alt="Página 4" class="cursor-pointer rounded-lg shadow-md hover:shadow-xl transition transform hover:scale-105" />
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div id="modal-img" class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center p-4 hidden z-50 overflow-auto">
    <img id="modal-img-src" src="" alt="Imagen ampliada" class="max-w-full max-h-[85vh] rounded-lg shadow-lg" />
    <button id="modal-close" class="absolute top-4 right-4 text-white text-4xl font-bold hover:text-cyan-400 transition">&times;</button>
  </div>
</section>




	<section id="servicios" class="py-20 bg-gradient-to-br from-cyan-50 to-white">
  <div class="max-w-7xl mx-auto px-6">
    <!-- Título -->
    <h2 id="serviciosTitle" class="text-4xl font-bold text-center text-gray-800 mb-16 opacity-0 translate-y-10 transition-all duration-[1500ms] ease-out">
      Servicios
    </h2>

    <!-- Tarjetas de Servicio -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
      <!-- Tarjeta 1 -->
      <div class="servicio-card group relative bg-white p-8 rounded-3xl shadow-lg transition-transform transform hover:-translate-y-2 hover:shadow-2xl duration-300 opacity-0 translate-y-10">
        <div class="bg-cyan-100 text-cyan-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M3 10h11M9 21V3m11 11h-4m0 0l-2-2m2 2l2-2"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Landing Pages</h3>
        <p class="text-gray-600">Diseño de páginas responsivas y atractivas para convertir visitas en clientes.</p>
      </div>

      <!-- Tarjeta 2 -->
      <div class="servicio-card group relative bg-white p-8 rounded-3xl shadow-lg transition-transform transform hover:-translate-y-2 hover:shadow-2xl duration-300 opacity-0 translate-y-10">
        <div class="bg-green-100 text-green-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M12 4v16m8-8H4" />
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Optimización SEO</h3>
        <p class="text-gray-600">Mejora de posicionamiento en buscadores para mayor visibilidad en Google.</p>
      </div>

      <!-- Tarjeta 3 -->
      <div class="servicio-card group relative bg-white p-8 rounded-3xl shadow-lg transition-transform transform hover:-translate-y-2 hover:shadow-2xl duration-300 opacity-0 translate-y-10">
        <div class="bg-yellow-100 text-yellow-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M11 11V9a4 4 0 014-4 4 4 0 014 4v2M3 20h18"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Soporte Técnico</h3>
        <p class="text-gray-600">Ayuda con dominios, correos, errores en sitios web y servidores.</p>
      </div>

      <!-- Tarjeta 4 -->
      <div class="servicio-card group relative bg-white p-8 rounded-3xl shadow-lg transition-transform transform hover:-translate-y-2 hover:shadow-2xl duration-300 opacity-0 translate-y-10">
        <div class="bg-indigo-100 text-indigo-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M4 6h16M4 12h16M4 18h7" />
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Frontend Básico</h3>
        <p class="text-gray-600">Interfaces modernas con Bootstrap, JavaScript y animaciones interactivas.</p>
      </div>

      <!-- Tarjeta 5 -->
      <div class="servicio-card group relative bg-white p-8 rounded-3xl shadow-lg transition-transform transform hover:-translate-y-2 hover:shadow-2xl duration-300 opacity-0 translate-y-10">
        <div class="bg-pink-100 text-pink-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Mantenimiento Web</h3>
        <p class="text-gray-600">Actualizaciones, backups, correcciones, optimización de carga.</p>
      </div>

      <!-- Tarjeta 6 -->
      <div class="servicio-card group relative bg-white p-8 rounded-3xl shadow-lg transition-transform transform hover:-translate-y-2 hover:shadow-2xl duration-300 opacity-0 translate-y-10">
        <div class="bg-red-100 text-red-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M5 13l4 4L19 7" />
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Sistemas Web</h3>
        <p class="text-gray-600">Login, roles, CRUD, reportes, base de datos y seguridad.</p>
      </div>

      <!-- Tarjeta 7 -->
      <div class="servicio-card group relative bg-white p-8 rounded-3xl shadow-lg transition-transform transform hover:-translate-y-2 hover:shadow-2xl duration-300 opacity-0 translate-y-10">
        <div class="bg-blue-100 text-blue-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M3 3h18v18H3V3z" />
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Tiendas Online</h3>
        <p class="text-gray-600">Catálogo, carrito, pagos, gestión de productos y administración.</p>
      </div>

      <!-- Tarjeta 8 -->
      <div class="servicio-card group relative bg-white p-8 rounded-3xl shadow-lg transition-transform transform hover:-translate-y-2 hover:shadow-2xl duration-300 opacity-0 translate-y-10">
        <div class="bg-purple-100 text-purple-600 w-12 h-12 flex items-center justify-center rounded-full mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M15 10l4.553 2.276A2 2 0 0121 14.118V19a2 2 0 01-2 2H5a2 2 0 01-2-2v-4.882a2 2 0 011.447-1.842L9 10" />
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Integración de APIs</h3>
        <p class="text-gray-600">Pagos, notificaciones, login externo y servicios de terceros.</p>
      </div>

      <!-- Tarjeta 9 -->
      <div class="servicio-card group relative bg-white p-8 rounded-3xl shadow-lg transition-transform transform hover:-translate-y-2 hover:shadow-2xl duration-300 opacity-0 translate-y-10">
        <div class="bg-gray-200 text-gray-800 w-12 h-12 flex items-center justify-center rounded-full mb-4">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M3 4a1 1 0 011-1h4.586a1 1 0 01.707.293l1.414 1.414A1 1 0 0012.414 5H20a1 1 0 011 1v13a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
          </svg>
        </div>
        <h3 class="text-xl font-bold mb-2 text-gray-800">Despliegue Web</h3>
        <p class="text-gray-600">Publicación de proyectos en servidores, dominios y certificados SSL.</p>
      </div>
    </div>
  </div>
</section>

<script>
  const servicioCards = document.querySelectorAll(".servicio-card");
  const serviciosTitle = document.getElementById("serviciosTitle");

  const observerServicios = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        // Animar título
        serviciosTitle.classList.remove("opacity-0", "translate-y-10");
        serviciosTitle.classList.add("opacity-100", "translate-y-0");

        // Animar tarjetas con retraso
        servicioCards.forEach((card, index) => {
          setTimeout(() => {
            card.classList.remove("opacity-0", "translate-y-10");
            card.classList.add("opacity-100", "translate-y-0");
          }, index * 650); // cada tarjeta aparece con 250ms de diferencia
        });
      }
    });
  }, { threshold: 0.2 });

  observerServicios.observe(serviciosTitle);
</script>

	

	
	
	
	
	
<section id="contacto" class="py-20 bg-gradient-to-b from-gray-100 to-white">
  <div class="max-w-6xl mx-auto text-center px-4">
    <h2 class="text-4xl font-bold text-gray-800 mb-4 animate-pulse">Contáctame</h2>
    <p class="text-gray-600 mb-12 text-lg">¿Tienes un proyecto en mente? Escríbeme por cualquiera de estas vías y estaré encantado de ayudarte.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
      
      <!-- WhatsApp -->
      <a href="https://wa.me/593993192011" target="_blank"
         class="group bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transform hover:-translate-y-2 transition duration-300 cursor-pointer">
        <div class="flex flex-col items-center">
          <img src="img/whastapp.png" alt="WhatsApp"
               class="w-12 h-12 mb-3 group-hover:animate-bounce transition">
          <p class="text-gray-800 font-medium">WhatsApp</p>
        </div>
      </a>

      <!-- Instagram -->
      <a href="https://www.instagram.com/s4id_scv/" target="_blank"
         class="group bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transform hover:-translate-y-2 transition duration-300 cursor-pointer">
        <div class="flex flex-col items-center">
          <img src="img/instagram.png" alt="Instagram"
               class="w-12 h-12 mb-3 group-hover:scale-110 transition duration-300">
          <p class="text-gray-800 font-medium">Instagram</p>
        </div>
      </a>

      <!-- LinkedIn -->
      <a href="https://www.linkedin.com/in/said-carrillo-541bb2357/" target="_blank"
         class="group bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transform hover:-translate-y-2 transition duration-300 cursor-pointer">
        <div class="flex flex-col items-center">
          <img src="img/145807.png" alt="LinkedIn"
               class="w-12 h-12 mb-3 group-hover:rotate-6 transition duration-300">
          <p class="text-gray-800 font-medium">LinkedIn</p>
        </div>
      </a>

      <!-- Correo -->
      <a href="mailto:csaid9340@gmail.com"
         class="group bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transform hover:-translate-y-2 transition duration-300 cursor-pointer">
        <div class="flex flex-col items-center">
          <img src="img/correo.png" alt="Correo"
               class="w-12 h-12 mb-3 group-hover:animate-pulse transition duration-300">
          <p class="text-gray-800 font-medium">Correo</p>
        </div>
      </a>
    </div>
  </div>
</section>


	
	
 <script src="JS/portafolio.js"></script>
</body>

</html>
