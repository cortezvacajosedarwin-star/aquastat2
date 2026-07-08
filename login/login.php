<?php
session_start();

if(isset($_SESSION['usuario'])){
    header("Location: ../dashboard/index.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>
<meta charset="UTF-8">
<title>Iniciar Sesión</title>
<link rel="icon" type="image/png" href="../favicon.png">
<style>

body{
    background:#0b1120;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login{
    background:#111827;
    padding:30px;
    border-radius:15px;
    width:350px;
    color:white;
    text-align:center;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
}

button{
    width:100%;
    padding:10px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:8px;
}

.error{
    color:#ef4444;
}

</style>

</head>

<body>

<div class="login">

<h2>AquaStat</h2>

<form action="validar.php" method="POST">

<input type="text" name="usuario" placeholder="Usuario" required>

<input type="password" name="password" placeholder="Contraseña" required>

<button type="submit">Ingresar</button>

</form>

<?php
if(isset($_GET['error'])){
    echo "<p class='error'>Usuario o contraseña incorrectos</p>";
}
?>

</div>

</body>
</html>
