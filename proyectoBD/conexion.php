<?php
$host = "byzqz7wcr769o9y4beul-mysql.services.clever-cloud.com"; 
$user = "uozwshvqqfggoncl";                            
$db   = "byzqz7wcr769o9y4beul";         
$port = 3306; 
$pass = "YFE4cvq88bWuX1K1UWW7"; 

// Línea oficial de conexión
$conexion = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>