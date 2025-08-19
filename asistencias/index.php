<?php
include("../connection.php");
$con = connection();

// Obtener lista de estudiantes
$sql_estudiantes = "SELECT * FROM estudiantes";
$query_estudiantes = mysqli_query($con, $sql_estudiantes);

// Obtener asistencias registradas
$sql_asistencias = "SELECT a.id, e.nombre, e.apellido, a.fecha, a.estado 
                    FROM asistencias a 
                    INNER JOIN estudiantes e ON a.id_estudiante = e.id
                    ORDER BY a.fecha DESC";
$query_asistencias = mysqli_query($con, $sql_asistencias);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Asistencias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <!-- Formulario para marcar asistencia -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4>Registrar Asistencia</h4>
        </div>
        <div class="card-body">
            <form action="insertar.php" method="POST" class="row g-3">
                <div class="col-md-6">
                    <label for="id_estudiante" class="form-label">Estudiante</label>
                    <select name="id_estudiante" class="form-select" required>
                        <option value="">Seleccione un estudiante</option>
                        <?php while($est = mysqli_fetch_array($query_estudiantes)): ?>
                            <option value="<?= $est['id'] ?>"><?= $est['nombre'] . " " . $est['apellido'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="Presente">Presente</option>
                        <option value="Ausente">Ausente</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
    <div class="card-header">
        <h4>Registrar Asistencia</h4>
    </div>
    <div class="card-body">
        <form action="insertar.php" method="post" class="row g-3">
            <div class="col-md-6">
                <select name="id_estudiante" class="form-control" required>
                    <option value="">Seleccionar Estudiante</option>
                    <?php while($est = mysqli_fetch_array($query_estudiantes)): ?>
                        <option value="<?= $est['id'] ?>">
                            <?= $est['nombre'] . " " . $est['apellido'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <select name="estado" class="form-control" required>
                    <option value="Presente">Presente</option>
                    <option value="Ausente">Ausente</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100">Guardar</button>
            </div>
        </form>
    </div>
</div>


    <!-- Tabla de asistencias -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4>Asistencias Registradas</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Estudiante</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($query_asistencias)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['nombre'] . " " . $row['apellido'] ?></td>
                            <td><?= $row['fecha'] ?></td>
                            <td><?= $row['estado'] ?></td>
                            <td>
                                <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
