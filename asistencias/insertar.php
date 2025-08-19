<?php
include("../connection.php");
$con = connection();

$id_estudiante = $_POST['id_estudiante'];
$estado = $_POST['estado'];
$fecha = date("Y-m-d");

$sql = "INSERT INTO asistencias (id_estudiante, fecha, estado) VALUES ('$id_estudiante', '$fecha', '$estado')";
$query = mysqli_query($con, $sql);

if($query){
    header("Location: index.php");
} else {
    echo "Error al registrar asistencia";
}
?>
