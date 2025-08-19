<?php
include("../connection.php");

$con = connection();

$id = $_GET["id"];
$sql = "SELECT * FROM estudiantes WHERE id='$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Editar Estudiante</h4>
        </div>
        <div class="card-body">
            <form action="update.php" method="post" class="row g-3">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <div class="col-md-6">
                    <input type="text" name="nombre" class="form-control" value="<?= $row['nombre'] ?>" required>
                </div>
                <div class="col-md-6">
                    <input type="text" name="apellido" class="form-control" value="<?= $row['apellido'] ?>" required>
                </div>
                <div class="col-md-6">
                    <input type="email" name="correo" class="form-control" value="<?= $row['correo'] ?>" required>
                </div>
                <div class="col-md-6">
                    <input type="text" name="telefono" class="form-control" value="<?= $row['telefono'] ?>">
                </div>
                <div class="col-12">
                    <input type="submit" value="Actualizar" class="btn btn-success w-100">
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
