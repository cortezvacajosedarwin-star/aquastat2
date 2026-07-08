<?php

include("../seguridad.php");
include("../conexion.php");

$campo = $_GET['campo'] ?? 'fecha';
$orden = $_GET['orden'] ?? 'DESC';

$camposPermitidos = [
    'venta_id',
    'nombre',
    'fecha',
    'cantidad_litros',
    'monto'
];

if(!in_array($campo, $camposPermitidos)){
    $campo = 'fecha';
}

if($orden != 'ASC' && $orden != 'DESC'){
    $orden = 'DESC';
}

$sql = "
SELECT
    v.venta_id,
    c.nombre,
    v.fecha,
    v.cantidad_litros,
    v.monto
FROM ventas v
JOIN clientes c
ON c.cliente_id = v.cliente_id
ORDER BY $campo $orden
";

$resultado = pg_query($conexion, $sql);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Ventas</title>
<link rel="icon" type="image/png" href="../favicon.png">
<link rel="stylesheet" href="../css/estilos.css">

</head>

<body>

<div class="contenedor">

<div class="card">

<h2>💧 Ventas</h2>

<a class="boton" href="nuevo.php">
➕ Nueva Venta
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
                <a href="?campo=venta_id&orden=ASC">
                    Ascendente
                </a>

                <a href="?campo=venta_id&orden=DESC">
                    Descendente
                </a>
            </div>
        </div>

        <div class="submenu">
            <a href="#">Cliente ▸</a>

            <div class="submenu-content">
                <a href="?campo=nombre&orden=ASC">
                    A-Z
                </a>

                <a href="?campo=nombre&orden=DESC">
                    Z-A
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

        <div class="submenu">
            <a href="#">Litros ▸</a>

            <div class="submenu-content">
                <a href="?campo=cantidad_litros&orden=DESC">
                    Mayor a menor
                </a>

                <a href="?campo=cantidad_litros&orden=ASC">
                    Menor a mayor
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

    </div>

</div>

<br><br>

<table>

<tr>
    <th>ID</th>
    <th>Cliente</th>
    <th>Fecha</th>
    <th>Litros</th>
    <th>Monto (Bs.)</th>
</tr>

<?php while($fila = pg_fetch_assoc($resultado)){ ?>

<tr>
    <td><?php echo $fila['venta_id']; ?></td>
    <td><?php echo $fila['nombre']; ?></td>
    <td><?php echo $fila['fecha']; ?></td>
    <td><?php echo number_format($fila['cantidad_litros']); ?></td>
    <td><?php echo number_format($fila['monto'],2); ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>