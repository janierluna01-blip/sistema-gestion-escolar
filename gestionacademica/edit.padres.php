<?php 
include "conexion.php";


if (isset($_POST["add"])) {

    $stmt = $conexion->prepare("
        INSERT INTO padres (Nombre, Apellido, Telefono, Email)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssss",
        $_POST["nombre"],
        $_POST["apellido"],
        $_POST["telefono"],
        $_POST["email"]
    );

    $stmt->execute();
}


if (isset($_GET["del"])) {
    $stmt = $conexion->prepare("DELETE FROM padres WHERE PadreID = ?");
    $stmt->bind_param("i", $_GET["del"]);
    $stmt->execute();
}

$res = $conexion->query("SELECT * FROM padres ORDER BY PadreID DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Padres</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">
<div class="container">

<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">GESTIÓN DE PADRES</h2>
<a href="edit.info2.php" class="btn btn-secondary mb-3">🏠︎ Salir</a>
<hr>



<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Telefono</th>
        <th>Email</th>
        <th>Acción</th>
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["PadreID"] ?></td>
        <td><?= $r["Nombre"] ?></td>
        <td><?= $r["Apellido"] ?></td>
        <td><?= $r["Telefono"] ?></td>
        <td><?= $r["Email"] ?></td>

        <td>
            <a class="btn btn-danger btn-sm"
               onclick="return confirm('¿Eliminar este padre?')"
               href="?del=<?= $r['PadreID'] ?>">
               Eliminar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</div>
</body>
</html>
