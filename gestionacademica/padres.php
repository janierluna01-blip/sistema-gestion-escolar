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
    <title>Padres</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">
<div class="container">

<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">GESTIÓN DE PADRES</h2>
<a href="gestionestudiantes.php" class="btn btn-secondary mb-3">🏠︎ Inicio</a>
<hr>

<h4>Agregar Padre</h4>

<form method="post" class="row g-3 mb-4">

    <div class="col-md-3">
        <label>Nombre</label>
        <input class="form-control" name="nombre" required>
    </div>

    <div class="col-md-3">
        <label>Apellido</label>
        <input class="form-control" name="apellido" required>
    </div>

    <div class="col-md-3">
        <label>Teléfono</label>
        <input class="form-control" name="telefono" required>
    </div>

    <div class="col-md-3">
        <label>Email</label>
        <input type="email" class="form-control" name="email" required>
    </div>

    <div class="col-12">
        <button class="btn btn-primary" name="add">Agregar</button>
    </div>

</form>


<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Telefono</th>
        <th>Email</th>
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["PadreID"] ?></td>
        <td><?= $r["Nombre"] ?></td>
        <td><?= $r["Apellido"] ?></td>
        <td><?= $r["Telefono"] ?></td>
        <td><?= $r["Email"] ?></td>

        
    </tr>
    <?php endwhile; ?>

</table>

</div>
</body>
</html>
