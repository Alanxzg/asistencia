<?php
include("../connection.php");
$con = connection();

$id = $_GET['id'];
$sql = "SELECT * FROM estudiantes WHERE id='$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Editar Estudiante</h3>
        <form action="update_proceso.php" method="POST" class="row g-3">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">

            <div class="col-md-3">
                <input type="text" name="nombre" class="form-control" value="<?= $row['nombre'] ?>" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="apellido" class="form-control" value="<?= $row['apellido'] ?>" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="grado" class="form-control" value="<?= $row['grado'] ?>" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="seccion" class="form-control" value="<?= $row['seccion'] ?>" required>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">Actualizar</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
