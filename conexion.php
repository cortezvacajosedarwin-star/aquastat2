<?php
$conexion = pg_connect("
host=localhost
port=5432
dbname=Aquastat
user=postgres
password=2303
");

if(!$conexion){
    die("Error de conexión");
}
?>