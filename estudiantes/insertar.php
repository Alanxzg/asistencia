<?php
include("../connection.php");
$con = connection();

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$grado = $_POST['grado'];
$seccion = $_POST['seccion'];

$sql = "INSERT INTO estudiantes (nombre, apellido, grado, seccion) 
        VALUES ('$nombre', '$apellido', '$grado', '$seccion')";
$query = mysqli_query($con, $sql);

if($query){
    header("Location: index.php");
} else {
    echo "Error al registrar estudiante";
}
?>
