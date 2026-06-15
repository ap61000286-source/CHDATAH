<?php 
// 1. Forzar a PHP a mostrar absolutamente todos los errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

$error_mensaje = "";
$resultado = false;

// 2. Validar obligatoriamente el archivo de configuración
if (!file_exists('config.php')) {
    $error_mensaje = "Falta el archivo 'config.php' en esta carpeta. Créalo para poder conectar la base de datos.";
} else {
    include 'config.php'; 
    
    // 3. Verificar si la variable del archivo config.php realmente existe
    if (!isset($conexion)) {
        $error_mensaje = "El archivo 'config.php' se cargó, pero no encontré la variable \$conexion. Revisa los nombres.";
    } else {
        // 4. Ejecutar la consulta SQL
        $resultado = mysqli_query($conexion, "SELECT * FROM estudiantes");
        if (!$resultado) {
            $error_mensaje = "Error en la consulta SQL: " . mysqli_error($conexion);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de estudiantes</title>
    <style>
        * { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        header { background: #d600b8; color: white; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
        h1 { font-size: 1.5rem; }
        nav a { color: white; margin-left: 1.5rem; text-decoration: none; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        .contenedor { padding: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: 0.8rem; text-align: left; }
        th { background: #f0f0f0; }
        td a { color: #d600b8; text-decoration: none; font-weight: bold; }
        td a:hover { text-decoration: underline; }
        .alerta-error { background: #ffebeb; color: #cc0000; border: 1px solid #ffcccc; padding: 1rem; margin-bottom: 1rem; border-radius: 4px; font-weight: bold; }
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
        <h2>LISTA DE ESTUDIANTES</h2>
        
        <!-- Si hay un error crítico de conexión, lo muestra aquí arriba inmediatamente -->
        <?php if (!empty($error_mensaje)): ?>
            <div class="alerta-error">
                ⚠️ <?= $error_mensaje ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>DNI</th>
                    <th>Apellidos</th>
                    <th>Nombres</th>
                    <th>Carrera</th>
                    <th>Ciclo</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
                    <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><?= htmlspecialchars($fila["id"]) ?></td>
                            <td><?= htmlspecialchars($fila["dni"]) ?></td>
                            <td><?= htmlspecialchars($fila["apellidos"]) ?></td>
                            <td><?= htmlspecialchars($fila["nombres"]) ?></td>
                            <td><?= htmlspecialchars($fila["carrera"]) ?></td>
                            <td><?= htmlspecialchars($fila["ciclo"]) ?></td>
                            <td>
                                <a href="editar.php?id=<?= urlencode($fila['id']) ?>">Editar</a> |
                                <a href="eliminar.php?id=<?= urlencode($fila['id']) ?>" onclick="return confirm('¿Seguro que deseas eliminar este estudiante?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:20px; color:#666;">
                            No hay estudiantes registrados todavía o la conexión falló.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
