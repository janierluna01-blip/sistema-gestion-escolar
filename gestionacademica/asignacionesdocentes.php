<?php 
include "conexion.php";


if (isset($_POST["add"])) {

    $stmt = $conexion->prepare("
        INSERT INTO asignacionesdocentes (ProfesorID, MateriaID, GradoID)
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param(
        "iii",
        $_POST["profesor"],
        $_POST["materia"],
        $_POST["grado"]
    );

    $stmt->execute();
}


if (isset($_GET["del"])) {

    $stmt = $conexion->prepare("DELETE FROM asignacionesdocentes WHERE AsignacionID = ?");
    $stmt->bind_param("i", $_GET["del"]);
    $stmt->execute();
}


$res = $conexion->query("SELECT * FROM asignacionesdocentes ORDER BY AsignacionID DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignaciones Docentes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<div class="container">


<div class="text-center mb-3">
    <img src="logo/images.png" style="width:160px;">
</div>

<h2 class="text-center">ASIGNACIÓN DE DOCENTES</h2>
<a href="prueva.php" class="btn btn-secondary mb-3">🏠︎ Inicio</a>
<hr>


<h4>Nueva Asignación</h4>

<form method="post" class="row g-3 mb-4">

    <div class="col-md-4">
        <label>ProfesorID</label>
        <input type="number" name="profesor" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>MateriaID</label>
        <input type="number" name="materia" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label>GradoID</label>
        <input type="number" name="grado" class="form-control" required>
    </div>

    <div class="col-12">
        <button name="add" class="btn btn-primary">Agregar Asignación</button>
    </div>

</form>



<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>ProfesorID</th>
        <th>MateriaID</th>
        <th>GradoID</th>
       
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["AsignacionID"] ?></td>
        <td><?= $r["ProfesorID"] ?></td>
        <td><?= $r["MateriaID"] ?></td>
        <td><?= $r["GradoID"] ?></td>

       
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</div>
</body>
</html>
