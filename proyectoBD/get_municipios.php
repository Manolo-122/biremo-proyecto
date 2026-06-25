<?php
// get_municipios.php

// 1. Limpiamos cualquier salida o espacio invisible previo de manera inmediata
if (ob_get_level()) {
    ob_end_clean();
}

header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

// Captura y decodificación manual segura del estado enviado
$estado = isset($_GET['estado']) ? trim($_GET['estado']) : null;

if (!$estado || empty($estado)) {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    // Forzamos la conexión PDO para que opere estrictamente bajo utf8mb4
    $pdo->exec("SET NAMES utf8mb4");

    // Consulta exacta usando LIKE o coincidencia limpia para saltar errores de espacios del XML original
    $stmt = $pdo->prepare("SELECT DISTINCT TRIM(d_mnpio) AS d_mnpio 
                           FROM Sepomex 
                           WHERE TRIM(d_estado) = ? 
                           AND d_mnpio IS NOT NULL 
                           AND TRIM(d_mnpio) != ''
                           ORDER BY d_mnpio ASC");
    $stmt->execute([$estado]);
    $municipios = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Mandamos el JSON limpio sin escapar caracteres especiales de México
    echo json_encode($municipios, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
} catch (\Exception $e) {
    echo json_encode(['error' => 'Fallo: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
exit;
?>