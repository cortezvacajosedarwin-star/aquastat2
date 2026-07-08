<?php

include("../seguridad.php");
include("../conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $fecha = $_POST["fecha"];
    $producidos = $_POST["litros_producidos"];
    $distribuidos = $_POST["litros_distribuidos"];

    $sql = "
    INSERT INTO produccion
    (fecha, litros_producidos, litros_distribuidos)
    VALUES
    ('$fecha',$producidos,$distribuidos)
    ";

    pg_query($conexion,$sql);

    header("Location: listar.php");
    exit();
}

?>

<!DOCTYPE html>

<html>
<head>

<meta charset="UTF-8">

<title>Nueva Producción</title>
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

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:white;
    cursor:pointer;
}

a{
    color:#60a5fa;
}

</style>

</head>

<body>

<div class="formulario">

<h2>Registrar Producción</h2>

<form method="POST">

<label>Fecha</label> <input type="date" name="fecha" required>

<label>Litros Producidos</label> <input type="number" name="litros_producidos" required>

<label>Litros Distribuidos</label> <input type="number" name="litros_distribuidos" required>

<button type="submit">
Guardar Producción
</button>

</form>

<br>

<a href="listar.php">⬅ Volver</a>

</div>

</body>
</html>
