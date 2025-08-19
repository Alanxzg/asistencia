<?php
include("../connection.php");
$con = connection();

$id = $_GET['id'];
$sql = "SELECT * FROM asistencias WHERE id='$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);

// Traer lista de estudiantes
$sql_estudiantes = "SELECT * FROM estudiantes";
$query_estudiantes = mysqli_query($con, $sql_estudiantes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Asistencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Editar Asistencia</h3>
        <form action="update_proceso.php" method="POST" class="row g-3">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            
            <div class="col-md-6">
                <label class="form-label">Estudiante</label>
                <select name="id_estudiante" class="form-select" required>
                    <?php while($est = mysqli_fetch_array($query_estudiantes)): ?>
                        <option value="<?= $est['id'] ?>" <?= ($est['id'] == $row['id_estudiante']) ? "selected" : "" ?>>
                            <?= $est['nombre']." ".$est['apellido'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select" required>
                    <option value="Presente" <?= ($row['estado'] == "Presente") ? "selected" : "" ?>>Presente</option>
                    <option value="Ausente" <?= ($row['estado'] == "Ausente") ? "selected" : "" ?>>Ausente</option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Actualizar</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
