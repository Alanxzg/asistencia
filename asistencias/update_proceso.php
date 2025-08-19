<?php
include("../connection.php");
$con = connection();

$id = $_POST['id'];
$id_estudiante = $_POST['id_estudiante'];
$estado = $_POST['estado'];

$sql = "UPDATE asistencias SET id_estudiante='$id_estudiante', estado='$estado' WHERE id='$id'";
$query = mysqli_query($con, $sql);

if($query){
    header("Location: index.php");
} else {
    echo "Error al actualizar asistencia";
}
?>
