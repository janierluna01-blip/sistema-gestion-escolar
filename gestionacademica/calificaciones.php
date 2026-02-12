<?php 
include "conexion.php";

//--------------------------------------------------
// AGREGAR REGISTRO
//--------------------------------------------------
if (isset($_POST["add"])) {

    $stmt = $conexion->prepare("
        INSERT INTO calificaciones (EstudianteID, MateriaID, Periodo, Puntaje, FechaEvaluacion)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "iisss",
        $_POST["estudiante"],
        $_POST["materia"],     // AHORA ES materia (MateriaID)
        $_POST["periodo"],
        $_POST["puntaje"],
        $_POST["fecha"]
    );

    $stmt->execute();
}


//--------------------------------------------------
// CONSULTA
//--------------------------------------------------
$res = $conexion->query("SELECT * FROM calificaciones ORDER BY CalificacionID DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calificaciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">
<div class="container">

<!-- LOGO -->
<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">GESTIÓN DE CALIFICACIONES</h2>
<a href="gestionestudiantes.php" class="btn btn-secondary mb-3">🏠︎ Inicio</a>
<hr>

<!-- FORMULARIO -->
<h4>Agregar Calificación</h4>

<form method="post" class="row g-3 mb-4">

    <div class="col-md-2">
        <label>EstudianteID</label>
        <input class="form-control" name="estudiante" required>
    </div>

    <div class="col-md-2">
        <label>MateriaID</label> <!-- CORREGIDO -->
        <input class="form-control" name="materia" required>
    </div>

    <div class="col-md-3">
        <label>Periodo</label>
        <input class="form-control" name="periodo" required>
    </div>

    <div class="col-md-2">
        <label>Puntaje</label>
        <input type="number" step="0.01" class="form-control" name="puntaje" required>
    </div>

    <div class="col-md-3">
        <label>Fecha Evaluación</label>
        <input type="date" class="form-control" name="fecha" required>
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
        <th>MateriaID</th>
        <th>Periodo</th>
        <th>Puntaje</th>
        <th>Fecha Evaluación</th>
       
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["CalificacionID"] ?></td>
        <td><?= $r["EstudianteID"] ?></td>
        <td><?= $r["MateriaID"] ?></td>   <!-- CORREGIDO -->
        <td><?= $r["Periodo"] ?></td>
        <td><?= $r["Puntaje"] ?></td>
        <td><?= $r["FechaEvaluacion"] ?></td>

        
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</div>
</body>
</html>
