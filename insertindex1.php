<?php

include 'conexion.php';


$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$contacto = $_POST['contacto'];
$especialidad = $_POST['especialidad'];

$sql = "INSERT INTO doctores (nombre, cedula, contacto, especialidad) 
VALUES ('$nombre', '$cedula', '$contacto', '$especialidad')";

if($conn->query($sql) === TRUE){
    echo "Nuevo registro creado exitosamente";
    header("refresh:2;url=index1.html");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>