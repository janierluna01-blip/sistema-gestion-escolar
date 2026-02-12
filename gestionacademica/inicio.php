<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>www.sitemasunp.edu.ni</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0 !important;
        }

        body {
            background-image: url("1111.jpg");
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

       

        

        .menu-card {
            max-width: 900px;
            width: 100%;
            margin: auto;
            margin-top: 40px;
            padding: 20px;
            border-radius: 15px;
            background: white !important;
            box-shadow: 0px 5px 20px rgba(21, 255, 0, 0.2);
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
            color: #020d6bff;
            font-weight: bold;

            /* ANIMACION */
            animation: fadeIn 1.2s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .logo-escuela {
            width: 200px;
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
            color: #d400ffff;
            margin-top: 10px;
            margin-bottom: 50px;

            /* ANIMACION */
            animation: fadeIn 1.4s ease;
        }


       
    </style>
</head>






<div class="container">
    <div class="menu-card">

        <img src="logo/images.png" class="logo-escuela" alt="UNP Logo">
        <h2 class="menu-title mt-3"> SISTEMA DE GESTION ACADEMICA UNP</h2>
        <hr>

        <div class="list-group">
            <div class="section-title">Pagina oficial:
              <a class="btn btn-primary" href="https://accounts.google.com/signin/chrome/sync?ssp=1&continue=https%3A%2F%2Fwww.google.com%2F&theme=mn">🌐www.unp.edu.ni.com</a>      
            </div>
             <div class="section-title">Sistema
                
             </div>
            <a class="btn btn-primary" href="index.php">Ingresar al sistema</a>
        
    </div>
           




       






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.addEventListener("scroll", function () {
    let scrollY = window.scrollY;
    let maxScroll = 200;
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
