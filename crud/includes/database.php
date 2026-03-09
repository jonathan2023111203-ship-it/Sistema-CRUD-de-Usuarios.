<?php

function conectarDB(){

$db = mysqli_connect("localhost","root","","crud");

if(!$db){
echo "Error en la conexión";
exit;
}

return $db;

}