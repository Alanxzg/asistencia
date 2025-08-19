<?php
include("../connection.php");
$con = connection();

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];

$sql = "UPDATE docentes 
        SET nombre='$nombre', apellido='$apellido', email='$email', telefono='$telefono' 
        WHERE id='$id'";
$query = mysqli_query($con, $sql);

if($query){
    header("Location: index.php");
} else {
    echo "Error al actualizar docente";
}
?>
