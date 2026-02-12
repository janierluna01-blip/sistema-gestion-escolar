<?php 
include "conexion.php";

//---------------------------------------------
// AGREGAR
//---------------------------------------------
if (isset($_POST["add"])) {

    $stmt = $conexion->prepare(
        "INSERT INTO asistencia (EstudianteID, GradoID, Fecha, Estado)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "iiss",
        $_POST["estudiante"],
        $_POST["grado"],
        $_POST["fecha"],
        $_POST["estado"]
    );

    $stmt->execute();
}

//---------------------------------------------
// ELIMINAR
//---------------------------------------------
if (isset($_GET["del"])) {
    $stmt = $conexion->prepare("DELETE FROM asistencia WHERE AsistenciaID = ?");
    $stmt->bind_param("i", $_GET["del"]);
    $stmt->execute();
}

//---------------------------------------------
// CONSULTAR
//---------------------------------------------
$res = $conexion->query("SELECT * FROM asistencia ORDER BY AsistenciaID DESC");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asistencia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">

<!-- LOGO -->
<div class="text-center mb-3">
    <img src="logo/images.png" style="width:170px;">
</div>

<h2 class="text-center">REGISTRO DE ASISTENCIA</h2>

<a href="gestionestudiantes.php" class="btn btn-secondary mb-3">🏠︎ Inicio</a>

<hr>

<!-- FORMULARIO -->
<h4>Agregar registro</h4>

<form method="post" class="row g-3 mb-4">

    <div class="col-md-4">
        <label>EstudianteID</label>
        <input class="form-control" name="estudiante" required>
    </div>

    <div class="col-md-4">
        <label>GradoID</label>
        <input class="form-control" name="grado" required>
    </div>

    <div class="col-md-4">
        <label>Fecha</label>
        <input type="date" class="form-control" name="fecha" required>
    </div>

    <div class="col-md-12">
        <label>Estado</label>
        <select class="form-control" name="estado">
            <option value="Presente">Presente</option>
            <option value="Ausente">Ausente</option>
            <option value="Tarde">Tarde</option>
        </select>
    </div>

    <div class="col-12">
        <button class="btn btn-primary" name="add">Agregar</button>
    </div>

</form>

<!-- TABLA -->
<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>EstudianteID</th>
        <th>GradoID</th>
        <th>Fecha</th>
        <th>Estado</th>
        
    </tr>

<?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["AsistenciaID"] ?></td>
        <td><?= $r["EstudianteID"] ?></td>
        <td><?= $r["GradoID"] ?></td>
        <td><?= $r["Fecha"] ?></td>
        <td><?= $r["Estado"] ?></td>

        
        </td>
    </tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>
