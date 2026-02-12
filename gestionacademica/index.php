<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>UNP-Gestion Académica</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        html, body {
            height: 50%;
            margin: 0;
            padding: 0 !important;
        }

        body {
            background-image: url("logo/trasfondo.webp");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            transition: background 0.3s ease;

            /* ANIMACION */
            animation: fadeInBody 1s ease-in-out;
        }

        @keyframes fadeInBody {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        #fade-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: white;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s linear;
            z-index: -1;
        }

        .menu-card {
            max-width: 900px;
            width: 90%;
            margin: auto;
            margin-top: 40px;
            padding: 25px;
            border-radius: 15px;
            background: white !important;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.20);
            transition: background 0.3s, color 0.3s;

            /* ANIMACION */
            animation: slideUp 0.7s ease-out;
        }

        @keyframes slideUp {
            from { transform: translateY(40px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .menu-title {
            text-align: center;
            color: #0d6efd;
            font-weight: bold;

            /* ANIMACION */
            animation: fadeIn 1.2s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .logo-escuela {
            width: 150px;
            height: auto;
            display: block;
            margin: auto;

            /* ANIMACION */
            animation: popIn 0.8s ease;
        }

        @keyframes popIn {
            from { transform: scale(0.5); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .section-title {
            font-weight: bold;
            color: #268719ff;
            margin-top: 20px;
            margin-bottom: 10px;

            /* ANIMACION */
            animation: fadeIn 1.4s ease;
        }

        footer {
            margin-top: 40px;
            margin-bottom: 20px; 
            animation: fadeIn 1.5s ease;
        }

        /* ANIMACION LISTA */
        .list-group-item {
            opacity: 0;
            animation: fadeInItem 0.7s forwards;
        }

        .list-group-item:nth-child(1) { animation-delay: 0.1s; }
        .list-group-item:nth-child(2) { animation-delay: 0.2s; }
        .list-group-item:nth-child(3) { animation-delay: 0.3s; }
        .list-group-item:nth-child(4) { animation-delay: 0.4s; }
        .list-group-item:nth-child(5) { animation-delay: 0.5s; }
        .list-group-item:nth-child(6) { animation-delay: 0.6s; }
        .list-group-item:nth-child(7) { animation-delay: 0.7s; }

        @keyframes fadeInItem {
            from { opacity: 0; transform: translateX(-15px); }
            to { opacity: 1; transform: translateX(0); }
        }

        #fab {
            position: fixed;
            top: 20px;
            left: 20px;
            width: 55px;
            height: 55px;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            border: none;
            font-size: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            cursor: pointer;
            transition: 0.2s;
            z-index: 1000;

            animation: fadeIn 1.3s ease;
        }

        #fab.hide {
            display: none !important;
        }

        #fab:hover {
            transform: scale(1.1) rotate(5deg);
        }

        #sideMenu {
            position: fixed;
            left: -260px;
            top: 0;
            width: 250px;
            height: 100%;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(5px);
            box-shadow: 4px 0 12px rgba(0,0,0,0.2);
            padding: 20px;
            transition: left 0.3s ease;
            z-index: 999;
        }

        #sideMenu.active {
            left: 0;

            /* ANIMACION */
            animation: slideRight 0.4s ease-out;
        }

        @keyframes slideRight {
            from { transform: translateX(-40px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        #sideMenu a {
            display: block;
            padding: 12px;
            margin-bottom: 10px;
            background: #eaeaea;
            border-radius: 10px;
            text-decoration: none;
            color: black;
            font-weight: bold;
            transition: 0.15s;
            animation: fadeIn 1s ease;
        }

        #sideMenu a:hover {
            background: #0d6efd;
            color: white;
            transform: translateX(6px);
        }

        .dark {
            background-color: #121212 !important;
            background-image: none !important;
            color: white !important;
        }

        .dark #fade-bg {
            background-color: #000 !important;
        }

        .dark .menu-card {
            background: #1f1f1f !important;
            color: white !important;
            box-shadow: 0px 5px 20px rgba(255,255,255,0.1);
        }

        .dark .menu-title {
            color: #70b7ff !important;
        }

        .dark .section-title {
            color: #6dff6d !important;
        }

        .dark .list-group-item {
            background: #2b2b2b !important;
            border-color: #444 !important;
            color: white !important;
        }

        .dark .list-group-item:hover {
            background: #0d6efd !important;
        }

        .dark footer {
            color: white !important;
        }

        .dark #sideMenu {
            background: rgba(20,20,20,0.95) !important;
        }

        .dark #sideMenu a {
            background: #333 !important;
            color: white !important;
        }

        .dark #sideMenu a:hover {
            background: #0d6efd !important;
        }



    </style>
</head>


<body>

<div id="fade-bg"></div>

<div id="sideMenu">
    <h4><b>Menú</b></h4>

    <a href="#" data-bs-toggle="modal" data-bs-target="#manualModal">▸ Video manual de uso</a>

    <a href="#" id="themeBtn">☼ Cambiar Tema</a>

    <a href="#" data-bs-toggle="modal" data-bs-target="#infoModal"
       data-bs-toggle="tooltip" data-bs-placement="right"
       title="Información sobre el sistema y los desarrolladores">🛈︎ Información</a>

    <a href="#" data-bs-toggle="modal" data-bs-target="#helpModal">⍰ Ayuda</a>

    <a href="index.php">➜] Salir</a>
</div>

<button id="fab">☰</button>

<div class="container">
    <div class="menu-card">
                   <a class="btn btn-primary" href="inicio.php">➜] Salir del sistema</a>

    
        <img src="logo/images.png" class="logo-escuela" alt="UNP Logo">
        <h2 class="menu-title mt-3"> UNIVERSIDAD NASIONAL UNP CUR-BOACO</h2>
        <hr>

        <div class="list-group">

    
            <div class="section-title"> Gestión de Estudiantes</div>
            <a class="list-group-item list-group-item-action" href="padres.php">🡆👨🏻‍💼Padres</a>
            <a class="list-group-item list-group-item-action" href="estudiantes.php">🡆📘Estudiantes</a>
            <a class="list-group-item list-group-item-action" href="grados.php">🡆🏫Grados</a>
            <a class="list-group-item list-group-item-action" href="inscripciones.php">🡆📝 Inscripciones</a>
            <a class="list-group-item list-group-item-action" href="asistencia.php">🡆 📅Asistencia</a>
            <a class="list-group-item list-group-item-action" href="evaluaciones.php">🡆🧠 Evaluaciones</a>
            <a class="list-group-item list-group-item-action" href="calificaciones.php">🡆📊 Calificaciones</a>

            <div class="section-title"> Gestión de Profesores</div>
            <a class="list-group-item list-group-item-action" href="profesores.php">🡆👨‍🏫 Profesores</a>
            <a class="list-group-item list-group-item-action" href="asignacionesdocentes.php">🡆🗂️ Asignación Docentes</a>
            <a class="list-group-item list-group-item-action" href="materias.php">🡆📚 Materias</a>

        </div>
    </div>
</div>

<footer class="text-center mt-5 mb-3">
    <p>© 2025 Primaria UNP - Boaco. Todos los derechos reservados.</p>
</footer>


<div class="modal fade" id="manualModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Manual de Uso</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">

        <video width="100%" controls>
            <source src="logo/WhatsApp Video 2025-11-22 at 6.58.27 PM.mp4" type="video/mp4">
            Tu navegador no soporta video.
        </video>

      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="infoModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Información del Sistema y creadores</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><b>Sistema de Gestión Académica Primaria UNP - Boaco</b></p>
        <p>Este panel fue diseñado para facilitar la administración de:</p>

        <ul>
            <li>Estudiantes</li>
            <li>Padres</li>
            <li>Grados y Secciones</li>
            <li>Profesores</li>
            <li>Asistencia</li>
            <li>Evaluaciones y Calificaciones</li>
        </ul>

        <p><b>Versión:</b> 1.0.0</p>
        <p><b>Desarrollado por:</b> Estudiantes de ll año de ingenieria de computacion</p>
         <p><b>Creadores por:</b> Janier Luna. Neythan Isaac. Nathaly Medina. Ashsly Paola. Cristopher Espinoza</p>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="helpModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Centro de Ayuda</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <h6><b>Guía rápida</b></h6>
        <ul>
            <li>Use el menú principal para navegar entre módulos.</li>
            <li>Los registros pueden editarse y eliminarse desde cada tabla.</li>
            <li>El botón ☰ abre el menú lateral.</li>
        </ul>

        <h6><b>Problemas comunes y soluciones</b></h6>
        <ul>
            <li><b>No carga la página:</b> verifique conexión o reinicie XAMPP.</li>
            <li><b>No guarda datos:</b> revise la base de datos MySQL esté activa.</li>
            <li><b>No abre un enlace:</b> asegúrese que el archivo existe en la carpeta.</li>
        </ul>

        <h6><b>Contacto de soporte Tecnico</b></h6>
        <p>Correo: soporte.unp.boaco@gmail.com</p>
        <p>Teléfono: +505 82863453</p>

      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("scroll", function () {
    let scrollY = window.scrollY;
    let maxScroll = 180;
    let t = scrollY / maxScroll;
    if (t > 1) t = 1;
    document.getElementById("fade-bg").style.opacity = t;
});

document.getElementById("fab").addEventListener("click", function () {
    let menu = document.getElementById("sideMenu");
    menu.classList.toggle("active");

    if (menu.classList.contains("active")) {
        document.getElementById("fab").classList.add("hide");
    }
});

document.addEventListener("click", function(e) {
    let menu = document.getElementById("sideMenu");
    let fab = document.getElementById("fab");

    if (!menu.contains(e.target) && e.target !== fab) {
        menu.classList.remove("active");
        fab.classList.remove("hide");
    }
});

document.getElementById("themeBtn").addEventListener("click", function () {
    document.body.classList.toggle("dark");
});

var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
tooltipTriggerList.forEach(function (tooltipTriggerEl) {
  new bootstrap.Tooltip(tooltipTriggerEl)
});
</script>
 

</body>
</html>
 