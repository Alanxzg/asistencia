<?php
function connection() {
    $host = "localhost";
    $user = "root"; 
    $pass = "";    
    $db = "colegio_best";

    $connect = mysqli_connect($host, $user, $pass, $db);

    if(!$connect){
        die("Error en la conexión: " . mysqli_connect_error());
    }

    return $connect;
}
?>
