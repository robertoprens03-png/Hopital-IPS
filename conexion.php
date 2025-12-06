<?php

$conn = new mysqli('localhost', 'root','', 'Hospital');

if($conn ->connect_error){
    die('conexion fallida:' . $conn->connect_error);
}

echo "Conexión exitosa";


?>