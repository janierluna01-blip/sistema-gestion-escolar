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
    <title>Editar Inscripciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">


<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">REGISTRO DE INSCRIPCIONES</h2>

<a href="edit.info2.php" class="btn btn-secondary mb-3">🏠︎ Salir</a>

<hr>



<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>EstudianteID</th>
        <th>GradoID</th>
        <th>Año Escolar</th>
        <th>Fecha</th>
        <th>Acción</th>
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["InscripcionID"] ?></td>
        <td><?= $r["EstudianteID"] ?></td>
        <td><?= $r["GradoID"] ?></td>
        <td><?= $r["AnioEscolar"] ?></td>
        <td><?= $r["FechaInscripcion"] ?></td>

        <td>
            <a class="btn btn-danger btn-sm"
               onclick="return confirm('¿Eliminar inscripción?')"
               href="?del=<?= $r['InscripcionID'] ?>">
               Eliminar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>