<?php 
include "conexion.php";


//---------------------------------------------
// ELIMINAR
//---------------------------------------------
if (isset($_GET["del"])) {
    $stmt = $conexion->prepare("DELETE FROM evaluaciones WHERE EvaluacionID = ?");
    $stmt->bind_param("i", $_GET["del"]);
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
    <title>Editar Evaluaciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">

<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">EDITAR EVALUACIONES</h2>

<a href="edit.info2.php" class="btn btn-secondary mb-3">🏠︎ Salir</a>

<hr>

<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre Evaluación</th>
        <th>Tipo</th>
        <th>Acción</th>
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["EvaluacionID"] ?></td>
        <td><?= $r["NombreEvaluacion"] ?></td>
        <td><?= $r["Tipo"] ?></td>

        <td>
            <a class="btn btn-danger btn-sm"
               onclick="return confirm('¿Eliminar evaluación?')"
               href="?del=<?= $r['EvaluacionID'] ?>">
               Eliminar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>
