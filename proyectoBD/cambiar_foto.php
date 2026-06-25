<?php
// cambiar_foto.php
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    die("Acceso denegado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['nueva_foto']) && $_FILES['nueva_foto']['error'] === UPLOAD_ERR_OK) {
    $id_usuario = $_SESSION['id_usuario'];
    $ext = strtolower(pathinfo($_FILES['nueva_foto']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
        try {
            // 1. Obtener la ruta de la foto vieja para eliminarla
            $stmt = $pdo->prepare("SELECT imagen_usuario FROM Usuario WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);
            $vieja_foto = $stmt->fetchColumn();

            // 2. Guardar la nueva imagen físicamente en el servidor de forma absoluta
            $newName = md5(time() . $_FILES['nueva_foto']['name']) . '.' . $ext;
            $uploadFolderDir = __DIR__ . '/uploads/usuarios/';

            if (move_uploaded_file($_FILES['nueva_foto']['tmp_name'], $uploadFolderDir . $newName)) {
                $nuevaRutaBD = 'uploads/usuarios/' . $newName;

                // 3. Actualizar la base de datos
                $update = $pdo->prepare("UPDATE Usuario SET imagen_usuario = ? WHERE id_usuario = ?");
                $update->execute([$nuevaRutaBD, $id_usuario]);

                // 4. Modificar la variable de sesión activa
                $_SESSION['imagen_usuario'] = $nuevaRutaBD;

                // 5. BORRAR LA FOTO VIEJA DEL DISCO DURO (Si no es la por defecto)
                if ($vieja_foto && $vieja_foto !== 'uploads/usuarios/default.png') {
                    $rutaFisicaVieja = __DIR__ . '/' . $vieja_foto;
                    if (file_exists($rutaFisicaVieja)) {
                        unlink($rutaFisicaVieja); // Borrado físico definitivo
                    }
                }

                header("Location: perfil.php?upload=success");
                exit;
            }
        } catch (\PDOException $e) {
            die("Error en el servidor al actualizar fotografía.");
        }
    }
}
header("Location: perfil.php");
exit;
?>