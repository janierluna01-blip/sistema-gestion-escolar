<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión Académica</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: #fff;
            max-width: 420px;
            width: 100%;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        }

        .logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo img {
            width: 90px;
        }

        .logo h1 {
            color: #1e3c72;
            margin-top: 10px;
        }

        .logo span {
            font-size: 14px;
            color: #555;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-size: 14px;
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        input:focus {
            outline: none;
            border-color: #1e3c72;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: #1e3c72;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn-login:hover {
            background: #16305a;
        }

        .error {
            margin-top: 15px;
            color: red;
            text-align: center;
            display: none;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png">
        <h1>Sistema Académico</h1>
        <span>Colegio Primaria</span>
    </div>

    <h2>Inicio de Sesión</h2>

    <form onsubmit="login(event)">
        <div class="form-group">
            <label>Correo institucional</label>
            <input type="email" id="email" placeholder="admin@colegio.edu" required>
        </div>

        <div class="form-group">
            <label>Contraseña</label>
            <input type="password" id="password" placeholder="123456" required>
        </div>

        <button class="btn-login">Ingresar</button>
    </form>

    <div class="error" id="error">
        Correo o contraseña incorrectos
    </div>
</div>

<script>
    function login(e) {
        e.preventDefault();

        const email = document.getElementById("email").value;
        const password = document.getElementById("password").value;
        const error = document.getElementById("error");

        // USUARIOS DE PRUEBA
        if (email === "admin@colegio.edu" && password === "123456") {
            window.location.href = "dashboard.html";
        } else {
            error.style.display = "block";
        }
    }
</script>

</body>
</html>