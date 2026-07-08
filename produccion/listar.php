<?php

include("../seguridad.php");
include("../conexion.php");

$campo = $_GET['campo'] ?? 'fecha';
$orden = $_GET['orden'] ?? 'DESC';

$camposPermitidos = [
    'fecha',
    'litros_producidos',
    'litros_distribuidos'
];

if(!in_array($campo, $camposPermitidos)){
    $campo = 'fecha';
}

if($orden != 'ASC' && $orden != 'DESC'){
    $orden = 'DESC';
}

$sql = "
SELECT *
FROM produccion
ORDER BY $campo $orden
";

$resultado = pg_query($conexion, $sql);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Producción</title>
<link rel="icon" type="image/png" href="../favicon.png">
<link rel="stylesheet" href="../css/estilos.css">

</head>

<body>

<div class="contenedor">

<div class="card">

<h2>🏭 Producción</h2>

<a class="boton" href="nuevo.php">
➕ Nueva Producción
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

            <a href="#">Fecha ▸</a>

            <div class="submenu-content">

                <a href="?campo=fecha&orden=DESC">
                    Más reciente
                </a>

                <a href="?campo=fecha&orden=ASC">
                    Más antiguo
                </a>

            </div>

        </div>

        <div class="submenu">

            <a href="#">Litros Producidos ▸</a>

            <div class="submenu-content">

                <a href="?campo=litros_producidos&orden=DESC">
                    Mayor a menor
                </a>

                <a href="?campo=litros_producidos&orden=ASC">
                    Menor a mayor
                </a>

            </div>

        </div>

        <div class="submenu">

            <a href="#">Litros Distribuidos ▸</a>

            <div class="submenu-content">

                <a href="?campo=litros_distribuidos&orden=DESC">
                    Mayor a menor
                </a>

                <a href="?campo=litros_distribuidos&orden=ASC">
                    Menor a mayor
                </a>

            </div>

        </div>

    </div>

</div>

<br><br>

<table>

<tr>
    <th>Fecha</th>
    <th>Litros Producidos</th>
    <th>Litros Distribuidos</th>
</tr>

<?php while($fila = pg_fetch_assoc($resultado)){ ?>

<tr>
    <td><?php echo $fila['fecha']; ?></td>
    <td><?php echo number_format($fila['litros_producidos']); ?></td>
    <td><?php echo number_format($fila['litros_distribuidos']); ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
