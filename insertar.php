<?php
include "conexion.php";

$nombre = $_POST['nombre'];

$sql = "INSERT INTO categoria (nombre)
        VALUES ('$nombre')";

$conn->query($sql);

header("Location: mostrar.php");
?>