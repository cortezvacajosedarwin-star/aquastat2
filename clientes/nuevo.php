<?php

include("../seguridad.php");
include("../conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre = $_POST["nombre"];
    $tipo = $_POST["tipo"];
    $consumo = $_POST["consumo"];

    $sql = "
    INSERT INTO clientes(nombre,tipo,consumo_m3)
    VALUES('$nombre','$tipo',$consumo)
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

<title>Nuevo Cliente</title>
<link rel="icon" type="image/png" href="../favicon.png">
<link rel="stylesheet" href="../css/estilos.css">

</head>

<body>

<div class="contenedor">

<div class="card formulario">

<h2>➕ Registrar Nuevo Cliente</h2>

<form method="POST">

<label>Nombre del Cliente</label>

<input
    type="text"
    name="nombre"
    placeholder="Ingrese el nombre del cliente"
    required
>

<label>Tipo de Cliente</label>

<select name="tipo" required>
    <option value="">Seleccione una opción</option>
    <option value="Residencial">Residencial</option>
    <option value="Comercial">Comercial</option>
    <option value="Industrial">Industrial</option>
    <option value="Institucional">Institucional</option>
</select>

<label>Consumo (m³)</label>

<input
    type="number"
    step="0.01"
    name="consumo"
    placeholder="Ingrese el consumo"
    required
>

<button class="boton" type="submit">
💾 Guardar Cliente
</button>

<br><br>

<a class="boton" href="listar.php">
📋 Ver Clientes
</a>

<a class="boton" href="../dashboard/index.php">
🏠 Dashboard
</a>

</form>

</div>

</div>

</body>
</html>