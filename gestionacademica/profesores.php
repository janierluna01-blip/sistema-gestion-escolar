<?php 
include "conexion.php";

//---------------------------------------------
// AGREGAR
//---------------------------------------------
if (isset($_POST["add"])) {

    $sql = "INSERT INTO profesores (Nombre, Apellido, Email, Telefono)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(
        "ssss",
        $_POST["nombre"],
        $_POST["apellido"],
        $_POST["email"],
        $_POST["telefono"]
    );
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
    <title>Profesores</title>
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
<button onclick="history.back()" class="btn btn-secondary mb-3">🏠︎ Inicio</button>

<hr>

<!-- FORMULARIO AGREGAR -->
<h4>Agregar Profesor</h4>

<form method="post" class="row g-3 mb-4">

    <div class="col-md-6">
        <label>Nombre</label>
        <input class="form-control" name="nombre" required>
    </div>

    <div class="col-md-6">
        <label>Apellido</label>
        <input class="form-control" name="apellido" required>
    </div>

    <div class="col-md-6">
        <label>Email</label>
        <input class="form-control" name="email">
    </div>

    <div class="col-md-6">
        <label>Teléfono</label>
        <input class="form-control" name="telefono">
    </div>

    <div class="col-12">
        <button class="btn btn-primary" name="add">Agregar</button>
    </div>

</form>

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
       
    </tr>

<?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r["ProfesorID"] ?></td>
        <td><?= $r["Nombre"] ?></td>
        <td><?= $r["Apellido"] ?></td>
        <td><?= $r["Email"] ?></td>
        <td><?= $r["Telefono"] ?></td>

       
    </tr>

   
        </div>
    </div>

   
<?php endwhile; ?>

</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
