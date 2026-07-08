<?php
include("../conexion.php");

/* PRODUCCIÓN */
$sql = "SELECT fecha, litros_producidos FROM produccion ORDER BY fecha";
$res = pg_query($conexion, $sql);

$fechas = [];
$litros = [];

while($fila = pg_fetch_assoc($res)){
    $fechas[] = $fila['fecha'];
    $litros[] = $fila['litros_producidos'];
}

/* CLIENTES */
$sql = "SELECT nombre, consumo_m3
        FROM clientes
        ORDER BY consumo_m3 DESC";

$res = pg_query($conexion,$sql);

$clientes = [];
$consumos = [];

while($fila = pg_fetch_assoc($res)){
    $clientes[] = $fila['nombre'];
    $consumos[] = $fila['consumo_m3'];
}

/* ZONAS */
$sql = "SELECT nombre, demanda_porcentaje
        FROM zonas";

$res = pg_query($conexion,$sql);

$zonas = [];
$demanda = [];

while($fila = pg_fetch_assoc($res)){
    $zonas[] = $fila['nombre'];
    $demanda[] = $fila['demanda_porcentaje'];
}

/* TARJETAS */

$totalClientes =
pg_fetch_result(
    pg_query($conexion,"SELECT COUNT(*) FROM clientes"),
    0,
    0
);

$totalProduccion =
pg_fetch_result(
    pg_query($conexion,"SELECT SUM(litros_producidos) FROM produccion"),
    0,
    0
);

$totalIngresos =
pg_fetch_result(
    pg_query($conexion,"
        SELECT COALESCE(SUM(monto),0)
        FROM movimientos
        WHERE tipo='in'
    "),
    0,
    0
);

$totalGastos =
pg_fetch_result(
    pg_query($conexion,"
        SELECT COALESCE(SUM(monto),0)
        FROM movimientos
        WHERE tipo='out'
    "),
    0,
    0
);

$utilidad = $totalIngresos - $totalGastos;

/* PREDICCIÓN DE VENTAS */

$sql = "
SELECT
    fecha,
    SUM(monto) AS total
FROM ventas
GROUP BY fecha
ORDER BY fecha
";

$res = pg_query($conexion, $sql);

$fechasVentas = [];
$ventasReales = [];

$totalVentas = 0;
$cantidadDias = 0;

while($fila = pg_fetch_assoc($res)){

    $fechasVentas[] = $fila['fecha'];
    $ventasReales[] = $fila['total'];

    $totalVentas += $fila['total'];
    $cantidadDias++;
}

$promedioVentas = 0;

if($cantidadDias > 0){
    $promedioVentas = $totalVentas / $cantidadDias;
}

/* Próximo día */

$fechasVentas[] = "Predicción";

$ventasPrediccion = $ventasReales;
$ventasPrediccion[] = round($promedioVentas,2);
?>

<?php
include("../seguridad.php");
include("../conexion.php");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>AquaStat Dashboard</title>
<link rel="icon" type="image/png" href="../favicon.png">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: Arial, sans-serif;
    background:#0b1120;
    color:#e5e7eb;
    padding:20px;
}

h1{
    text-align:center;
    margin-bottom:30px;
    color:#60a5fa;
}

.cards{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:30px;
}

.card{
    flex:1;
    min-width:220px;
    background:#111827;
    border:1px solid #1e3a5f;
    border-radius:15px;
    padding:25px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,.35);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    color:#93c5fd;
    margin-bottom:10px;
}

.card h2{
    color:white;
    font-size:30px;
}

.grafico{
    background:#111827;
    border:1px solid #1e3a5f;
    border-radius:15px;
    padding:25px;
    margin-bottom:30px;
    box-shadow:0 4px 15px rgba(0,0,0,.35);
}

.grafico h2{
    color:#60a5fa;
    margin-bottom:15px;
}

canvas{
    background:#1a2235;
    border-radius:10px;
    padding:10px;
}
.menu{
    background:#111827;
    padding:15px;
    border-radius:12px;
    margin-bottom:25px;
    display:flex;
    gap:15px;
    justify-content:center;
    flex-wrap:wrap;
    border:1px solid #1e3a5f;
}

.menu a{
    text-decoration:none;
    color:white;
    background:#2563eb;
    padding:10px 18px;
    border-radius:8px;
    transition:.3s;
}

.menu a:hover{
    background:#3b82f6;
}
</style>

</head>

<body>
<nav class="menu">

   <a href="../clientes/listar.php">👥 Clientes</a>
   <a href="../clientes/nuevo.php">➕ Cliente</a>
   <a href="../produccion/listar.php">🏭 Producción</a>
   <a href="../produccion/nuevo.php">🏭 Nueva Producción</a>
   <a href="../ventas/listar.php">💧 Ventas</a>
   <a href="../ventas/nuevo.php">💧 Nueva Venta</a>
   <a href="../movimientos/listar.php">💰 Movimientos</a>
   <a href="../movimientos/nuevo.php">💰 Nuevo Movimiento</a>
   <a href="../reportes/resumen.php">📊 Reportes</a>
   <a href="../login/logout.php">🚪 Salir</a>
   

</nav>
<h1>📊 Sistema de Estadísticas AquaStat</h1>

<div class="cards">

    <div class="card">
        <h3>Clientes</h3>
        <h2><?php echo $totalClientes; ?></h2>
    </div>

    <div class="card">
        <h3>Producción Total</h3>
        <h2><?php echo number_format($totalProduccion); ?></h2>
    </div>

    <div class="card">
        <h3>Ingresos</h3>
        <h2>Bs. <?php echo number_format($totalIngresos,2); ?></h2>
    </div>

    <div class="card">
        <h3>Utilidad</h3>
        <h2>Bs. <?php echo number_format($utilidad,2); ?></h2>
    </div>
    <div class="card">

    <h3>Predicción Próxima Venta</h3>

    <h2>
        Bs.
        <?php echo number_format($promedioVentas,2); ?>
    </h2>
    </div>
    <div class="card">
    <h3>Promedio de Ventas</h3>
    <h2>
        Bs. <?php echo number_format($promedioVentas,2); ?>
    </h2>
    </div>


</div>

<div class="grafico">
    <h2>Producción Diaria</h2>
    <canvas id="produccionChart"></canvas>
</div>

<div class="grafico">
    <h2>Clientes con Mayor Consumo</h2>
    <canvas id="clientesChart"></canvas>
</div>

<div class="grafico">
    <h2>Zonas con Mayor Demanda</h2>
    <canvas id="zonasChart"></canvas>
</div>
<div class="grafico">

    <h2>Predicción de Ventas</h2>

    <canvas id="prediccionChart"></canvas>

</div>
<script>

/* PRODUCCIÓN */

new Chart(
document.getElementById('produccionChart'),
{
    type:'line',

    data:{
        labels: <?php echo json_encode($fechas); ?>,

       datasets:[{
    label:'Litros producidos',
    data: <?php echo json_encode($litros); ?>,
    borderColor:'#3b82f6',
    backgroundColor:'rgba(59,130,246,0.2)',
    fill:true,
    tension:0.4,
    borderWidth:3}]
    }
});

/* CLIENTES */

new Chart(
document.getElementById('clientesChart'),
{
    type:'bar',

    data:{
        labels: <?php echo json_encode($clientes); ?>,

        datasets:[{
            label:'Consumo m³',
            data: <?php echo json_encode($consumos); ?>,
            backgroundColor:'#2563eb',
            borderColor:'#60a5fa',
            borderWidth:1
        }]
    }
});

/* ZONAS */

new Chart(
document.getElementById('zonasChart'),
{
    type:'pie',

    data:{
        labels: <?php echo json_encode($zonas); ?>,

        datasets:[{
            data: <?php echo json_encode($demanda); ?>
        }]
    }
});
new Chart(
document.getElementById('prediccionChart'),
{
    type:'line',

    data:{
        labels: <?php echo json_encode($fechasVentas); ?>,

        datasets:[{
            label:'Ventas Reales y Predicción',
            data: <?php echo json_encode($ventasPrediccion); ?>,
            borderColor:'#f59e0b',
            backgroundColor:'rgba(245,158,11,0.2)',
            fill:true,
            tension:0.4,
            borderWidth:3
        }]
    }
});
</script>

</body>
</html>