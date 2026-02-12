<?php 
include "conexion.php";


//---------------------------------------------
// ELIMINAR
//---------------------------------------------
if (isset($_GET["del"])) {

    $stmt = $conexion->prepare("DELETE FROM grados WHERE GradoID = ?");
    $stmt->bind_param("i", $_GET["del"]);
    $stmt->execute();
}

//---------------------------------------------
// CONSULTAR
//---------------------------------------------
$res = $conexion->query(
    "SELECT * FROM grados ORDER BY GradoID DESC"
);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Grados</title>
    <link rel="stylesheet" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">

<!-- LOGO -->
<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">REGISTRO DE GRADOS</h2>

<a href="edit.info2.php" class="btn btn-secondary mb-3">🏠︎ Salir</a>

<hr>

<!-- TABLA -->
<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre del Grado</th>
        <th>Acción</th>
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["GradoID"] ?></td>
        <td><?= $r["NombreGrado"] ?></td>

        <td>
            <a class="btn btn-danger btn-sm"
               onclick="return confirm('¿Eliminar este grado?')"
               href="?del=<?= $r['GradoID'] ?>">
               Eliminar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>
