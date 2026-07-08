<?php

include("../seguridad.php");
include("../conexion.php");

/* GUARDAR VENTA */

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $cliente_id = $_POST["cliente_id"];
    $fecha = $_POST["fecha"];
    $cantidad_litros = $_POST["cantidad_litros"];
    $monto = $_POST["monto"];

    $sql = "
    INSERT INTO ventas
    (cliente_id,fecha,cantidad_litros,monto)
    VALUES
    ($cliente_id,'$fecha',$cantidad_litros,$monto)
    ";

    pg_query($conexion,$sql);

    header("Location: listar.php");
    exit();
}

/* CARGAR CLIENTES */

$clientes = pg_query(
    $conexion,
    "SELECT cliente_id,nombre
     FROM clientes
     ORDER BY nombre"
);

?>

<!DOCTYPE html>

<html>
<head>

<meta charset="UTF-8">

<title>Nueva Venta</title>
<link rel="icon" type="image/png" href="../favicon.png">
<style>

body{
    background:#0b1120;
    color:white;
    font-family:Arial;
    padding:30px;
}

.formulario{
    max-width:500px;
    margin:auto;
    background:#111827;
    padding:25px;
    border-radius:15px;
}

input,
select{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px;
    width:100%;
    border-radius:8px;
    cursor:pointer;
}

a{
    color:#60a5fa;
}

</style>

</head>

<body>

<div class="formulario">

<h2>Registrar Venta</h2>

<form method="POST">

<label>Cliente</label>

<select name="cliente_id" required>

<?php
while($cliente = pg_fetch_assoc($clientes)){
?>

<option value="<?php echo $cliente['cliente_id']; ?>">
    <?php echo $cliente['nombre']; ?>
</option>

<?php
}
?>

</select>

<label>Fecha</label> <input type="date" name="fecha" required>

<label>Cantidad de Litros</label> <input type="number" name="cantidad_litros" required>

<label>Monto</label> <input type="number" step="0.01" name="monto" required>

<button type="submit">
Guardar Venta
</button>

</form>

<br>

<a href="listar.php">⬅ Volver</a>

</div>

</body>
</html>
