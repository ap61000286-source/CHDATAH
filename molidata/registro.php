<?php
include 'config.php';
if ($_POST) {
    $dni = $_POST['dni'];
    $apellidos = $_POST['apellidos'];
    $nombres = $_POST['nombres'];
    $carrera = $_POST['carrera'];
    $ciclo = $_POST['ciclo'];

    $sql = "INSERT INTO estudiantes (dni, apellidos, nombres, carrera, ciclo)
            VALUES ('$dni', '$apellidos', '$nombres', '$carrera', '$ciclo')";
    mysqli_query($conexion, $sql);
    header("Location: lista.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Estudiantes</title>
    <style>
        header { background: #d600b8; color: white; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: white; margin-left: 1.5rem; text-decoration: none; font-weight: bold; }
        .contenedor { padding: 2rem; max-width: 500px; margin: auto; }
        input { display: block; width: 100%; margin: 0.5rem 0 1rem; padding: 0.6rem; }
        button { background: #d600b8; color: white; border: none; padding: 0.7rem 1.5rem; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <header>
        <h1>ISRAEL</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="registro.php">Registro</a>
            <a href="lista.php">Listado</a>
        </nav>
    </header>
    <div class="contenedor">
        <h2>Registrar Estudiante</h2>
        <form method="POST">
            <label>DNI:</label>
            <input type="text" name="dni" required>

            <label>Apellidos:</label>
            <input type="text" name="apellidos" required>

            <label>Nombres:</label>
            <input type="text" name="nombres" required>

            <label>Carrera:</label>
            <input type="text" name="carrera" required>

            <label>Ciclo:</label>
            <input type="text" name="ciclo" required>

            <button type="submit">Guardar</button>
        </form>
    </div>
</body>
</html>