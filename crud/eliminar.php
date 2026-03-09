<?php

require 'includes/database.php';

$db = conectarDB();

$id = $_GET['id'];

$query = "DELETE FROM usuarios WHERE id = $id";

mysqli_query($db,$query);

header('Location: index.php');