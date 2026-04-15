<?php
include "conexion.php";

$id = $_POST['id'];
$nombre = $_POST['nombre'];

$sql = "UPDATE categoria SET nombre='$nombre' WHERE id=$id";

$conn->query($sql);

header("Location: mostrar.php");
?>