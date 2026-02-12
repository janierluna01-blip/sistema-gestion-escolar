<?php 
include "conexion.php";



//---------------------------------------------
// ELIMINAR
//---------------------------------------------
if (isset($_GET["del"])) {

    $sql = "DELETE FROM profesores WHERE ProfesorID = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $_GET["del"]);
    $stmt->execute();
}

//---------------------------------------------
// EDITAR
//---------------------------------------------
if (isset($_POST["edit"])) {

    $sql = "UPDATE profesores SET 
        Nombre=?, Apellido=?, Email=?, Telefono=? 
        WHERE ProfesorID=?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "ssssi",
        $_POST["nombre"],
        $_POST["apellido"],
        $_POST["email"],
        $_POST["telefono"],
        $_POST["id"]
    );
    $stmt->execute();
}

//---------------------------------------------
// BUSCAR
//---------------------------------------------
$busqueda = "";
$where = "";

if (isset($_GET["q"]) && $_GET["q"] != "") {
    $busqueda = $_GET["q"];
    $where = "WHERE Nombre LIKE '%$busqueda%' OR Apellido LIKE '%$busqueda%'";
}

//---------------------------------------------
// CONSULTAR LISTA
//---------------------------------------------
$sql = "SELECT * FROM profesores $where ORDER BY ProfesorID DESC";
$res = $conexion->query($sql);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Profesores</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">

<!-- LOGO -->
<div class="text-center mb-3">
    <img src="logo/images.png" alt="Logo" style="width:180px;">
</div>

<h2 class="text-center">REGISTRO DE PROFESORES</h2>

<!-- BOTÓN VOLVER -->
<button onclick="history.back()" class="btn btn-secondary mb-3">🏠︎ Salir</button>

<hr>



<!-- BUSCADOR -->
<form class="mb-3" method="get">
    <input class="form-control" name="q" placeholder="Buscar profesor..." value="<?= $busqueda ?>">
</form>

<!-- TABLA -->
<table class="table table-bordered table-striped">

    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Acción</th>
    </tr>

<?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["ProfesorID"] ?></td>
        <td><?= $r["Nombre"] ?></td>
        <td><?= $r["Apellido"] ?></td>
        <td><?= $r["Email"] ?></td>
        <td><?= $r["Telefono"] ?></td>

        <td>

            <!-- VER -->
            <button type="button" class="btn btn-info btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#ver<?= $r['ProfesorID'] ?>">Ver</button>

            <!-- EDITAR -->
            <button type="button" class="btn btn-warning btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#edit<?= $r['ProfesorID'] ?>">Editar</button>

            <!-- ELIMINAR -->
            <a onclick="return confirm('¿Eliminar profesor?')"
               class="btn btn-danger btn-sm"
               href="?del=<?= $r['ProfesorID'] ?>">Eliminar</a>

        </td>
    </tr>

    <!-- MODAL VER -->
    <div class="modal fade" id="ver<?= $r['ProfesorID'] ?>">
        <div class="modal-dialog">
            <div class="modal-content p-3">
                <h4>Información del Profesor</h4>
                <hr>

                <p><b>ID:</b> <?= $r['ProfesorID'] ?></p>
                <p><b>Nombre:</b> <?= $r['Nombre'] ?></p>
                <p><b>Apellido:</b> <?= $r['Apellido'] ?></p>
                <p><b>Email:</b> <?= $r['Email'] ?></p>
                <p><b>Teléfono:</b> <?= $r['Telefono'] ?></p>

                <button type="button" class="btn btn-secondary mt-3" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- MODAL EDITAR -->
    <div class="modal fade" id="edit<?= $r['ProfesorID'] ?>">
        <div class="modal-dialog">
            <div class="modal-content p-3">

                <form method="post">

                    <h4>Editar Profesor</h4>
                    <hr>

                    <input type="hidden" name="id" value="<?= $r['ProfesorID'] ?>">

                    <label>Nombre</label>
                    <input class="form-control mb-2" name="nombre" value="<?= $r['Nombre'] ?>">

                    <label>Apellido</label>
                    <input class="form-control mb-2" name="apellido" value="<?= $r['Apellido'] ?>">

                    <label>Email</label>
                    <input class="form-control mb-2" name="email" value="<?= $r['Email'] ?>">

                    <label>Teléfono</label>
                    <input class="form-control mb-2" name="telefono" value="<?= $r['Telefono'] ?>">

                    <button class="btn btn-primary" name="edit">Guardar</button>

                </form>

            </div>
        </div>
    </div>

<?php endwhile; ?>

</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
