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
// EDITAR
// -----------------------------------------------------
if (isset($_POST["edit"])) {

    $stmt = $conexion->prepare(
        "UPDATE estudiantes SET Nombre=?, Apellido=?, FechaNacimiento=?, Genero=?, Direccion=?, PadreID=? 
         WHERE EstudianteID=?"
    );

    $stmt->bind_param(
        "ssssssi",
        $_POST["nombre"],
        $_POST["apellido"],
        $_POST["fecha"],
        $_POST["genero"],
        $_POST["direccion"],
        $_POST["padre"],
        $_POST["id"]
    );

    $stmt->execute();
}

// -----------------------------------------------------
// ELIMINAR
// -----------------------------------------------------
if (isset($_GET["del"])) {
    $stmt = $conexion->prepare("DELETE FROM estudiantes WHERE EstudianteID = ?");
    $stmt->bind_param("i", $_GET["del"]);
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
<title>Editar Estudiantes</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="p-4">

<div class="container">

<!-- LOGO -->
<div class="text-center mb-3">
    <img src="logo/images.png" style="width:170px;">
</div>

<h2 class="text-center">INFORMCION DE ESTUDIANTES</h2>

<a href="edit.info2.php" class="btn btn-secondary mb-3">🏠︎ Salir</a>

<hr>

<!-- 🔍 BUSCADOR -->
<form method="get" class="input-group mb-4">
    <input 
        type="text" 
        class="form-control" 
        name="buscar" 
        placeholder="Buscar estudiante por nombre, apellido, ID, dirección..." 
        value="<?= $buscar ?>">
    <button class="btn btn-primary">Buscar</button>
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
        <th>Acción</th>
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

        <td>

            <!-- VER -->
            <button 
                class="btn btn-info btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#ver<?= $r["EstudianteID"] ?>">
                Ver
            </button>

            <!-- EDITAR -->
            <button 
                class="btn btn-warning btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#edit<?= $r["EstudianteID"] ?>">
                Editar
            </button>

            <!-- ELIMINAR -->
            <a onclick="return confirm('¿Eliminar este estudiante?')"
               class="btn btn-danger btn-sm"
               href="?del=<?= $r['EstudianteID'] ?>">
               Eliminar
            </a>

        </td>
    </tr>

    <!-- MODAL VER -->
    <div class="modal fade" id="ver<?= $r['EstudianteID'] ?>">
        <div class="modal-dialog">
            <div class="modal-content p-3">

                <h4>Información del Estudiante</h4>
                <p><b>ID:</b> <?= $r["EstudianteID"] ?></p>
                <p><b>Nombre:</b> <?= $r["Nombre"] ?></p>
                <p><b>Apellido:</b> <?= $r["Apellido"] ?></p>
                <p><b>Fecha:</b> <?= $r["FechaNacimiento"] ?></p>
                <p><b>Género:</b> <?= $r["Genero"] ?></p>
                <p><b>Dirección:</b> <?= $r["Direccion"] ?></p>
                <p><b>PadreID:</b> <?= $r["PadreID"] ?></p>

                <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR -->
    <div class="modal fade" id="edit<?= $r['EstudianteID'] ?>">
        <div class="modal-dialog">
            <div class="modal-content p-3">

                <h4>Editar Estudiante</h4>

                <form method="post">

                    <input type="hidden" name="id" value="<?= $r['EstudianteID'] ?>">

                    <label>Nombre</label>
                    <input class="form-control" name="nombre" value="<?= $r["Nombre"] ?>">

                    <label>Apellido</label>
                    <input class="form-control" name="apellido" value="<?= $r["Apellido"] ?>">

                    <label>Fecha Nacimiento</label>
                    <input type="date" class="form-control" name="fecha" value="<?= $r["FechaNacimiento"] ?>">

                    <label>Género</label>
                    <select class="form-control" name="genero">
                        <option <?= $r["Genero"]=="Masculino"?"selected":"" ?>>Masculino</option>
                        <option <?= $r["Genero"]=="Femenino"?"selected":"" ?>>Femenino</option>
                    </select>

                    <label>Dirección</label>
                    <input class="form-control" name="direccion" value="<?= $r["Direccion"] ?>">

                    <label>PadreID</label>
                    <input class="form-control" name="padre" value="<?= $r["PadreID"] ?>">

                    <br>
                    <button class="btn btn-warning" name="edit">Guardar Cambios</button>
                </form>

            </div>
        </div>
    </div>

<?php endwhile; ?>

</table>

</div>

</body>
</html>
