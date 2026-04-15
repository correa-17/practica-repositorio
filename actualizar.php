<?php
include "conexion.php";

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];

$sql = "UPDATE proveedores SET 
        nombre='$nombre',
        email='$email',
        telefono='$telefono'
        WHERE id=$id";

$conn->query($sql);

header("Location: mostrar.php");
?>