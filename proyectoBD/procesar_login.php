<?php
// procesar_login.php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
    $password = $_POST['contrasena'];

    try {
        $stmt = $pdo->prepare("SELECT id_usuario, nombre, contrasena, id_rol, imagen_usuario FROM Usuario WHERE correo = ?");
        $stmt->execute([$correo]);
        $user = $stmt->fetch();

        // Verificación con desencriptación Bcrypt
        if ($user && password_verify($password, $user['contrasena'])) {
            $_SESSION['id_usuario'] = $user['id_usuario'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['id_rol'] = $user['id_rol'];
            $_SESSION['imagen_usuario'] = $user['imagen_usuario'];

            $pdo->prepare("UPDATE Usuario SET ultimo_acceso = NOW() WHERE id_usuario = ?")->execute([$user['id_usuario']]);

            header("Location: index.php");
            exit;
        } else {
            die("Error: El correo electrónico o la contraseña ingresados son incorrectos.");
        }
    } catch (\PDOException $e) {
        die("Error en el sistema.");
    }
}
?>