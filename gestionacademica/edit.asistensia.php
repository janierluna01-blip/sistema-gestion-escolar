<?php 
include "conexion.php";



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
    <title>Editar Asistencia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">

<!-- LOGO -->
<div class="text-center mb-3">
    <img src="logo/images.png" style="width:170px;">
</div>

<h2 class="text-center">EDITAR ASISTENCIA</h2>

<a href="edit.info2.php" class="btn btn-secondary mb-3">🏠︎ Salir</a>

<hr>


<!-- TABLA -->
<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>EstudianteID</th>
        <th>GradoID</th>
        <th>Fecha</th>
        <th>Estado</th>
        <th>Acción</th>
    </tr>

<?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["AsistenciaID"] ?></td>
        <td><?= $r["EstudianteID"] ?></td>
        <td><?= $r["GradoID"] ?></td>
        <td><?= $r["Fecha"] ?></td>
        <td><?= $r["Estado"] ?></td>

        <td>
            <a onclick="return confirm('¿Eliminar este registro?')" 
               class="btn btn-danger btn-sm" 
               href="?del=<?= $r['AsistenciaID'] ?>">
               Eliminar
            </a>
        </td>
    </tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>
