<?php 
include "conexion.php";


if (isset($_POST["add"])) {

    $stmt = $conexion->prepare(
        "INSERT INTO materias (NombreMateria)
         VALUES (?)"
    );

    $stmt->bind_param("s", $_POST["nombre"]);
    $stmt->execute();
}


if (isset($_GET["del"])) {
    $stmt = $conexion->prepare("DELETE FROM materias WHERE MateriaID = ?");
    $stmt->bind_param("i", $_GET["del"]);
    $stmt->execute();
}


$res = $conexion->query("SELECT * FROM materias ORDER BY MateriaID DESC");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Materias</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">

<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">MATERIAS</h2>

<a href="edit.info.php" class="btn btn-secondary mb-3">🏠︎ Salir</a>

<hr>



<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Acción</th>
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["MateriaID"] ?></td>
        <td><?= $r["NombreMateria"] ?></td>

        <td>
            <a class="btn btn-danger btn-sm"
               onclick="return confirm('¿Eliminar materia?')"
               href="?del=<?= $r['MateriaID'] ?>">
               Eliminar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>
