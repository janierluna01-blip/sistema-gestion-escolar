<?php 
include "conexion.php";

//---------------------------------------------
// AGREGAR
//---------------------------------------------
if (isset($_POST["add"])) {

    $stmt = $conexion->prepare(
        "INSERT INTO grados (NombreGrado) VALUES (?)"
    );

    $stmt->bind_param("s", $_POST["nombre"]);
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
    <title>Grados</title>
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

<a href="gestionestudiantes.php" class="btn btn-secondary mb-3">🏠︎ Inicio</a>

<hr>

<!-- FORMULARIO -->
<h4>Agregar Grado</h4>

<form method="post" class="row g-3 mb-4">

    <div class="col-md-12">
        <label>Nombre del grado</label>
        <input class="form-control" name="nombre" required>
    </div>

    <div class="col-12">
        <button class="btn btn-primary" name="add">Agregar</button>
    </div>

</form>

<!-- TABLA -->
<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre del Grado</th>
       
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["GradoID"] ?></td>
        <td><?= $r["NombreGrado"] ?></td>

        
    </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>
