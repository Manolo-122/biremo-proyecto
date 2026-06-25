<?php
// procesar_cita.php
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    die("Error: Se requiere iniciar sesión para agendar una cita.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_inmueble = filter_input(INPUT_POST, 'id_inmueble', FILTER_VALIDATE_INT);
    $dia_cita    = $_POST['dia_cita']; 
    $razon       = filter_input(INPUT_POST, 'razon', FILTER_SANITIZE_STRING);
    $id_usuario  = $_SESSION['id_usuario'];
    $id_estado_cita = 4; // 4 corresponde a Estado 'Pendiente' en el archivo maestro de configuración

    if (!$id_inmueble || !$dia_cita || !$razon) {
        die("Error: Parámetros obligatorios de cita incompletos.");
    }

    try {
        $sql = "INSERT INTO Citas (dia_reserva, dia_cita, id_inmueble, razon, id_usuario, id_estado_cita) 
                VALUES (NOW(), ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$dia_cita, $id_inmueble, $razon, $id_usuario, $id_estado_cita]);

        header("Location: index.php?cita=success");
        exit;
    } catch (\PDOException $e) {
        die("Error al registrar la cita en el sistema: " . $e->getMessage());
    }
}
?>