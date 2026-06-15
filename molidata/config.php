<?php
// config.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "molidata";

// 1. Conectar primero al servidor sin especificar la base de datos
$conexion = mysqli_connect($host, $user, $pass);

if (!$conexion) {
    die("<div style='color:red; padding:10px; background:#fdd;'>❌ Error de conexión al servidor: " . mysqli_connect_error() . "</div>");
}

// 2. Intentar seleccionar la base de datos, si no existe, la crea
if (!mysqli_select_db($conexion, $db)) {
    $sql = "CREATE DATABASE IF NOT EXISTS $db";
    if (mysqli_query($conexion, $sql)) {
        // Seleccionar la base de datos recién creada
        mysqli_select_db($conexion, $db);
    } else {
        die("<div style='color:red; padding:10px; background:#fdd;'>❌ Error al crear la base de datos: " . mysqli_error($conexion) . "</div>");
    }
}
?>
