<?php

include 'conexion.php';


$nombre = $_POST['nombre'];

$sql = "INSERT INTO doctores (nombre) 
VALUES ('$nombre')";

if($conn->query($sql) === TRUE){
    echo "Nuevo registro creado exitosamente";
    header("refresh:2;url=index3.html");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>