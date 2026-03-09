<?php

require 'includes/database.php';

$db = conectarDB();

if($_SERVER['REQUEST_METHOD'] === 'POST'){

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$ciudad = $_POST['ciudad'];

$query = "INSERT INTO usuarios(nombre,apellido,email,telefono,ciudad)
VALUES('$nombre','$apellido','$email','$telefono','$ciudad')";

mysqli_query($db,$query);

header('Location: index.php');

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Agregar Usuario</title>
<link rel="stylesheet" href="build/css/styles.css">
</head>

<body>

<h1>Agregar Usuario</h1>

<form method="POST">

<label>Nombre</label>
<input type="text" name="nombre" id="nombre">

<label>Apellido</label>
<input type="text" name="apellido" id="apellido">

<label>Email</label>
<input type="email" name="email" id="email">

<label>Teléfono</label>
<input type="text" name="telefono" id="telefono">

<label>Ciudad</label>
<input type="text" name="ciudad" id="ciudad">

<input type="submit" value="Guardar">

</form>

<script src="build/js/validacion.js"></script>

</body>
</html>