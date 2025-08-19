<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal - Colegio Best </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-4">Bienvenido, <?= $_SESSION['usuario'] ?> </h3>
        <p><strong>Rol:</strong> <?= ucfirst($_SESSION['rol']) ?></p>

        <div class="row g-3">
            <?php if($_SESSION['rol'] == 'admin'): ?>
                <div class="col-md-6">
                    <a href="Docentes/index.php" class="btn btn-primary w-100">Gestionar Docentes</a>
                </div>
                <div class="col-md-6">
                    <a href="estudiantes/index.php" class="btn btn-success w-100">Gestionar Estudiantes</a>
                </div>
            <?php elseif($_SESSION['rol'] == 'docente'): ?>
                <div class="col-md-6">
                    <a href="estudiantes/index.php" class="btn btn-primary w-100">Ver Estudiantes</a>
                </div>
                <div class="col-md-6">
                    <a href="asistencias/index.php" class="btn btn-success w-100">Registrar Asistencias</a>
                </div>
            <?php endif; ?>

            <?php if($_SESSION['rol'] == 'admin'): ?>
    <div class="col-md-6">
        <a href="Docentes/index.php" class="btn btn-primary w-100">Gestionar Docentes</a>
    </div>
    <div class="col-md-6">
        <a href="estudiantes/index.php" class="btn btn-success w-100">Gestionar Estudiantes</a>
    </div>
<?php elseif($_SESSION['rol'] == 'docente'): ?>
    <div class="col-md-6">
        <a href="estudiantes/index.php" class="btn btn-primary w-100">Ver Estudiantes</a>
    </div>
    <div class="col-md-6">
        <a href="asistencias/index.php" class="btn btn-success w-100">Registrar Asistencias</a>
    </div>
<?php endif; ?>

        </div>

        <div class="mt-4">
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </div>
</div>

</body>
</html>
