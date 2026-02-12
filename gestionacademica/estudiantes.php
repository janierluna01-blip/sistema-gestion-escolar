<?php  
include "conexion.php";  

// -----------------------------------------------------
// BUSCADOR
// -----------------------------------------------------
$buscar = "";
if (isset($_GET["buscar"])) {
    $buscar = $conexion->real_escape_string($_GET["buscar"]);
}

// -----------------------------------------------------
// AGREGAR
// -----------------------------------------------------
if (isset($_POST["add"])) {

    $stmt = $conexion->prepare(
        "INSERT INTO estudiantes (Nombre, Apellido, FechaNacimiento, Genero, Direccion, PadreID) 
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssi",
        $_POST["nombre"],
        $_POST["apellido"],
        $_POST["fecha"],
        $_POST["genero"],
        $_POST["direccion"],
        $_POST["padre"]
    );

    $stmt->execute();
}


// -----------------------------------------------------
// CONSULTA GENERAL + BUSCADOR
// -----------------------------------------------------
$sql = "SELECT * FROM estudiantes";

if ($buscar != "") {
    $sql .= " WHERE 
        EstudianteID LIKE '%$buscar%' OR 
        Nombre LIKE '%$buscar%' OR
        Apellido LIKE '%$buscar%' OR
        Genero LIKE '%$buscar%' OR
        Direccion LIKE '%$buscar%'";
}

$sql .= " ORDER BY EstudianteID DESC";

$res = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Estudiantes</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="p-4">

<div class="container">

<!-- LOGO -->
<div class="text-center mb-3">
    <img src="logo/images.png" style="width:170px;">
</div>

<h2 class="text-center">REGISTRO DE ESTUDIANTES</h2>

<a href="gestionestudiantes.php" class="btn btn-secondary mb-3">🏠︎ Salir</a>

<hr>



<!-- FORMULARIO -->
<h4>Agregar Estudiante</h4>

<form method="post" class="row g-3 mb-4">

    <div class="col-md-6">
        <label>Nombre</label>
        <input class="form-control" name="nombre" required>
    </div>

    <div class="col-md-6">
        <label>Apellido</label>
        <input class="form-control" name="apellido" required>
    </div>

    <div class="col-md-4">
        <label>Fecha de nacimiento</label>
        <input type="date" class="form-control" name="fecha" required>
    </div>

    <div class="col-md-4">
        <label>Género</label>
        <select class="form-control" name="genero">
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
        </select>
    </div>

    <div class="col-md-4">
        <label>PadreID</label>
        <input class="form-control" name="padre">
    </div>

    <div class="col-md-12">
        <label>Dirección</label>
        <input class="form-control" name="direccion">
    </div>

    <div class="col-12">
        <button class="btn btn-primary" name="add">Agregar</button>
    </div>

</form>

<!-- TABLA -->
<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>F. Nac.</th>
        <th>Género</th>
        <th>Dirección</th>
        <th>PadreID</th>
        
    </tr>

<?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["EstudianteID"] ?></td>
        <td><?= $r["Nombre"] ?></td>
        <td><?= $r["Apellido"] ?></td>
        <td><?= $r["FechaNacimiento"] ?></td>
        <td><?= $r["Genero"] ?></td>
        <td><?= $r["Direccion"] ?></td>
        <td><?= $r["PadreID"] ?></td>



<?php endwhile; ?>

</table>

</div>

</body>
</html>
