<?php
// procesar_registro.php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Almacenamos temporalmente los datos en la sesión por si ocurre un error de validación
    $_SESSION['old_data'] = $_POST;

    $nombre    = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $apellidoP = filter_input(INPUT_POST, 'apellidoP', FILTER_SANITIZE_STRING);
    $apellidoM = filter_input(INPUT_POST, 'apellidoM', FILTER_SANITIZE_STRING);
    $user      = filter_input(INPUT_POST, 'user', FILTER_SANITIZE_STRING);
    $id_rol    = filter_input(INPUT_POST, 'id_rol', FILTER_VALIDATE_INT);
    $correo    = filter_input(INPUT_POST, 'correo', FILTER_VALIDATE_EMAIL);
    $password  = $_POST['contrasena']; 
    $telefono  = filter_input(INPUT_POST, 'telefono', FILTER_SANITIZE_STRING);
    $num_ext   = filter_input(INPUT_POST, 'num_ext', FILTER_SANITIZE_STRING);
    $num_int   = filter_input(INPUT_POST, 'num_int', FILTER_SANITIZE_STRING);
    $d_codigo  = filter_input(INPUT_POST, 'd_codigo', FILTER_SANITIZE_STRING);
    $id_asenta_cpcons = filter_input(INPUT_POST, 'id_asenta_cpcons', FILTER_SANITIZE_STRING);

    if (!$correo) {
        header("Location: registro.php?error=" . urlencode("El formato del correo electrónico es inválido."));
        exit;
    }
    if (!preg_match('/^[0-9]{10}$/', $telefono)) {
        header("Location: registro.php?error=" . urlencode("El teléfono debe contener exactamente 10 dígitos numéricos."));
        exit;
    }
    if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
        header("Location: registro.php?error=" . urlencode("La contraseña debe incluir al menos una mayúscula, una minúscula, un número y un carácter especial."));
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $rutaBDImagen = 'uploads/usuarios/default.png';

    if (isset($_FILES['imagen_usuario']) && $_FILES['imagen_usuario']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['imagen_usuario']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $newName = md5(time() . $_FILES['imagen_usuario']['name']) . '.' . $ext;
            
            $uploadFolderDir = __DIR__ . '/uploads/usuarios/';
            
            // Si la carpeta no existe, PHP la crea con 0755. 
            // Al ser creada por el servidor web, tendrá permisos de escritura automáticos.
            if (!is_dir($uploadFolderDir)) {
                mkdir($uploadFolderDir, 0755, true); 
            }
            
            if (move_uploaded_file($_FILES['imagen_usuario']['tmp_name'], $uploadFolderDir . $newName)) {
                $rutaBDImagen = 'uploads/usuarios/' . $newName;
            }
        }
    }
    try {
        $sql = "INSERT INTO Usuario (nombre, apellidoP, apellidoM, `user`, id_rol, correo, contrasena, fecha_registro, ultimo_acceso, telefono, num_ext, num_int, imagen_usuario, d_codigo, id_asenta_cpcons) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NULL, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $apellidoP, $apellidoM, $user, $id_rol, $correo, $passwordHash, $telefono, $num_ext, $num_int, $rutaBDImagen, $d_codigo, $id_asenta_cpcons]);

        // Si el registro es exitoso, limpiamos los datos del viejo formulario
        unset($_SESSION['old_data']);

        $_SESSION['id_usuario'] = $pdo->lastInsertId();
        $_SESSION['nombre'] = $nombre;
        $_SESSION['id_rol'] = $id_rol;
        $_SESSION['imagen_usuario'] = $rutaBDImagen;

        header("Location: index.php");
        exit;
    } catch (\PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            header("Location: registro.php?error=" . urlencode("El correo, teléfono o usuario ya existe en el sistema."));
            exit;
        }
        header("Location: registro.php?error=" . urlencode("Error al guardar en la base de datos."));
        exit;
    }
}
?>