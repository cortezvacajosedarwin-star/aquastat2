<?php

include("../seguridad.php");
include("../conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $tipo = $_POST["tipo"];
    $concepto = $_POST["concepto"];
    $monto = $_POST["monto"];

    $sql = "
    INSERT INTO movimientos
    (tipo,concepto,monto)
    VALUES
    ('$tipo','$concepto',$monto)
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
<title>Nuevo Movimiento</title>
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

<h2>Registrar Movimiento</h2>

<form method="POST">

<label>Tipo</label>

<select name="tipo" required>
    <option value="in">Ingreso</option>
    <option value="out">Gasto</option>
</select>

<label>Concepto</label> <input type="text" name="concepto" required>

<label>Monto</label> <input type="number" step="0.01" name="monto" required>

<button type="submit">
Guardar Movimiento
</button>

</form>

<br>

<a href="listar.php">⬅ Volver</a>

</div>

</body>
</html>
