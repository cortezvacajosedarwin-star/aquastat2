<?php
session_start();

$usuario = $_POST['usuario'];
$password = $_POST['password'];

if($usuario == "postgres" && $password == "2303"){

    $_SESSION['usuario'] = $usuario;

    header("Location: ../dashboard/index.php");

}else{

    header("Location: login.php?error=1");

}
?>
