<?php
// logout.php
require_once 'conexion.php';
$_SESSION = array();
session_destroy();
header("Location: index.php");
exit;
?>