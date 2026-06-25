<?php
// procesar_edicion.php
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario']) || !in_array($_SESSION['id_rol'], [1, 2])) {
    die("No autorizado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_inmueble      = filter_input(INPUT_POST, 'id_inmueble', FILTER_VALIDATE_INT);
    $titulo           = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_STRING);
    $id_tipo          = filter_input(INPUT_POST, 'id_tipo', FILTER_VALIDATE_INT);
    $precio           = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
    $id_estatus       = filter_input(INPUT_POST, 'id_estatus', FILTER_VALIDATE_INT); 
    $recamaras        = filter_input(INPUT_POST, 'recamaras', FILTER_VALIDATE_INT);
    $banos            = filter_input(INPUT_POST, 'banos', FILTER_VALIDATE_INT);
    $estacionamientos = filter_input(INPUT_POST, 'estacionamientos', FILTER_VALIDATE_INT);
    $superficie_m2    = filter_input(INPUT_POST, 'superficie_m2', FILTER_VALIDATE_FLOAT);
    $descripcion      = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING);
    $d_codigo         = filter_input(INPUT_POST, 'd_codigo', FILTER_SANITIZE_STRING);
    $id_asenta_cpcons = filter_input(INPUT_POST, 'id_asenta_cpcons', FILTER_SANITIZE_STRING);

    if (!$id_inmueble || !$titulo || !$precio || !$id_estatus || !$superficie_m2 || !$d_codigo || !$id_asenta_cpcons) {
        die("Error: Datos incompletos para actualizar.");
    }

    try {
        $pdo->beginTransaction();

        // 1. Verificación de propiedad por seguridad
        $stmtCheck = $pdo->prepare("SELECT id_usuario FROM Inmueble WHERE id_inmueble = ?");
        $stmtCheck->execute([$id_inmueble]);
        $owner_id = $stmtCheck->fetchColumn();


	$stmtCheck = $pdo->prepare("SELECT id_usuario FROM Inmueble WHERE id_inmueble = ?");
	$stmtCheck->execute([$id_inmueble]);
	$owner_id = $stmtCheck->fetchColumn();

	// Si no es administrador y el id de sesión no coincide con el dueño real en la BD, abortamos la transacción.
	if ($_SESSION['id_rol'] != 1 && $owner_id != $_SESSION['id_usuario']) {
	    $pdo->rollBack();
	    die("Error de seguridad: No estás autorizado para modificar este inmueble.");
	}

        // 2. Sentencia UPDATE exacta sin la columna id_operacion
        $sql = "UPDATE Inmueble SET 
                    titulo = ?, 
                    descripcion = ?, 
                    precio = ?, 
                    recamaras = ?, 
                    banos = ?, 
                    estacionamientos = ?, 
                    superficie_m2 = ?, 
                    id_estatus = ?, 
                    d_codigo = ?, 
                    id_asenta_cpcons = ? 
                WHERE id_inmueble = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$titulo, $descripcion, $precio, $recamaras, $banos, $estacionamientos, $superficie_m2, $id_estatus, $d_codigo, $id_asenta_cpcons, $id_inmueble]);

        // 3. Actualizar la relación del tipo de inmueble
        $stmtTipo = $pdo->prepare("UPDATE TipoXInmueble SET id_tipo = ? WHERE id_inmueble = ?");
        $stmtTipo->execute([$id_tipo, $id_inmueble]);

        // 4. Procesar nuevas fotos (Si el usuario decidió subirlas en la edición)
        if (isset($_FILES['imagenes_inmueble']) && !empty($_FILES['imagenes_inmueble']['name'][0])) {
            $uploadFolderDir = __DIR__ . '/uploads/inmuebles/';
            
            // Creación con propiedad y permisos seguros administrados por el servidor web
            if (!is_dir($uploadFolderDir)) {
                mkdir($uploadFolderDir, 0755, true);
                chmod($uploadFolderDir, 0755);
            }

            foreach ($_FILES['imagenes_inmueble']['name'] as $key => $name) {
                if ($_FILES['imagenes_inmueble']['error'][$key] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        
                        $newName = md5(time() . $name . $key) . '.' . $ext;
                        
                        if (move_uploaded_file($_FILES['imagenes_inmueble']['tmp_name'][$key], $uploadFolderDir . $newName)) {
                            $rutaBDInmueble = 'uploads/inmuebles/' . $newName;
                            
                            // Si es la primera de este bloque, se guarda secuencial, si no, se maneja la unicidad del DDL
                            $es_principal_val = (-1 * (time() + $key)); 

                            $stmtImg = $pdo->prepare("INSERT INTO imagenes_Inmueble (id_inmueble, ruta_imagen, es_principal) VALUES (?, ?, ?)");
                            $stmtImg->execute([$id_inmueble, $rutaBDInmueble, $es_principal_val]);
                        }
                    }
                }
            }
        }

        $pdo->commit();
        header("Location: inmueble.php?id=" . $id_inmueble . "&edit=success");
        exit;
    } catch (\PDOException $e) {
        $pdo->rollBack();
        die("Error al actualizar la ficha técnica del inmueble: " . $e->getMessage());
    }
}
?>
