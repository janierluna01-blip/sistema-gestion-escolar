<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>www.sistemagestionacademica.ni.com</title>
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
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
  color: var(--text);
  background: var(--bg);
  line-height: 1.6;
}

/* HEADER */
header {
  background: linear-gradient(120deg, var(--secondary), var(--primary));
  color: #fff;
  padding: 1.5rem 3rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.brand {
  display: flex;
  align-items: center;
  gap: 18px;
}

.brand img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: #ffffffff;
  padding: 0px;
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
  transition: transform 0.3s;
}

.brand img:hover {
  transform: scale(1.05);
}

.brand strong {
  font-size: 1.7rem;
  line-height: 1.2;
}

nav a {
  color: #fff;
  text-decoration: none;
  margin-left: 24px;
  font-weight: 500;
  opacity: .9;
}

nav a:hover { 
  opacity: 1; 
  text-decoration: underline; 
}

/* HERO */
.hero {
  display: grid;
  grid-template-columns: 1.2fr 1fr;
  gap: 2.5rem;
  padding: 4rem 3rem;
  align-items: center;
}

.hero h1 {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.hero p {
  color: var(--muted);
  margin-bottom: 2rem;
  max-width: 520px;
}

.hero-actions a {
  display: inline-block;
  padding: 14px 26px;
  border-radius: 999px;
  text-decoration: none;
  margin-right: 12px;
  font-weight: 600;
}

.btn-primary {
  background: var(--primary);
  color: #fff;
  box-shadow: var(--shadow);
}

.btn-outline {
  border: 2px solid var(--primary);
  color: var(--primary);
  background: #fff;
}

.hero-image {
  background: url('logo/foto.jpg') center/cover no-repeat;
  height: 400px;
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}

/* FEATURES */
section { padding: 3.5rem 3rem; }

.section-title {
  text-align: center;
  margin-bottom: 3rem;
}

.section-title h2 { font-size: 2.2rem; }
.section-title p { color: var(--muted); margin-top: .5rem; }

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 2rem;
}

/* TARJETAS INTERACTIVAS */
.card {
  background: var(--card);
  padding: 2rem;
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  cursor: pointer;
  transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
  text-align: center;
}
.card h3 { margin-bottom: .5rem; }
.card p { color: var(--muted); }

.card:hover {
  transform: translateY(-8px) scale(1.03);
  box-shadow: 0 15px 35px rgba(0,0,0,0.2);
  background: #f0f4ff;
}

/* MODULES */
.modules ul {
  list-style: none;
  columns: 2;
  margin-top: 1.5rem;
}

.modules li {
  margin-bottom: .6rem;
  padding-left: 1.2rem;
  position: relative;
}

.modules li::before {
  content: '✔';
  position: absolute;
  left: 0;
  color: var(--primary);
}

/* FOOTER */
footer {
  background: #0f172a;
  color: #cbd5f5;
  padding: 2.5rem 3rem;
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 2rem;
}

footer h4 { margin-bottom: .8rem; color: #fff; }
footer a { color: #cbd5f5; text-decoration: none; display: block; margin-bottom: .4rem; }
footer a:hover { text-decoration: underline; }

.copyright {
  grid-column: 1 / -1;
  text-align: center;
  margin-top: 2rem;
  font-size: .9rem;
  opacity: .8;
}

/* RESPONSIVE */
@media (max-width: 900px) {
  .hero { grid-template-columns: 1fr; }
  nav { display: none; }
  footer { grid-template-columns: 1fr; }
  .modules ul { columns: 1; }
}
</style>
</head>
<body>
  <header>
    <div class="brand">
      <img src="logo/images.png" alt="Logo Universidad" />
      <strong>Intituto Nacional – UNP</strong>
    </div>
    <nav>
      <a href="#">Inicio</a>
      <a href="#">Admisiones</a>
      <a href="#">Académico</a>
      <a href="#">Docentes</a>
      <a href="#">Estudiantes</a>
      <a href="#">Contacto</a>
    </nav>
  </header>

  <main>
    <section class="hero">
      <div>
        <h1>Sistema de Gestión Académico Primaria UNP</h1>
        <p>
          Somos un intituto comprometidos con la educasion profecional con los mejores dosentes y planes de estudio.
        <div class="hero-actions">
          <a href="ver.editar.php" class="btn-primary">Ver y Editar registro</a>
          <a href="sesión/sesión.html" class="btn-outline">Solicitar Información</a>
        </div>
      </div>
      <div class="hero-image"></div>
    </section>

    <section>
      <div class="section-title">
        <h2>Registro</h2>
        <p>Todo lo que un sistema académico universitario moderno debe incluir</p>
      </div>


      
     
      
      <div class="grid">
        <div class="card" onclick="window.location.href='prueva.php'">
          <h3>Gestión Dosentes</h3>
          <p>Mallas curriculares, planes de estudio, horarios, evaluaciones y actas.</p>
        </div>
       
        
        <div class="card" onclick="window.location.href='gestionestudiantes.php'">
          <h3>Gestion Estudiantes</h3>
          <p>Inscripciones, matrículas, historial académico y seguimiento estudiantil.</p>
        </div>
      </div>
    </section>

    <section class="modules">
      <div class="section-title">
        <h2>Módulos</h2>
        <p>⇆</p>
      </div>
      <div class="card">
        <ul>
          
          <li>Matrícula y Registro Académico</li>
          <li>Control de Notas</li>
          <li>Horarios y Aulas</li>
          <li>Reportes</li>
          <li>Seguridad y Auditoría</li>
          <li>Integración con plataformas virtuales</li>
          <li>Soporte y Mesa de Ayuda</li>
        </ul>
      </div>
    </section>
  </main>

  <footer>
    <div>
      <h4>Universidad</h4>
      <a href="#">Historia</a>
      <a href="#">Autoridades</a>
      <a href="#">Transparencia</a>
    </div>
    <div>
      <h4>Sistema</h4>
      <a href="manual.php">Manual de Usuario</a>
      <a href="soporte.php">Soporte Técnico</a>
      <a href="politicas.php">Políticas de Seguridad</a>
    </div>
    <div>
      <h4>Contacto</h4>
      <a href="#">🌐 soporte@universidad.edu</a>
      <a href="#">📞 +505 86270244</a>
      <a href="#">🏠 Campus Central</a>
    </div>
    <div class="copyright">
      © 2026 Universidad Nacional – Sistema de Gestión Académica
    </div>
  </footer>
</body>
</html>