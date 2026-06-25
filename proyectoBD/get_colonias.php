<?php
// get_colonias.php
if (ob_get_level()) {
    ob_end_clean(); // Limpiamos residuos o espacios invisibles antes de enviar JSON
}

header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$cp = filter_input(INPUT_GET, 'cp', FILTER_SANITIZE_STRING);

if (!$cp || strlen($cp) !== 5) {
    echo json_encode(['error' => 'Código postal inválido.']);
    exit;
}

try {
    $pdo->exec("SET NAMES utf8mb4");

    // CORRECCIÓN: Ajustado a D_mnpio con Mayúscula inicial según tu base de datos
    $sql = "SELECT 
                id_asenta_cpcons, 
                TRIM(d_asenta) AS d_asenta, 
                TRIM(D_mnpio) AS D_mnpio, 
                TRIM(d_estado) AS d_estado, 
                TRIM(d_ciudad) AS d_ciudad 
            FROM Sepomex 
            WHERE d_codigo = ? 
            ORDER BY d_asenta ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cp]);
    $colonias = $stmt->fetchAll();

    echo json_encode($colonias, JSON_UNESCAPED_UNICODE);
} catch (\Exception $e) {
    echo json_encode(['error' => 'Error al consultar catálogo: ' . $e->getMessage()]);
}
exit;
?>