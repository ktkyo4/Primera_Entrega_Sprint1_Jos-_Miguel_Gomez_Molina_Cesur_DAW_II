<?php

// Parametros de la base de datos
$host = "localhost";
$username = "root";
$password = "";
$db = "videojuegos_db"; //Nombre de la bdd
$connection = "";

// Conexion
try {
    $connection = new PDO("mysql:host=$host;dbname=$db", $username, $password);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Excepcion en caso de no conexion
} catch (PDOException $e) {
    echo "Could not connect: " . $e->getMessage();
}

?>