<?php

require 'includes/database.php';

$db = conectarDB();

$id = $_GET['id'];

$query = "SELECT * FROM usuarios WHERE id = $id";
$resultado = mysqli_query($db,$query);
$usuario = mysqli_fetch_assoc($resultado);

if($_SERVER['REQUEST_METHOD'] === 'POST'){

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$ciudad = $_POST['ciudad'];

$query = "UPDATE usuarios SET
nombre='$nombre',
apellido='$apellido',
email='$email',
telefono='$telefono',
ciudad='$ciudad'
WHERE id = $id";

mysqli_query($db,$query);

header('Location: index.php');

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Editar Usuario</title>
<link rel="stylesheet" href="build/css/styles.css">
</head>

<body>

<h1>Editar Usuario</h1>

<form method="POST">

<label>Nombre</label>
<input type="text" name="nombre" id="nombre" value="<?php echo $usuario['nombre']; ?>">

<label>Apellido</label>
<input type="text" name="apellido" id="apellido" value="<?php echo $usuario['apellido']; ?>">

<label>Email</label>
<input type="email" name="email" id="email" value="<?php echo $usuario['email']; ?>">

<label>Teléfono</label>
<input type="text" name="telefono" id="telefono" value="<?php echo $usuario['telefono']; ?>">

<label>Ciudad</label>
<input type="text" name="ciudad" id="ciudad" value="<?php echo $usuario['ciudad']; ?>">

<input type="submit" value="Actualizar">

</form>

<script src="build/validacion.js"></script>

</body>
</html>