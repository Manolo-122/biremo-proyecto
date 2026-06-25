<?php
// agregar_favorito.php
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    die("Debes iniciar sesión.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_inmueble = filter_input(INPUT_POST, 'id_inmueble', FILTER_VALIDATE_INT);
    $id_usuario  = $_SESSION['id_usuario'];

    try {
        // Verificar si ya está en favoritos para no duplicar
        $check = $pdo->prepare("SELECT id_favorito FROM Favoritos WHERE id_usuario = ? AND id_inmueble = ?");
        $check->execute([$id_usuario, $id_inmueble]);
        
        if (!$check->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO Favoritos (id_usuario, id_inmueble) VALUES (?, ?)");
            $stmt->execute([$id_usuario, $id_inmueble]);
        }
        
        header("Location: index.php?favorito=added");
        exit;
    } catch (\PDOException $e) {
        die("Error al agregar a favoritos: " . $e->getMessage());
    }
}
?>