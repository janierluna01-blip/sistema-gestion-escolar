<?php 
include "conexion.php";

//---------------------------------------------
// AGREGAR
//---------------------------------------------
if (isset($_POST["add"])) {

    $stmt = $conexion->prepare(
        "INSERT INTO evaluaciones (NombreEvaluacion, Tipo)
         VALUES (?, ?)"
    );

    $stmt->bind_param(
        "ss",
        $_POST["nombre"],
        $_POST["tipo"]
    );

    $stmt->execute();
}


//---------------------------------------------
// CONSULTAR
//---------------------------------------------
$res = $conexion->query("SELECT * FROM evaluaciones ORDER BY EvaluacionID DESC");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Evaluaciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">

<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">REGISTRO DE EVALUACIONES</h2>

<a href="gestionestudiantes.php" class="btn btn-secondary mb-3">🏠︎ Inicio</a>

<hr>

<h4>Agregar Evaluación</h4>

<form method="post" class="row g-3 mb-4">

    <div class="col-md-6">
        <label>Nombre de Evaluación</label>
        <input class="form-control" name="nombre" required>
    </div>

    <div class="col-md-6">
        <label>Tipo</label>
        <input class="form-control" name="tipo" required>
    </div>

    <div class="col-12">
        <button class="btn btn-primary" name="add">Agregar</button>
    </div>

</form>

<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre Evaluación</th>
        <th>Tipo</th>
    
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["EvaluacionID"] ?></td>
        <td><?= $r["NombreEvaluacion"] ?></td>
        <td><?= $r["Tipo"] ?></td>

        
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>
