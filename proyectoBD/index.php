<?php 
require_once 'conexion.php'; 

// Captura de los filtros desde la URL
$precio_max    = filter_input(INPUT_GET, 'precio_max', FILTER_VALIDATE_FLOAT);
$filtro_estado = filter_input(INPUT_GET, 'filtro_estado', FILTER_SANITIZE_STRING);
$m2_min        = filter_input(INPUT_GET, 'm2_min', FILTER_VALIDATE_FLOAT);

try {
    // 1. OBTENER LISTADO ÚNICO DE ESTADOS DESDE TU TABLA SEPOMEX
    $stmtEstados = $pdo->query("SELECT DISTINCT d_estado FROM Sepomex WHERE d_estado IS NOT NULL AND d_estado != '' ORDER BY d_estado ASC");
    $lista_estados = $stmtEstados->fetchAll(PDO::FETCH_COLUMN);

    // 2. CONSTRUCCIÓN DE LA CONSULTA PRINCIPAL DE INMUEBLES
    // CORRECCIÓN: Agregamos el JOIN a Estatus_Inmueble para traer el nombre_estatus
    $sql = "SELECT i.*, s.d_asenta, s.D_mnpio, s.d_estado, est.nombre_estatus, img.ruta_imagen 
            FROM Inmueble i
            LEFT JOIN Sepomex s ON i.d_codigo = s.d_codigo AND i.id_asenta_cpcons = s.id_asenta_cpcons
            LEFT JOIN Estatus_Inmueble est ON i.id_estatus = est.id_estatus
            LEFT JOIN imagenes_Inmueble img ON i.id_inmueble = img.id_inmueble AND img.es_principal = 1
            WHERE 1=1";
    
    $params = [];
    if ($precio_max) {
        $sql .= " AND i.precio <= ?";
        $params[] = $precio_max;
    }
    if ($filtro_estado) {
        $sql .= " AND s.d_estado = ?";
        $params[] = $filtro_estado;
    }
    if ($m2_min) {
        $sql .= " AND i.superficie_m2 >= ?";
        $params[] = $m2_min;
    }
    
    $sql .= " ORDER BY i.id_inmueble DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $inmuebles = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Error al consultar catálogo de inmuebles: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>BiReMo — Catálogo de Inmuebles</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/index.css" />
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">BiReMo</a>
  <div class="nav-btns">
    <?php if(isset($_SESSION['id_usuario'])): ?>
        <a href="perfil.php" style="display:flex; align-items:center; text-decoration:none; margin-right:15px; color:white;">
          <img src="<?php echo htmlspecialchars($_SESSION['imagen_usuario']); ?>" style="width:35px; height:35px; border-radius:50%; object-fit:cover; margin-right:8px;" />
          <span><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
        </a>
        <?php if(in_array($_SESSION['id_rol'], [1, 2])): ?>
            <a href="registro_inmueble.php" class="btn-primary">Publicar Inmueble</a>
        <?php endif; ?>
        <a href="logout.php" class="btn-outline">Salir</a>
    <?php else: ?>
        <a href="login.php" class="btn-outline">Iniciar sesión</a>
        <a href="registro.php" class="btn-primary">Registrarse</a>
    <?php endif; ?>
  </div>
</nav>

<div class="main-layout" style="max-width: 1200px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: 280px 1fr; gap: 30px;">
  
  <aside class="filtro-sidebar" style="background: white; border: 1px solid var(--gris); border-radius: 8px; padding: 20px; height: fit-content; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
    <h3 style="color: var(--azul); margin-bottom: 15px; font-size: 1.1rem; border-bottom: 2px solid var(--verde); padding-bottom: 5px;">Filtrar Inmuebles</h3>
    <form method="GET" action="index.php">
      
      <div class="form-group" style="margin-bottom: 15px;">
        <label style="font-size:0.85rem; font-weight:600;">Precio Máximo (MXN)</label>
        <input type="number" name="precio_max" value="<?php echo htmlspecialchars($_GET['precio_max'] ?? ''); ?>" placeholder="Ej. 2000000" style="width:100%; padding:8px; margin-top:4px;" />
      </div>
      
      <div class="form-group" style="margin-bottom: 15px;">
        <label style="font-size:0.85rem; font-weight:600;">Estado de la República</label>
        <select name="filtro_estado" style="width:100%; padding:8px; margin-top:4px; border:1px solid var(--gris); border-radius:6px; background:white; color:#333;">
          <option value="">Todos los Estados</option>
          <?php foreach($lista_estados as $est): ?>
            <option value="<?php echo htmlspecialchars($est); ?>" <?php echo (isset($_GET['filtro_estado']) && $_GET['filtro_estado'] === $est) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($est); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group" style="margin-bottom: 20px;">
        <label style="font-size:0.85rem; font-weight:600;">Metros Cuadrados Mínimos (m²)</label>
        <input type="number" name="m2_min" value="<?php echo htmlspecialchars($_GET['m2_min'] ?? ''); ?>" placeholder="Ej. 60" style="width:100%; padding:8px; margin-top:4px;" />
      </div>

      <button type="submit" class="btn-submit" style="padding: 10px; font-size: 0.9rem; width:100%;">Aplicar Filtros</button>
      <a href="index.php" style="display:block; text-align:center; margin-top:10px; font-size:0.85rem; color:var(--gris2); text-decoration:none;">Limpiar todos los filtros</a>
    </form>
  </aside>

  <main>
    <h2 style="color:var(--azul); margin-bottom:24px;">Resultados de Búsqueda</h2>
    <div class="prop-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:24px;">
      <?php if(count($inmuebles) > 0): ?>
        <?php foreach($inmuebles as $inm): ?>
          <article class="prop-card" style="background:white; border:1px solid var(--gris); border-radius:8px; overflow:hidden; display:flex; flex-direction:column; justify-content:space-between; position:relative;">
            
            <?php if(isset($_SESSION['id_usuario'])): ?>
              <form method="POST" action="agregar_favorito.php" style="position:absolute; top:10px; right:10px; z-index:10;">
                <input type="hidden" name="id_inmueble" value="<?php echo $inm['id_inmueble']; ?>" />
                <button type="submit" style="background: rgba(255,255,255,0.9); border:none; border-radius:50%; width:32px; height:32px; cursor:pointer; font-size:1.1rem; box-shadow:0 2px 4px rgba(0,0,0,0.2);" title="Agregar a Favoritos">❤️</button>
              </form>
            <?php endif; ?>

            <div class="prop-img-container" style="height:180px; background:#eee; position:relative;">
              <?php if(!empty($inm['ruta_imagen'])): ?>
                <img src="<?php echo htmlspecialchars($inm['ruta_imagen']); ?>" style="width:100%; height:100%; object-fit:cover;" alt="Inmueble" />
              <?php else: ?>
                <div style="display:flex; align-items:center; justify-content:center; height:100%; color:var(--gris2); font-weight:600; font-size:0.85rem;">Sin fotografía</div>
              <?php endif; ?>

              <span style="position: absolute; bottom: 10px; left: 10px; background: rgba(0, 51, 102, 0.85); color: white; padding: 4px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                 <?php echo htmlspecialchars($inm['nombre_estatus'] ?? 'Disponible'); ?>
              </span>
            </div>

            <div class="prop-card-body" style="padding: 15px; flex-grow:1; display:flex; flex-direction:column; justify-content:space-between;">
              <div>
                <div class="prop-precio" style="font-size:1.15rem; font-weight:700; color:var(--azul);">$<?php echo number_format($inm['precio'], 2); ?> MXN</div>
                <h3 style="margin:5px 0; font-size:0.95rem; color:var(--verde2); font-weight:600;"><?php echo htmlspecialchars($inm['titulo']); ?></h3>
                <p style="font-size:0.8rem; color:var(--gris2); margin-bottom:10px;"><?php echo htmlspecialchars($inm['d_asenta'] . ", " . $inm['D_mnpio'] . ", " . $inm['d_estado']); ?></p>
              </div>
              
              <div style="margin-top:auto;">
                <a href="inmueble.php?id=<?php echo $inm['id_inmueble']; ?>" class="btn-detalle" style="text-decoration:none; display:block; text-align:center; background:var(--verde); padding:8px; border-radius:6px; color:var(--azul); font-weight:700; font-size:0.85rem;">Ver Ficha Técnica</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
         <p style="color:var(--gris2); grid-column: 1 / -1; font-size:0.95rem; background:#f3f4f6; padding:15px; border-radius:6px; text-align:center;">No se localizaron inmuebles en este Estado que cumplan con los filtros especificados.</p>
      <?php endif; ?>
    </div>
  </main>

</div>
</body>
</html>
