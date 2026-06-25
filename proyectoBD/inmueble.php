<?php
require_once 'conexion.php';

$id_inmueble = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_inmueble) die("Inmueble inválido.");

try {
    // Consulta para traer los datos del inmueble, Sepomex y la información del Agente (Usuario)
    $stmt = $pdo->prepare("
        SELECT i.*, s.d_asenta, s.D_mnpio, s.d_estado, u.nombre AS agente_nombre, u.apellidoP AS agente_apellido, u.id_usuario AS agente_id
        FROM Inmueble i
        LEFT JOIN Sepomex s ON i.d_codigo = s.d_codigo AND i.id_asenta_cpcons = s.id_asenta_cpcons
        LEFT JOIN Usuario u ON i.id_usuario = u.id_usuario
        WHERE i.id_inmueble = ?
    ");
    $stmt->execute([$id_inmueble]);
    $inmueble = $stmt->fetch();
    if (!$inmueble) die("El inmueble solicitado no existe.");

    // Galería completa de imágenes
    $stmtImg = $pdo->prepare("SELECT ruta_imagen FROM imagenes_Inmueble WHERE id_inmueble = ? ORDER BY id_imagen ASC");
    $stmtImg->execute([$id_inmueble]);
    $imagenes = $stmtImg->fetchAll();
} catch (\PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title><?php echo htmlspecialchars($inmueble['titulo']); ?></title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/propiedad.css" />
</head>
<body>
<nav>
  <a href="index.php" class="nav-logo">BiReMo</a>
  <div class="nav-btns"><a href="index.php" class="btn-outline">Volver al Catálogo</a></div>
</nav>

<div class="propiedad-container" style="max-width:1100px; margin:30px auto; padding:20px; display:grid; grid-template-columns: 2fr 1fr; gap:30px;">
  
  <div class="col-izquierda">
    <!-- Galería -->
    <div style="display: flex; gap: 10px; overflow-x: auto; padding-bottom:15px; margin-bottom:15px; border-bottom:1px solid #eee;">
       <?php foreach($imagenes as $img): ?>
           <img src="<?php echo htmlspecialchars($img['ruta_imagen']); ?>" style="height: 220px; border-radius: 6px; object-fit: cover;" />
       <?php endforeach; ?>
    </div>

    <h1><?php echo htmlspecialchars($inmueble['titulo']); ?></h1>
    <h2 style="color:var(--verde2);">$<?php echo number_format($inmueble['precio'], 2); ?> MXN</h2>
    <p style="color:var(--gris2);"> <?php echo htmlspecialchars($inmueble['d_asenta'] . ", " . $inmueble['D_mnpio'] . ", " . $inmueble['d_estado']); ?></p>
    
    <div style="margin-top:15px; background:#f9fafb; padding:15px; border-radius:6px;">
       <p><strong>Recámaras:</strong> <?php echo $inmueble['recamaras'] ?? '0'; ?></p>
       <p><strong>Baños:</strong> <?php echo $inmueble['banos'] ?? '0'; ?></p>
       <p><strong>Estacionamientos:</strong> <?php echo $inmueble['estacionamientos'] ?? '0'; ?></p>
       <p><strong>Superficie:</strong> <?php echo $inmueble['superficie_m2']; ?> m²</p>
       <p style="margin-top:10px;"><strong>Descripción:</strong><br><?php echo nl2br(htmlspecialchars($inmueble['descripcion'])); ?></p>
    </div>

    <!-- ENLACE PARA VER EL PERFIL DEL AGENTE INMUEBLE -->
    <div style="margin-top:20px; padding:15px; border:1px solid var(--verde); border-radius:6px; background:#f0fdf4;">
       <p><strong>Agente encargado de la propiedad:</strong></p>
       <a href="agente.php?id=<?php echo $inmueble['agente_id']; ?>" style="color:var(--azul); font-weight:700; text-decoration:underline;">
          <?php echo htmlspecialchars($inmueble['agente_nombre'] . " " . $inmueble['agente_apellido']); ?> (Ver otros inmuebles del agente)
       </a>
    </div>
  </div>

  <!-- REGRESO DE LA SECCIÓN DE CITAS EN LA FICHA TÉCNICA -->
  <div class="col-derecha">
    <div class="visita-card" style="background:white; border:1px solid var(--gris); padding:24px; border-radius:10px; position:sticky; top:84px;">
      <h3 style="color:var(--azul); margin-bottom:15px;">Solicitar una Visita</h3>
      <form method="POST" action="procesar_cita.php">
        <input type="hidden" name="id_inmueble" value="<?php echo $inmueble['id_inmueble']; ?>" />
        
        <div class="form-group" style="margin-bottom:12px;">
          <label style="font-weight:600; font-size:0.85rem;">Fecha y Hora Deseada</label>
          <input type="datetime-local" name="dia_cita" style="width:100%; padding:8px; margin-top:4px;" required />
        </div>
        
        <div class="form-group" style="margin-bottom:15px;">
          <label style="font-weight:600; font-size:0.85rem;">Mensaje Corto o Razón</label>
          <input type="text" name="razon" placeholder="Ej. Me interesa comprarlo" style="width:100%; padding:8px; margin-top:4px;" required />
        </div>
        
        <button type="submit" style="background:var(--azul); color:white; border:none; padding:12px; width:100%; border-radius:6px; font-weight:700; cursor:pointer;">Agendar Visita</button>
      </form>
    </div>
  </div>

</div>
</body>
</html>
