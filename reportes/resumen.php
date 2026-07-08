<?php

include("../seguridad.php");
include("../conexion.php");

$ingresos = pg_fetch_assoc(
    pg_query(
        $conexion,
        "SELECT COALESCE(SUM(monto),0) total
         FROM movimientos
         WHERE tipo='in'"
    )
);

$gastos = pg_fetch_assoc(
    pg_query(
        $conexion,
        "SELECT COALESCE(SUM(monto),0) total
         FROM movimientos
         WHERE tipo='out'"
    )
);

$utilidad = $ingresos['total'] - $gastos['total'];

$movimientos = pg_query(
    $conexion,
    "SELECT *
     FROM movimientos
     ORDER BY fecha DESC
     LIMIT 10"
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Resumen Financiero</title>
<link rel="icon" type="image/png" href="../favicon.png">
<link rel="stylesheet" href="../css/estilos.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

.tarjetas{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:30px;
}

.tarjeta{
    flex:1;
    min-width:220px;
    background:#111827;
    padding:20px;
    border-radius:15px;
    text-align:center;
    border:1px solid #1e3a5f;
}

.tarjeta h3{
    margin:0;
    color:#93c5fd;
}

.tarjeta h2{
    margin-top:10px;
    color:white;
}

.grafico{
    background:#111827;
    padding:20px;
    border-radius:15px;
    margin-bottom:30px;
    border:1px solid #1e3a5f;
}

</style>

</head>

<body>

<div class="contenedor">

<div class="card">

<h2>📊 Resumen Financiero</h2>

<a class="boton" href="../dashboard/index.php">
🏠 Dashboard
</a>

<br><br>

<div class="tarjetas">

    <div class="tarjeta">
        <h3>💰 Ingresos</h3>
        <h2>Bs. <?php echo number_format($ingresos['total'],2); ?></h2>
    </div>

    <div class="tarjeta">
        <h3>📉 Gastos</h3>
        <h2>Bs. <?php echo number_format($gastos['total'],2); ?></h2>
    </div>

    <div class="tarjeta">
        <h3>📈 Utilidad</h3>
        <h2>Bs. <?php echo number_format($utilidad,2); ?></h2>
    </div>

</div>

<div class="grafico">

<h3>Ingresos vs Gastos</h3>

<canvas id="graficoFinanzas"></canvas>

</div>

<h3>📋 Últimos Movimientos</h3>

<table>

<tr>
    <th>ID</th>
    <th>Tipo</th>
    <th>Concepto</th>
    <th>Monto</th>
    <th>Fecha</th>
</tr>

<?php while($fila = pg_fetch_assoc($movimientos)){ ?>

<tr>
    <td><?php echo $fila['movimiento_id']; ?></td>
    <td><?php echo $fila['tipo']; ?></td>
    <td><?php echo $fila['concepto']; ?></td>
    <td>Bs. <?php echo number_format($fila['monto'],2); ?></td>
    <td><?php echo $fila['fecha']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

<script>

new Chart(
document.getElementById('graficoFinanzas'),
{
    type:'doughnut',
    data:{
        labels:['Ingresos','Gastos'],
        datasets:[{
            data:[
                <?php echo $ingresos['total']; ?>,
                <?php echo $gastos['total']; ?>
            ],
            backgroundColor:[
                '#2563eb',
                '#dc2626'
            ]
        }]
    },
    options:{
        responsive:true
    }
}
);

</script>

</body>
</html>