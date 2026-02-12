<!DOCTYPE html><html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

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
    }* { box-sizing: border-box; margin: 0; padding: 0; }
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
  padding: 1.2rem 3rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.brand {
  display: flex;
  align-items: center;
  gap: 12px;
}

.brand img {
  width: 52px;
  height: 52px;
  border-radius: 50%;
  background: #fff;
  padding: 6px;
}

nav a {
  color: #fff;
  text-decoration: none;
  margin-left: 24px;
  font-weight: 500;
  opacity: .9;
}

nav a:hover { opacity: 1; text-decoration: underline; }

/* HERO */
.hero {
  display: grid;
  grid-template-columns: 1.2fr 1fr;
  gap: 2.5rem;
  padding: 4rem 3rem;
  align-items: center;
}

.hero h1 {
  font-size: 2.8rem;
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
  background: url('img/imagen.jpg') center/cover;
  height: 360px;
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

.card {
  background: var(--card);
  padding: 2rem;
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}

.card h3 { margin-bottom: .5rem; }
.card p { color: var(--muted); }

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
<body>  <header>
  
    <nav>

    <div class="hero-actions">
          <a href="ver.editar.php" class="btn-primary">↶ Salir</a>
        </div>
    </nav>
  </header>  <main>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar informacion de Estudiante</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        html, body {
            height: 50%;
            margin: 0;
            padding: 0 !important;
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
<div class="container">
    <div class="menu-card">
        <img src="logo/images.png" class="logo-escuela" alt="UNP Logo">
        <h2 class="menu-title mt-3"> GESTION DE ESTUDIANTES</h2>
        <hr>
        <div class="list-group">
            <a class="list-group-item list-group-item-action" href="edit.padres.php">🡆👨🏻‍💼Padres</a>
            <a class="list-group-item list-group-item-action" href="edit.estudiantes.php">🡆📘Estudiantes</a>
            <a class="list-group-item list-group-item-action" href="edit.grados.php">🡆🏫Grados</a>
            <a class="list-group-item list-group-item-action" href="edit.inscripciones.php">🡆📝 Inscripciones</a>
            <a class="list-group-item list-group-item-action" href="edit.asistensia.php">🡆 📅Asistencia</a>
            <a class="list-group-item list-group-item-action" href="edit.evaluaciones.php">🡆🧠 Evaluaciones</a>
            <a class="list-group-item list-group-item-action" href="edit.calificaciones.php">🡆📊 Calificaciones</a>

            
        </div>
        </div>
    </div>
</div>


