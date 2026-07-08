<?php

include("../seguridad.php");
include("../conexion.php");

$campo = $_GET['campo'] ?? 'cliente_id';
$orden = $_GET['orden'] ?? 'ASC';

$camposPermitidos = [
    'cliente_id',
    'nombre',
    'tipo',
    'consumo_m3'
];

if(!in_array($campo, $camposPermitidos)){
    $campo = 'cliente_id';
}

if($orden != 'ASC' && $orden != 'DESC'){
    $orden = 'ASC';
}

$sql = "
SELECT *
FROM clientes
ORDER BY $campo $orden
";

$resultado = pg_query($conexion, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Clientes</title>
    <link rel="icon" type="image/png" href="../favicon.png">
    <link rel="stylesheet" href="../css/estilos.css">

</head>

<body>

<div class="contenedor">

    <div class="card">

        <h2>👥 Clientes</h2>

        <a class="boton" href="nuevo.php">
            ➕ Nuevo Cliente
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
                        <a href="?campo=cliente_id&orden=ASC">
                            Ascendente
                        </a>

                        <a href="?campo=cliente_id&orden=DESC">
                            Descendente
                        </a>
                    </div>
                </div>

                <div class="submenu">
                    <a href="#">Nombre ▸</a>

                    <div class="submenu-content">
                        <a href="?campo=nombre&orden=ASC">
                            Ascendente
                        </a>

                        <a href="?campo=nombre&orden=DESC">
                            Descendente
                        </a>
                    </div>
                </div>

                <div class="submenu">
                    <a href="#">Tipo ▸</a>

                    <div class="submenu-content">
                        <a href="?campo=tipo&orden=ASC">
                            Ascendente
                        </a>

                        <a href="?campo=tipo&orden=DESC">
                            Descendente
                        </a>
                    </div>
                </div>

                <div class="submenu">
                    <a href="#">Consumo ▸</a>

                    <div class="submenu-content">
                        <a href="?campo=consumo_m3&orden=ASC">
                            Ascendente
                        </a>

                        <a href="?campo=consumo_m3&orden=DESC">
                            Descendente
                        </a>
                    </div>
                </div>

            </div>

        </div>

        <br><br>

        <table>

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Consumo (m³)</th>
            </tr>

            <?php while($fila = pg_fetch_assoc($resultado)){ ?>

            <tr>
                <td><?php echo $fila['cliente_id']; ?></td>
                <td><?php echo $fila['nombre']; ?></td>
                <td><?php echo $fila['tipo']; ?></td>
                <td><?php echo $fila['consumo_m3']; ?></td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>