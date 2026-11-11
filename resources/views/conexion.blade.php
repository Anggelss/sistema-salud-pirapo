<?php
$host = "localhost";
$user = "root";
$password = ""; // Déjalo vacío si usas XAMPP por defecto
$database = "proyecto_centro_salud";

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error en la conexión a la base de datos: " . $conexion->connect_error);
}

// Configurar conjunto de caracteres
$conexion->set_charset("utf8mb4");
?>