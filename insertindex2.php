<?php

include 'conexion.php';


$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$contacto = $_POST['contacto'];

$sql = "INSERT INTO pacientes (nombre, cedula, contacto) 
VALUES ('$nombre', '$cedula', '$contacto')";

if($conn->query($sql) === TRUE){
    echo "Nuevo registro creado exitosamente";
    header("refresh:2;url=index2.html");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>