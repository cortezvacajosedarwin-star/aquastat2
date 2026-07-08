<?php

include("../seguridad.php");
include("../conexion.php");

$campo = $_GET['campo'] ?? 'fecha';
$orden = $_GET['orden'] ?? 'DESC';

$camposPermitidos = [
    'movimiento_id',
    'tipo',
    'monto',
    'fecha'
];

if(!in_array($campo, $camposPermitidos)){
    $campo = 'fecha';
}

if($orden != 'ASC' && $orden != 'DESC'){
    $orden = 'DESC';
}

$sql = "
SELECT *
FROM movimientos
ORDER BY $campo $orden
";

$resultado = pg_query($conexion, $sql);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Movimientos</title>
<link rel="icon" type="image/png" href="../favicon.png">
<link rel="stylesheet" href="../css/estilos.css">

</head>

<body>

<div class="contenedor">

<div class="card">

<h2>💰 Movimientos</h2>

<a class="boton" href="nuevo.php">
➕ Nuevo Movimiento
</a>

<a class="boton" href="../dashboard/index.php">
🏠 Dashboard
</a>

<br><br>

<div class="dropdown">

    <button class="boton">
        Ordenar por ▼
    </button>

    <div class="dropdown-content">

        <div class="submenu">

            <a href="#">ID ▸</a>

            <div class="submenu-content">

                <a href="?campo=movimiento_id&orden=ASC">
                    Ascendente
                </a>

                <a href="?campo=movimiento_id&orden=DESC">
                    Descendente
                </a>

            </div>

        </div>

        <div class="submenu">

            <a href="#">Tipo ▸</a>

            <div class="submenu-content">

                <a href="?campo=tipo&orden=ASC">
                    A-Z
                </a>

                <a href="?campo=tipo&orden=DESC">
                    Z-A
                </a>

            </div>

        </div>

        <div class="submenu">

            <a href="#">Monto ▸</a>

            <div class="submenu-content">

                <a href="?campo=monto&orden=DESC">
                    Mayor a menor
                </a>

                <a href="?campo=monto&orden=ASC">
                    Menor a mayor
                </a>

            </div>

        </div>

        <div class="submenu">

            <a href="#">Fecha ▸</a>

            <div class="submenu-content">

                <a href="?campo=fecha&orden=DESC">
                    Más reciente
                </a>

                <a href="?campo=fecha&orden=ASC">
                    Más antigua
                </a>

            </div>

        </div>

    </div>

</div>

<br><br>

<table>

<tr>
    <th>ID</th>
    <th>Tipo</th>
    <th>Concepto</th>
    <th>Monto (Bs.)</th>
    <th>Fecha</th>
</tr>

<?php while($fila = pg_fetch_assoc($resultado)){ ?>

<tr>
    <td><?php echo $fila['movimiento_id']; ?></td>
    <td><?php echo $fila['tipo']; ?></td>
    <td><?php echo $fila['concepto']; ?></td>
    <td><?php echo number_format($fila['monto'],2); ?></td>
    <td><?php echo $fila['fecha']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>