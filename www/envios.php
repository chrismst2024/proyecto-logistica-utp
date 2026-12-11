
<?php
header('Content-Type: text/html; charset=UTF-8');
// =========================================
// CONFIGURACION DE CONEXION A MYSQL
// =========================================

$host = getenv('DB_HOST') ?: 'mysql';
$database = getenv('DB_NAME') ?: 'logistica_db';
$user = getenv('DB_USER') ?: 'developer';
$password = getenv('DB_PASSWORD') ?: '';

// =========================================
// CONEXION A LA BASE DE DATOS
// =========================================

$conexion = new mysqli($host, $user, $password, $database);

// Verificar si existe un error de conexion
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}

// Configurar caracteres especiales
$conexion->set_charset("utf8mb4");

// =========================================
// CONSULTAR LOS ENVIOS
// =========================================

$sql = "SELECT * FROM envios ORDER BY id ASC";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Envíos - Logística Integral Perú</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 30px;
        }

        .contenedor {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #12345a;
        }

        .volver {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 900px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background-color: #12345a;
            color: white;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        .mensaje {
            padding: 15px;
            background: #eff6ff;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <a href="index.html" class="volver">← Volver al inicio</a>

    <h1>Listado de envíos</h1>

    <p>Consulta de los registros de operaciones logísticas.</p>

    <?php if ($resultado && $resultado->num_rows > 0): ?>

        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Cliente</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Peso (kg)</th>
                        <th>Costo (S/)</th>
                        <th>Estado</th>
                        <th>Fecha de envío</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($fila['id']) ?></td>
                            <td><?= htmlspecialchars($fila['codigo']) ?></td>
                            <td><?= htmlspecialchars($fila['cliente']) ?></td>
                            <td><?= htmlspecialchars($fila['origen']) ?></td>
                            <td><?= htmlspecialchars($fila['destino']) ?></td>
                            <td><?= htmlspecialchars($fila['peso']) ?></td>
                            <td><?= htmlspecialchars($fila['costo']) ?></td>
                            <td><?= htmlspecialchars($fila['estado']) ?></td>
                            <td><?= htmlspecialchars($fila['fecha_envio']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>

        <p class="mensaje">No se encontraron registros de envíos.</p>

    <?php endif; ?>

</div>

</body>
</html>

<?php
// =========================================
// CERRAR CONEXION
// =========================================

$conexion->close();
?>
