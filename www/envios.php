<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
function e($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$estados = ['Entregado', 'En tránsito', 'Pendiente'];
$buscar = is_string($_GET['buscar'] ?? null) ? trim($_GET['buscar']) : '';
$estado = is_string($_GET['estado'] ?? null) ? $_GET['estado'] : '';
if (!in_array($estado, $estados, true)) $estado = '';
$envios = [];
$indicadores = ['total'=>0, 'entregados'=>0, 'transito'=>0, 'pendientes'=>0];
$error = false;
$conexion = null;
try {
    // Las variables se reciben desde compose.yaml.
    $config = [];
    foreach (['DB_HOST','DB_NAME','DB_USER','DB_PASSWORD'] as $variable) {
        $valor = getenv($variable);
        if ($valor === false || $valor === '') {
            throw new RuntimeException('Variable no configurada: '.$variable);
        }
        $config[$variable] = $valor;
    }
    $conexion = new mysqli($config['DB_HOST'], $config['DB_USER'], $config['DB_PASSWORD'], $config['DB_NAME'], 3306);
    $conexion->set_charset('utf8mb4');
    // Indicadores globales, independientes de los filtros.
    $indicadores = $conexion->query("SELECT COUNT(*) AS total,
        COALESCE(SUM(estado = 'Entregado'),0) AS entregados,
        COALESCE(SUM(estado = 'En tránsito'),0) AS transito,
        COALESCE(SUM(estado = 'Pendiente'),0) AS pendientes FROM envios")->fetch_assoc();
    // Consulta preparada: los parámetros no forman parte del código SQL.
    $sql = "SELECT id, codigo, cliente, origen, destino, peso, costo, estado, fecha_envio
            FROM envios WHERE (codigo LIKE ? OR cliente LIKE ? OR origen LIKE ? OR destino LIKE ?)
            AND (? = '' OR estado = ?) ORDER BY id ASC";
    $patron = '%'.$buscar.'%';
    $consulta = $conexion->prepare($sql);
    $consulta->bind_param('ssssss', $patron, $patron, $patron, $patron, $estado, $estado);
    $consulta->execute();
    $envios = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);
    $consulta->close();
} catch (mysqli_sql_exception | RuntimeException $ex) {
    error_log('Logística: '.$ex->getMessage());
    http_response_code(503);
    $error = true;
} finally {
    if ($conexion instanceof mysqli) $conexion->close();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consulta de envíos | Logística Integral Perú</title>
    <style>
        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #1e293b;
            font: 15px/1.5 Arial, sans-serif
        }

        header {
            background: #12345a;
            color: white;
            padding: 22px max(24px, calc((100% - 1280px)/2));
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap
        }

        header strong {
            font-size: 20px
        }

        header a {
            color: white;
            text-decoration: none;
            border: 1px solid #ffffff66;
            border-radius: 8px;
            padding: 9px 14px
        }

        main {
            max-width: 1328px;
            margin: auto;
            padding: 32px 24px
        }

        h1 {
            font-size: 30px;
            margin: 0;
            color: #12345a
        }

        p {
            margin: 8px 0 20px;
            color: #64748b
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin: 24px 0
        }

        .card,
        .panel {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 16px #12345a08
        }

        .card {
            padding: 20px;
            border-top: 4px solid #12345a
        }

        .card:nth-child(2) {
            border-top-color: #15803d
        }

        .card:nth-child(3) {
            border-top-color: #2563eb
        }

        .card:nth-child(4) {
            border-top-color: #b45309
        }

        .card span {
            color: #64748b
        }

        .card strong {
            display: block;
            font-size: 32px;
            color: #12345a
        }

        .panel {
            padding: 22px
        }

        form {
            display: flex;
            gap: 12px;
            align-items: end;
            flex-wrap: wrap;
            margin-bottom: 20px
        }

        label {
            display: grid;
            gap: 6px;
            font-weight: bold
        }

        label:first-child {
            flex: 1;
            min-width: 220px
        }

        input,
        select,
        button,
        .limpiar {
            font: inherit;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 13px;
            background: white;
            color: inherit
        }

        button {
            background: #12345a;
            color: white;
            cursor: pointer;
            border-color: #12345a
        }

        .limpiar {
            text-decoration: none
        }

        .tabla {
            overflow-x: auto
        }

        table {
            border-collapse: collapse;
            width: 100%;
            min-width: 1050px
        }

        th,
        td {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap
        }

        th {
            background: #12345a;
            color: white
        }

        tbody tr:hover {
            background: #f8fafc
        }

        .estado {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold
        }

        .entregado {
            background: #dcfce7;
            color: #166534
        }

        .transito {
            background: #dbeafe;
            color: #1e40af
        }

        .pendiente {
            background: #fef3c7;
            color: #92400e
        }

        .mensaje {
            padding: 18px;
            background: #eff6ff;
            border-radius: 8px
        }

        .error {
            background: #fef2f2;
            color: #991b1b
        }

        .resumen {
            margin: 16px 0 0;
            font-size: 14px
        }

        @media(max-width:750px) {
            .cards {
                grid-template-columns: repeat(2, 1fr)
            }

            main {
                padding: 22px 14px
            }

            .panel {
                padding: 14px
            }
        }

        @media(max-width:360px) {
            .cards {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>
    <header><strong>Logística Integral Perú</strong><a href="index.html">← Volver al inicio</a></header>
    <main>
        <h1>Consulta de envíos</h1>
        <p>Consulta y seguimiento de las operaciones logísticas nacionales.</p>
        <?php if ($error): ?>
        <div class="mensaje error" role="alert">No se pudo consultar la base de datos. Intenta nuevamente o comunica el
            problema al administrador.</div>
        <?php else: ?>
        <section class="cards" aria-label="Indicadores generales">
            <?php foreach (['Total de envíos'=>'total','Entregados'=>'entregados','En tránsito'=>'transito','Pendientes'=>'pendientes'] as $titulo=>$clave): ?>
            <div class="card"><span>
                    <?= e($titulo) ?>
                </span><strong>
                    <?= e($indicadores[$clave]) ?>
                </strong></div>
            <?php endforeach; ?>
        </section>
        <section class="panel">
            <form method="get" action="envios.php">
                <label>Buscar envío<input type="search" name="buscar" value="<?= e($buscar) ?>"
                        placeholder="Código, cliente, origen o destino"></label>
                <label>Estado<select name="estado">
                        <option value="">Todos los estados</option>
                        <?php foreach ($estados as $opcion): ?>
                        <option value="<?= e($opcion) ?>" <?=$estado===$opcion ? 'selected' : '' ?>>
                            <?= e($opcion) ?>
                        </option>
                        <?php endforeach; ?>
                    </select></label><button type="submit">Buscar</button><a class="limpiar"
                    href="envios.php">Limpiar</a>
            </form>
            <?php if (!$envios): ?>
            <div class="mensaje">No se encontraron envíos con los criterios seleccionados.</div>
            <?php else: ?>
            <div class="tabla">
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
                        <?php foreach ($envios as $fila): ?>
                        <tr>
                            <?php foreach (['id','codigo','cliente','origen','destino'] as $campo): ?>
                            <td>
                                <?= e($fila[$campo]) ?>
                            </td>
                            <?php endforeach; ?>
                            <td>
                                <?= e(number_format((float)$fila['peso'],2)) ?>
                            </td>
                            <td>S/
                                <?= e(number_format((float)$fila['costo'],2)) ?>
                            </td>
                            <td><span
                                    class="estado <?= e(match($fila['estado']){'Entregado'=>'entregado','En tránsito'=>'transito','Pendiente'=>'pendiente',default=>''}) ?>">
                                    <?= e($fila['estado']) ?>
                                </span></td>
                            <td>
                                <?= e(date('d/m/Y', strtotime($fila['fecha_envio']))) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
            <p class="resumen">Mostrando
                <?= count($envios) ?> de
                <?= e($indicadores['total']) ?> envíos registrados.
            </p>
        </section>
        <?php endif; ?>
    </main>
</body>

</html>