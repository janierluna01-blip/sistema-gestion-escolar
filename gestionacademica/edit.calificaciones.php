<?php 
include "conexion.php";


//--------------------------------------------------
// ELIMINAR
//--------------------------------------------------
if (isset($_GET["del"])) {
    $stmt = $conexion->prepare("DELETE FROM calificaciones WHERE CalificacionID = ?");
    $stmt->bind_param("i", $_GET["del"]);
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
    <title>Editar Calificaciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">
<div class="container">

<!-- LOGO -->
<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">GESTIÓN DE CALIFICACIONES</h2>
<a href="edit.info2.php" class="btn btn-secondary mb-3">🏠︎ Salir</a>
<hr>


<!-- TABLA -->
<table class="table table-bordered table-striped">

    <tr>
        <th>ID</th>
        <th>EstudianteID</th>
        <th>MateriaID</th>
        <th>Periodo</th>
        <th>Puntaje</th>
        <th>Fecha Evaluación</th>
        <th>Acción</th>
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["CalificacionID"] ?></td>
        <td><?= $r["EstudianteID"] ?></td>
        <td><?= $r["MateriaID"] ?></td>   <!-- CORREGIDO -->
        <td><?= $r["Periodo"] ?></td>
        <td><?= $r["Puntaje"] ?></td>
        <td><?= $r["FechaEvaluacion"] ?></td>

        <td>
            <a class="btn btn-danger btn-sm"
               onclick="return confirm('¿Eliminar esta calificación?')"
               href="?del=<?= $r['CalificacionID'] ?>">
               Eliminar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</div>
</body>
</html>
