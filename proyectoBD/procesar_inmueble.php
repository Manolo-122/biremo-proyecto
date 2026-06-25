<?php
// procesar_inmueble.php
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario']) || !in_array($_SESSION['id_rol'], [1, 2])) {
    die("No autorizado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo           = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_STRING);
    $id_tipo          = filter_input(INPUT_POST, 'id_tipo', FILTER_VALIDATE_INT);
    $precio           = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
    $id_estatus       = filter_input(INPUT_POST, 'id_estatus', FILTER_VALIDATE_INT); // 1 = En Venta, 2 = En Renta
    $recamaras        = filter_input(INPUT_POST, 'recamaras', FILTER_VALIDATE_INT);
    $banos            = filter_input(INPUT_POST, 'banos', FILTER_VALIDATE_INT);
    $estacionamientos = filter_input(INPUT_POST, 'estacionamientos', FILTER_VALIDATE_INT);
    $superficie_m2    = filter_input(INPUT_POST, 'superficie_m2', FILTER_VALIDATE_FLOAT);
    $descripcion      = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING);
    $d_codigo         = filter_input(INPUT_POST, 'd_codigo', FILTER_SANITIZE_STRING);
    $id_asenta_cpcons = filter_input(INPUT_POST, 'id_asenta_cpcons', FILTER_SANITIZE_STRING);
    $id_usuario       = $_SESSION['id_usuario'];

    if (!$titulo || !$precio || !$id_estatus || !$superficie_m2 || !$d_codigo || !$id_asenta_cpcons) {
        die("Error: Faltan datos críticos de composición del inmueble.");
    }

    try {
        $pdo->beginTransaction();

        // SE REMOVIÓ id_operacion TANTO EN LAS COLUMNAS COMO EN LOS VALUES DE LA CONSULTA INSERT
        $sql = "INSERT INTO Inmueble (titulo, descripcion, precio, recamaras, banos, estacionamientos, superficie_m2, id_usuario, id_estatus, d_codigo, id_asenta_cpcons) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $descripcion, $precio, $recamaras, $banos, $estacionamientos, $superficie_m2, $id_usuario, $id_estatus, $d_codigo, $id_asenta_cpcons]);
        $id_nuevo_inmueble = $pdo->lastInsertId();

        // Inserción de relación intermedia de Tipo de Inmueble
        $stmtTipo = $pdo->prepare("INSERT INTO TipoXInmueble (id_inmueble, id_tipo) VALUES (?, ?)");
        $stmtTipo->execute([$id_nuevo_inmueble, $id_tipo]);

        // Procesamiento de múltiples imágenes físicas con ruta absoluta segura
           if (isset($_FILES['imagenes_inmueble']) && count($_FILES['imagenes_inmueble']['name']) > 0) {
            $uploadFolderDir = __DIR__ . '/uploads/inmuebles/';
            
            // PHP crea la carpeta con 0755 si hace falta, volviéndose el propietario
            if (!is_dir($uploadFolderDir)) {
                mkdir($uploadFolderDir, 0755, true);
            }

            foreach ($_FILES['imagenes_inmueble']['name'] as $key => $name) {
                if ($_FILES['imagenes_inmueble']['error'][$key] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        
                        $newName = md5(time() . $name . $key) . '.' . $ext;
                        
                        if (move_uploaded_file($_FILES['imagenes_inmueble']['tmp_name'][$key], $uploadFolderDir . $newName)) {
                            $rutaBDInmueble = 'uploads/inmuebles/' . $newName;
                            
                            $es_principal_val = ($key === 0) ? 1 : (-1 * (time() + $key)); 

                            $stmtImg = $pdo->prepare("INSERT INTO imagenes_Inmueble (id_inmueble, ruta_imagen, es_principal) VALUES (?, ?, ?)");
                            $stmtImg->execute([$id_nuevo_inmueble, $rutaBDInmueble, $es_principal_val]);
                        }
                    }
                }
            }
        }

        $pdo->commit();
        header("Location: index.php?success=1");
        exit;
    } catch (\PDOException $e) {
        $pdo->rollBack();
        die("Error de Base de Datos al guardar Inmueble: " . $e->getMessage());
    }
}
?>
