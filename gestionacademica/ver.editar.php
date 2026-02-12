<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Ver y editar registros</title>
<style>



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
  gap: 0px;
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
  line-height: 2.6;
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
  max-width: 50px;
}

.hero-actions a {
  display: inline-block;
  padding: 1px 20px;
  border-radius: 99px;
  text-decoration: none;
  margin-right: 50px;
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
@media (max-width: 9px) {
  .hero { grid-template-columns: 1fr; }
  nav { display: none; }
  footer { grid-template-columns: 1fr; }
  .modules ul { columns: 1; }
}
</style>
</head>
<body>
  <main>
    </style>
</head>
<body>
  <header>
    
  
  
  <div class="brand">
      
  <div class="hero-actions">
          <a href="principal.php" class="btn-primary">↩ Salir</a>
        </div>
  </div>
    <nav>
  
    </nav>
  </header>
    <section class="hero">
     
        
      </div>
      <div class="hero-image"></div>
    </section>

    <section>
      <div class="section-title">
        <h2>Ver y Editar informacion</h2>
        <p>Todo lo que un sistema académico universitario moderno debe incluir</p>
      </div>


      
     
      
      <div class="grid">
        <div class="card" onclick="window.location.href='edit.info.php'">
          <h3>Editar Tabla Dosentes</h3>
          <p>Editar la informacion del registro de dosentes, editar, ver, eliminar.</p>
        </div>
       
        
        <div class="card" onclick="window.location.href='edit.info2.php'">
          <h3>Editar Tabla Estudiantes</h3>
          <p>Editar la informacion del registro de estudiantes, editar, ver, eliminar.</p>
        </div>
      </div>
    </section>

   