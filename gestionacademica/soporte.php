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


  <!-- SOPORTE TÉCNICO -->
  <section id="soporte" class="card">
    <h2>Soporte Técnico</h2>
    <p>Si tienes problemas para usar el sistema, nuestro equipo de soporte puede ayudarte.</p>
    <ul>
      <li>Correo: janierluna01@gmail.com</li>
      <li>Teléfono: +505 86270244</li>
      <li>Horario: Lunes a Viernes 8:00 - 17:00</li>
      <li>FAQ y ayuda rápida dentro del sistema</li>
    </ul>
  </section>

 