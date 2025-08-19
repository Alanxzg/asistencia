<?php
include("../connection.php");
$con = connection();

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];

$sql = "INSERT INTO docentes (nombre, apellido, email, telefono) 
        VALUES ('$nombre', '$apellido', '$email', '$telefono')";
$query = mysqli_query($con, $sql);

if($query){
    header("Location: index.php");
} else {
    echo "Error al registrar docente";
}
?>
