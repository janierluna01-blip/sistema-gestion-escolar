<?php 
include "conexion.php";


if (isset($_POST["add"])) {

    $stmt = $conexion->prepare(
        "INSERT INTO inscripciones (EstudianteID, GradoID, AnioEscolar, FechaInscripcion)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "iiis",
        $_POST["estudiante"],
        $_POST["grado"],
        $_POST["anio"],
        $_POST["fecha"]
    );

    $stmt->execute();
}


if (isset($_GET["del"])) {
    $stmt = $conexion->prepare("DELETE FROM inscripciones WHERE InscripcionID = ?");
    $stmt->bind_param("i", $_GET["del"]);
    $stmt->execute();
}


$res = $conexion->query("SELECT * FROM inscripciones ORDER BY InscripcionID DESC");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inscripciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">


<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">REGISTRO DE INSCRIPCIONES</h2>

<a href="gestionestudiantes.php" class="btn btn-secondary mb-3">🏠︎ Inicio</a>

<hr>


<h4>Agregar Inscripción</h4>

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
        <label>Año Escolar</label>
        <input type="number" class="form-control" name="anio" required>
    </div>

    <div class="col-md-4">
        <label>Fecha de Inscripción</label>
        <input type="date" class="form-control" name="fecha" required>
    </div>

    <div class="col-12">
        <button class="btn btn-primary" name="add">Agregar</button>
    </div>

</form>


<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>EstudianteID</th>
        <th>GradoID</th>
        <th>Año Escolar</th>
        <th>Fecha</th>
        
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["InscripcionID"] ?></td>
        <td><?= $r["EstudianteID"] ?></td>
        <td><?= $r["GradoID"] ?></td>
        <td><?= $r["AnioEscolar"] ?></td>
        <td><?= $r["FechaInscripcion"] ?></td>

        
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>