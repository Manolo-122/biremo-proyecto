<?php
require_once 'conexion.php';

$id_agente = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_agente) die("Agente no válido.");

try {
    // Obtenemos los datos del Agente
    $stmt = $pdo->prepare("SELECT nombre, apellidoP, apellidoM, correo, telefono, imagen_usuario FROM Usuario WHERE id_usuario = ? AND id_rol = 2");
    $stmt->execute([$id_agente]);
    $agente = $stmt->fetch();
    if (!$agente) die("El agente solicitado no existe o no tiene el rol correspondiente.");

    // Obtenemos todos los inmuebles listados por este agente específico
    $stmtInm = $pdo->prepare("
        SELECT i.*, s.d_asenta, s.D_mnpio, img.ruta_imagen 
        FROM Inmueble i
        LEFT JOIN Sepomex s ON i.d_codigo = s.d_codigo AND i.id_asenta_cpcons = s.id_asenta_cpcons
        LEFT JOIN imagenes_Inmueble img ON i.id_inmueble = img.id_inmueble AND img.es_principal = 1
        WHERE i.id_usuario = ?
    ");
    $stmtInm->execute([$id_agente]);
    $inmuebles_agente = $stmtInm->fetchAll();
} catch (\PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Portafolio de <?php echo htmlspecialchars($agente['nombre']); ?></title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/index.css" />
</head>
<body class="body-registro" style="background:#f9fafb;">

<nav>
  <a href="index.php" class="nav-logo">BiReMo</a>
  <div class="nav-btns"><a href="index.php" class="btn-outline">Volver al Catálogo</a></div>
</nav>

<div class="container" style="max-width:1100px; margin:40px auto; padding:0 20px; display:grid; grid-template-columns:300px 1fr; gap:30px;">
  
  <!-- Tarjeta informativa del Agente -->
  <aside style="background:white; border:1px solid var(--gris); border-radius:8px; padding:20px; text-align:center; height:fit-content;">
     <img src="<?php echo htmlspecialchars($agente['imagen_usuario']); ?>" style="width:100px; height:120px; border-radius:50%; object-fit:cover; border:3px solid var(--verde); margin-bottom:10px;" />
     <h2 style="color:var(--azul); font-size:1.2rem;"><?php echo htmlspecialchars($agente['nombre'] . " " . $agente['apellidoP']); ?></h2>
     <span style="font-size:0.75rem; background:var(--gris); padding:3px 8px; border-radius:10px; font-weight:700;">AGENTE ASOCIADO</span>
     <div style="text-align:left; margin-top:20px; font-size:0.85rem; border-top:1px solid #eee; padding-top:15px;">
        <p>✉️ <?php echo htmlspecialchars($agente['correo']); ?></p>
        <p style="margin-top:5px;">📞 <?php echo htmlspecialchars($agente['telefono']); ?></p>
     </div>
  </aside>

  <!-- Lista de Inmuebles que ofrece este agente -->
  <main>
     <h2 style="color:var(--azul); margin-bottom:20px;">Propiedades Ofrecidas por este Agente</h2>
     <div class="prop-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap:20px;">
        <?php foreach($inmuebles_agente as $inm): ?>
           <div class="prop-card" style="background:white; border:1px solid var(--gris); border-radius:8px; overflow:hidden;">
              <div style="height:150px; background:#eee;">
                 <img src="<?php echo htmlspecialchars($inm['ruta_imagen'] ?? 'uploads/inmuebles/default.png'); ?>" style="width:100%; height:100%; object-fit:cover;" />
              </div>
              <div style="padding:12px;">
                 <div style="font-weight:700; color:var(--azul);">$<?php echo number_format($inm['precio'], 2); ?></div>
                 <h4 style="color:var(--verde2); font-size:0.9rem; margin:3px 0;"><?php echo htmlspecialchars($inm['titulo']); ?></h4>
                 <p style="font-size:0.75rem; color:var(--gris2);"><?php echo htmlspecialchars($inm['d_asenta']); ?></p>
                 <a href="inmueble.php?id=<?php echo $inm['id_inmueble']; ?>" style="text-decoration:none; display:block; text-align:center; background:var(--azul); color:white; font-size:0.8rem; padding:6px; border-radius:4px; margin-top:10px;">Ver Ficha</a>
              </div>
           </div>
        <?php endforeach; ?>
     </div>
  </main>
</div>
</body>
</html>