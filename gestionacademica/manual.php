<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIGAU – Sistema</title>
<style>
  :root {
    --primary: #0b5ed7;
    --secondary: #0a3d91;
    --accent: #f4b400;
    --bg: #f5f7fb;
    --text: #1f2937;
    --muted: #6b7280;
    --card: #ffffff;
    --radius: 16px;
    --shadow: 0 10px 25px rgba(0,0,0,.08);
  }

  * { box-sizing: border-box; margin:0; padding:0; }
  body {
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg);
    color: var(--text);
    line-height:1.6;
  }

  header {
    background: linear-gradient(120deg,var(--secondary),var(--primary));
    color:#fff;
    padding:1.2rem 2rem;
    display:flex;
    justify-content:space-between;
    align-items:center;
  }
  header a { color:#fff; text-decoration:none; margin-left:20px; font-weight:500; }
  header a:hover { text-decoration:underline; }

  main {
    max-width: 1000px;
    margin:2rem auto;
    padding:0 1rem;
  }

  h1,h2,h3 { margin-bottom:1rem; }
  h1 { font-size:2rem; }
  h2 { font-size:1.7rem; color:var(--primary); }
  h3 { font-size:1.3rem; }

  .card {
    background:var(--card);
    padding:2rem;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    margin-bottom:2rem;
  }

  .card p, .card li { color: var(--muted); }
  ul { list-style: disc inside; margin-top:1rem; }

  .btn-primary {
    display:inline-block;
    background:var(--primary);
    color:#fff;
    text-decoration:none;
    padding:10px 20px;
    border-radius:999px;
    margin-top:1rem;
    transition:0.3s;
  }
  .btn-primary:hover { background:var(--secondary); }

  /* Video Modal */
  #modal {
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(0,0,0,0.8);
    justify-content:center; align-items:center;
    z-index:1000;
  }
  #modal iframe { width:90%; max-width:900px; height:500px; border:none; border-radius:16px; }
  #modal button {
    position:absolute; top:-20px; right:-20px;
    background:red; color:#fff;
    border:none; border-radius:50%;
    width:40px; height:40px; font-size:18px;
    cursor:pointer;
  }

  footer {
    background:#0f172a; color:#cbd5f5;
    padding:2rem;
    text-align:center;
    margin-top:3rem;
    font-size:0.9rem;
  }

  @media(max-width:768px){
    h1 { font-size:1.6rem; }
    h2 { font-size:1.4rem; }
  }

</style>
</head>
<body>

<header>
  <strong>SIGAU – Sistema</strong>
  <nav>
    <a href="index.html">Inicio</a>
    <a href="#manual">Manual</a>
    <a href="#soporte">Soporte</a>
    <a href="#politicas">Políticas</a>
  </nav>
</header>

<main>

  <!-- MANUAL DE USUARIO -->
  <section id="manual" class="card">
    <h2>Manual de Usuario</h2>
    <p>Aprende a navegar y utilizar todas las funcionalidades del SIGAU.</p>
    <ul>
      <li>Registro de usuarios (estudiantes y docentes)</li>
      <li>Gestión de estudiantes y docentes</li>
      <li>Control de notas y actas académicas</li>
      <li>Generación de reportes y estadísticas</li>
      <li>Inscripción de materias y horarios</li>
      <li>Acceso a biblioteca digital</li>
    </ul>
    <button class="btn-primary" id="verManual">Ver Video Tutorial</button>
  </section>

  <!-- SOPORTE TÉCNICO -->
  <section id="soporte" class="card">
    <h2>Soporte Técnico</h2>
    <p>Si tienes problemas para usar el sistema, nuestro equipo de soporte puede ayudarte.</p>
    <ul>
      <li>Correo: soporte@universidad.edu</li>
      <li>Teléfono: +00 000 000 000</li>
      <li>Horario: Lunes a Viernes 8:00 - 17:00</li>
      <li>FAQ y ayuda rápida dentro del sistema</li>
    </ul>
  </section>

  <!-- POLÍTICAS DE SEGURIDAD -->
  <section id="politicas" class="card">
    <h2>Políticas de Seguridad</h2>
    <ul>
      <li>No compartas tu usuario ni contraseña</li>
      <li>Cambia tu contraseña periódicamente</li>
      <li>Solo accede desde dispositivos confiables</li>
      <li>Usa el sistema únicamente para fines académicos</li>
      <li>Reporta incidentes de seguridad de inmediato</li>
    </ul>
  </section>

</main>

<!-- Modal Video Manual -->
<div id="modal">
  <iframe id="videoManual" src="logo/WhatsApp Video 2025-11-22 at 6.58.27 PM.mp4" allowfullscreen></iframe>
  <button onclick="cerrarModal()">X</button>
</div>

<footer>
  © 2026 Universidad Nacional – Sistema de Gestión Académica
</footer>

<script>
  document.getElementById('verManual').onclick = function() {
    document.getElementById('modal').style.display = 'flex';
  }
  function cerrarModal(){
    document.getElementById('modal').style.display = 'none';
    document.getElementById('videoManual').src = document.getElementById('videoManual').src;
  }
</script>

</body>
</html>