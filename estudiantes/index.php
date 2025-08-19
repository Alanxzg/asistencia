<?php
include("../connection.php");
$con = connection();

// Consultar todos los estudiantes
$sql = "SELECT * FROM estudiantes";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Estudiantes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <!-- Formulario agregar estudiante -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4>Agregar Estudiante</h4>
        </div>
        <div class="card-body">
            <form action="insertar.php" method="POST" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="apellido" class="form-control" placeholder="Apellido" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="grado" class="form-control" placeholder="Grado" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="seccion" class="form-control" placeholder="Sección" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success w-100">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de estudiantes -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4>Lista de Estudiantes</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Grado</th>
                        <th>Sección</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($query)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['nombre'] ?></td>
                        <td><?= $row['apellido'] ?></td>
                        <td><?= $row['grado'] ?></td>
                        <td><?= $row['seccion'] ?></td>
                        <td>
                            <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div class="card mb-4">
    <div class="card-header">
        <h4>Agregar Estudiante</h4>
    </div>
    <div class="card-body">
        <form action="insertar.php" method="post" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="apellido" class="form-control" placeholder="Apellido" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="grado" class="form-control" placeholder="Grado" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="seccion" class="form-control" placeholder="Sección" required>
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-success w-100">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de estudiantes -->
<div class="card">
    <div class="card-header">
        <h4>Lista de Estudiantes</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Grado</th>
                    <th>Sección</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_array($query)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nombre'] ?></td>
                    <td><?= $row['apellido'] ?></td>
                    <td><?= $row['grado'] ?></td>
                    <td><?= $row['seccion'] ?></td>
                    <td>
                        <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

        </div>
    </div>

</div>

</body>
</html>
