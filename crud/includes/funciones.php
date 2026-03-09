<?php

/*
* Funcion de Obtener Usuarios
*/
function obtener_usuarios() {

    try {

        require 'database.php';

        $db = conectarDB(); // CONEXIÓN

        $sql = "SELECT * FROM usuarios";

        $consulta = mysqli_query($db, $sql);

        return $consulta;

    } catch (\Throwable $th) {
        var_dump($th);
    }

}


/*
* Funcion de Insertar Usuario
*/
function insertar_usuario($datos) {

    try {

        require 'database.php';

        $db = conectarDB(); // CONEXIÓN

        $sql = "INSERT INTO usuarios
        (nombre, apellido, email, telefono, direccion, ciudad, pais, fecha_nacimiento, genero)

        VALUES
        ('$datos[nombre]',
        '$datos[apellido]',
        '$datos[email]',
        '$datos[telefono]',
        '$datos[direccion]',
        '$datos[ciudad]',
        '$datos[pais]',
        '$datos[fecha]',
        '$datos[genero]')";

        $consulta = mysqli_query($db, $sql);

        return $consulta;

    } catch (\Throwable $th) {
        var_dump($th);
    }

}


/*
* Funcion de Obtener Usuario por ID
*/
function obtener_usuario($id){

    try{

        require 'database.php';

        $db = conectarDB(); // CONEXIÓN

        $sql = "SELECT * FROM usuarios WHERE id = $id";

        $consulta = mysqli_query($db,$sql);

        $usuario = mysqli_fetch_assoc($consulta);

        return $usuario;

    }catch (\Throwable $th){
        var_dump($th);
    }

}


/*
* Funcion de Editar Usuario
*/
function editar_usuario($datos){

    try{

        require 'database.php';

        $db = conectarDB(); // CONEXIÓN

        $sql = "UPDATE usuarios SET

        nombre='$datos[nombre]',
        apellido='$datos[apellido]',
        email='$datos[email]',
        telefono='$datos[telefono]',
        direccion='$datos[direccion]',
        ciudad='$datos[ciudad]',
        pais='$datos[pais]',
        fecha_nacimiento='$datos[fecha]',
        genero='$datos[genero]'

        WHERE id='$datos[id]'";

        $consulta = mysqli_query($db,$sql);

        return $consulta;

    }catch (\Throwable $th){
        var_dump($th);
    }

}


/*
* Funcion de Eliminar Usuario
*/
function eliminar_usuario($id){

    try{

        require 'database.php';

        $db = conectarDB(); // CONEXIÓN

        $sql = "DELETE FROM usuarios WHERE id = $id";

        $consulta = mysqli_query($db,$sql);

        return $consulta;

    }catch (\Throwable $th){
        var_dump($th);
    }

}