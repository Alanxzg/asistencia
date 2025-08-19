<?php
include("../connection.php");
$con = connection();

$id = $_GET['id'];

$sql = "DELETE FROM estudiantes WHERE id='$id'";
$query = mysqli_query($con, $sql);

if($query){
    header("Location: index.php");
} else {
    echo "Error al eliminar estudiante";
}
?>
