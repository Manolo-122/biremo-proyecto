<?php
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

try {
    $id_usuario = $_SESSION['id_usuario'];
    
    // 1. Consulta para obtener los datos del Perfil del usuario actual
    $stmt = $pdo->prepare("
        SELECT u.*, s.d_asenta, s.D_mnpio, s.d_estado, r.nombre_rol
        FROM Usuario u
        LEFT JOIN Sepomex s ON u.d_codigo = s.d_codigo AND u.id_asenta_cpcons = s.id_asenta_cpcons
        LEFT JOIN Roles r ON u.id_rol = r.id_rol
        WHERE u.id_usuario = ?
    ");
    $stmt->execute([$id_usuario]);
    $perfil = $stmt->fetch();

    // 2. Consulta para obtener el listado de inmuebles favoritos de este usuario
    $stmtFav = $pdo->prepare("
        SELECT i.id_inmueble, i.titulo, i.precio, img.ruta_imagen
        FROM Favoritos f
        INNER JOIN Inmueble i ON f.id_inmueble = i.id_inmueble
        LEFT JOIN imagenes_Inmueble img ON i.id_inmueble = img.id_inmueble AND img.es_principal = 1
        WHERE f.id_usuario = ?
    ");
    $stmtFav->execute([$id_usuario]);
    $favoritos = $stmtFav->fetchAll();

    // 3. NUEVA CONSULTA EXCLUSIVA: Si es Administrador (1) o Agente (2), traemos sus inmuebles publicados
    $inmuebles_propios = [];
    if (in_array($perfil['id_rol'], [1, 2])) {
        $stmtPropios = $pdo->prepare("
            SELECT i.id_inmueble, i.titulo, i.precio, i.id_estatus, est.nombre_estatus, img.ruta_imagen
            FROM Inmueble i
            LEFT JOIN Estatus_Inmueble est ON i.id_estatus = est.id_estatus
            LEFT JOIN imagenes_Inmueble img ON i.id_inmueble = img.id_inmueble AND img.es_principal = 1
            WHERE i.id_usuario = ?
            ORDER BY i.id_inmueble DESC
        ");
        $stmtPropios->execute([$id_usuario]);
        $inmuebles_propios = $stmtPropios->fetchAll();
    }

} catch (\PDOException $e) {
    die("Error en el servidor: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Mi Perfil — BiReMo</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/registro.css" />
</head>
<body class="body-registro">

<nav>
  <a href="index.php" class="nav-logo">BiReMo</a>
  <ul class="nav-links" style="display:flex; list-style:none; gap:20px;">
    <li><a href="index.php" style="color:white; text-decoration:none; font-weight:600;">← Volver al Catálogo</a></li>
  </ul>
  <div class="nav-btns"><a href="logout.php" class="btn-outline">Cerrar Sesión</a></div>
</nav>

<div class="registro-wrapper" style="max-width:900px; margin:40px auto; padding: 0 20px;">
  <div class="registro-card" style="background:white; padding:30px; border-radius:12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    
    <div style="text-align:center;">
      <img src="<?php echo htmlspecialchars($perfil['imagen_usuario']); ?>" style="width:120px; height:120px; border-radius:50%; object-fit:cover; border: 4px solid var(--verde);" />
      <form method="POST" action="cambiar_foto.php" enctype="multipart/form-data" style="margin-top:10px;">
         <label for="update_foto" style="background:var(--azul); color:white; padding:5px 10px; border-radius:4px; font-size:0.8rem; cursor:pointer; font-weight:600;">Reemplazar Imagen</label>
         <input type="file" id="update_foto" name="nueva_foto" accept="image/*" style="display:none;" onchange="this.form.submit()" />
      </form>
      <h2 style="margin-top:10px; color:var(--azul);"><?php echo htmlspecialchars($perfil['nombre'] . " " . $perfil['apellidoP']); ?></h2>
      <span style="background:var(--gris); color:var(--azul); font-size:0.75rem; font-weight:700; padding:4px 12px; border-radius:20px; text-transform:uppercase;"><?php echo htmlspecialchars($perfil['nombre_rol']); ?></span>
    </div>

    <div style="text-align:left; margin-top:25px; border-top:1px solid #eee; padding-top:15px; font-size:0.9rem; line-height:1.6;">
      <p><strong>Correo Electrónico:</strong> <?php echo htmlspecialchars($perfil['correo']); ?></p>
      <p><strong>Teléfono Celular:</strong> <?php echo htmlspecialchars($perfil['telefono']); ?></p>
      <p><strong>Ubicación de Domicilio:</strong> <?php echo htmlspecialchars($perfil['d_asenta'] . ", " . $perfil['D_mnpio'] . ", " . $perfil['d_estado']); ?></p>
    </div>

    <?php if (in_array($perfil['id_rol'], [1, 2])): ?>
        <div style="margin-top:40px; border-top:2px solid var(--azul); padding-top:20px;">
           <h3 style="color:var(--azul); margin-bottom:15px; display:flex; justify-content:between; align-items:center;">
              <span>Mis Inmuebles Publicados </span>
              <a href="registro_inmueble.php" style="font-size:0.8rem; background:var(--verde); color:var(--azul); padding:5px 10px; border-radius:4px; text-decoration:none; margin-left:auto;">+ Publicar Nuevo</a>
           </h3>
           
           <?php if(count($inmuebles_propios) > 0): ?>
              <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap:20px;">
                 <?php foreach($inmuebles_propios as $prop): ?>
                    <div style="border:1px solid var(--gris); border-radius:8px; overflow:hidden; background:#f9fafb; display:flex; flex-direction:column; justify-content:space-between;">
                       <div style="position:relative;">
                          <img src="<?php echo htmlspecialchars($prop['ruta_imagen'] ?? 'uploads/inmuebles/default.png'); ?>" style="width:100%; height:130px; object-fit:cover;" />
                          <span style="position:absolute; bottom:5px; left:5px; background:rgba(0,0,0,0.7); color:white; font-size:0.7rem; padding:2px 6px; border-radius:4px;">
                             <?php echo htmlspecialchars($prop['nombre_estatus'] ?? 'Desconocido'); ?>
                          </span>
                       </div>
                       <div style="padding:12px; flex-grow:1; display:flex; flex-direction:column; justify-content:space-between;">
                          <div>
                             <span style="font-weight:700; color:var(--azul); font-size:1rem;">$<?php echo number_format($prop['precio'], 2); ?></span>
                             <h4 style="margin:4px 0 12px 0; font-size:0.85rem; color:var(--verde2); overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?php echo htmlspecialchars($prop['titulo']); ?></h4>
                          </div>
                          
                          <div style="display:flex; gap:8px;">
                             <a href="inmueble.php?id=<?php echo $prop['id_inmueble']; ?>" style="text-decoration:none; text-align:center; background:var(--gris); color:#333; font-size:0.75rem; padding:6px; border-radius:4px; flex:1; font-weight:600;">Ver Ficha</a>
                             <a href="editar_inmueble.php?id=<?php echo $prop['id_inmueble']; ?>" style="text-decoration:none; text-align:center; background:#F59E0B; color:white; font-size:0.75rem; padding:6px; border-radius:4px; flex:1; font-weight:700;">✏️ Editar</a>
                          </div>
                       </div>
                    </div>
                 <?php endforeach; ?>
              </div>
           <?php else: ?>
              <p style="color:var(--gris2); font-size:0.85rem;">Aún no has registrado ningún inmueble en la plataforma.</p>
           <?php endif; ?>
        </div>
    <?php endif; ?>

    <div style="margin-top:40px; border-top:2px solid var(--verde); padding-top:20px;">
       <h3 style="color:var(--azul); margin-bottom:15px;">Mis Inmuebles Favoritos </h3>
       <?php if(count($favoritos) > 0): ?>
          <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:15px;">
             <?php foreach($favoritos as $fav): ?>
                <div style="border:1px solid var(--gris); border-radius:6px; overflow:hidden; background:#f9fafb;">
                   <img src="<?php echo htmlspecialchars($fav['ruta_imagen'] ?? 'uploads/inmuebles/default.png'); ?>" style="width:100%; height:120px; object-fit:cover;" />
                   <div style="padding:10px; font-size:0.85rem;">
                      <span style="font-weight:700; color:var(--azul);">$<?php echo number_format($fav['precio'], 2); ?></span>
                      <h4 style="margin:4px 0; font-size:0.85rem; color:var(--verde2); overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?php echo htmlspecialchars($fav['titulo']); ?></h4>
                      <a href="inmueble.php?id=<?php echo $fav['id_inmueble']; ?>" style="color:var(--azul); text-decoration:underline; font-size:0.8rem;">Ver Ficha</a>
                   </div>
                </div>
             <?php endforeach; ?>
          </div>
       <?php else: ?>
          <p style="color:var(--gris2); font-size:0.85rem;">Aún no has agregado inmuebles a tus favoritos.</p>
       <?php endif; ?>
    </div>

  </div>
</div>
</body>
</html>