<?php
include "conexion.php";

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];

$sql = "INSERT INTO proveedores (nombre, email, telefono)
        VALUES ('$nombre', '$email', '$telefono')";

$conn->query($sql);

header("Location: mostrar.php");
?>