<?php
require_once 'conexion.php';

// 1. Validamos que el usuario esté logueado y sea Administrador o Agente
if (!isset($_SESSION['id_usuario']) || !in_array($_SESSION['id_rol'], [1, 2])) {
    die("Acceso denegado: No tienes los permisos necesarios.");
}

$id_inmueble = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id_inmueble) {
    die("ID de inmueble inválido.");
}

try {
    // 2. Consultamos los datos actuales del inmueble cruzando con Sepomex (usando s.D_mnpio)
    $stmt = $pdo->prepare("
        SELECT i.*, s.d_asenta, s.D_mnpio, s.d_estado, s.d_ciudad 
        FROM Inmueble i
        LEFT JOIN Sepomex s ON i.d_codigo = s.d_codigo AND i.id_asenta_cpcons = s.id_asenta_cpcons
        WHERE i.id_inmueble = ?
    ");
    $stmt->execute([$id_inmueble]);
    $inmueble = $stmt->fetch();

    if (!$inmueble) {
        die("El inmueble solicitado no existe.");
    }

    // CANDADO DE SEGURIDAD: Únicamente el agente que publicó este inmueble (o el admin) puede editarlo
    if ($_SESSION['id_rol'] != 1 && $inmueble['id_usuario'] != $_SESSION['id_usuario']) {
        die("Acceso denegado: Únicamente el agente que publicó este inmueble puede realizar modificaciones.");
    }

    // 3. Traemos el id_tipo actual asignado en la tabla intermedia TipoXInmueble
    $stmtTipo = $pdo->prepare("SELECT id_tipo FROM TipoXInmueble WHERE id_inmueble = ? LIMIT 1");
    $stmtTipo->execute([$id_inmueble]);
    $id_tipo_actual = $stmtTipo->fetchColumn() ?: 1;

    // 4. CONSULTA DINÁMICA: Extraemos todo tu catálogo de tipos desde la base de datos
    $stmtTiposMaestro = $pdo->query("SELECT id_tipo, nombre_tipo FROM Tipos_de_Inmueble ORDER BY id_tipo ASC");
    $catalogo_tipos = $stmtTiposMaestro->fetchAll();

} catch (\PDOException $e) {
    die("Error en el servidor: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Editar Inmueble — BiReMo</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/registro.css" />
</head>
<body class="body-registro">

<nav>
  <a href="index.php" class="nav-logo">BiReMo</a>
  <div class="nav-btns"><a href="perfil.php" class="btn-outline">Cancelar Edición</a></div>
</nav>

<div class="registro-wrapper" style="max-width:700px; margin:30px auto;">
  <div class="registro-card">
    <form method="POST" action="procesar_edicion.php" enctype="multipart/form-data">
      <input type="hidden" name="id_inmueble" value="<?php echo $inmueble['id_inmueble']; ?>" />

      <div class="seccion-titulo">Editar Datos del Inmueble</div>
      
      <div class="form-group">
        <label for="titulo">Título Comercial</label>
        <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($inmueble['titulo']); ?>" maxlength="50" required />
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="id_tipo">Tipo de Inmueble</label>
          <select id="id_tipo" name="id_tipo" required style="width:100%; padding:10px; border:1px solid var(--gris); border-radius:6px; background: white; color: #333;">
            <?php foreach($catalogo_tipos as $tipo): ?>
              <option value="<?php echo $tipo['id_tipo']; ?>" <?php echo ($tipo['id_tipo'] == $id_tipo_actual) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($tipo['nombre_tipo']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="form-group">
          <label for="id_estatus">Esquema de Publicación / Estado</label>
          <select id="id_estatus" name="id_estatus" required style="width:100%; padding:10px; border:1px solid var(--gris); border-radius:6px; background: white; color: #333;">
            <option value="1" <?php echo $inmueble['id_estatus'] == 1 ? 'selected' : ''; ?>>En Venta</option>
            <option value="2" <?php echo $inmueble['id_estatus'] == 2 ? 'selected' : ''; ?>>En Renta</option>
            <option value="3" <?php echo $inmueble['id_estatus'] == 3 ? 'selected' : ''; ?>>Vendido</option>
            <option value="4" <?php echo $inmueble['id_estatus'] == 4 ? 'selected' : ''; ?>>Rentado</option>
            <option value="5" <?php echo $inmueble['id_estatus'] == 5 ? 'selected' : ''; ?>>Inactivo / Pausado</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="precio">Precio Mensual / Total (MXN)</label>
        <input type="number" id="precio" name="precio" value="<?php echo htmlspecialchars($inmueble['precio']); ?>" step="0.01" required />
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="recamaras">Recámaras</label>
          <input type="number" id="recamaras" name="recamaras" value="<?php echo htmlspecialchars($inmueble['recamaras'] ?? ''); ?>" />
        </div>
        <div class="form-group">
          <label for="banos">Baños</label>
          <input type="number" id="banos" name="banos" value="<?php echo htmlspecialchars($inmueble['banos'] ?? ''); ?>" />
        </div>
        <div class="form-group">
          <label for="estacionamientos">Estacionamientos</label>
          <input type="number" id="estacionamientos" name="estacionamientos" value="<?php echo htmlspecialchars($inmueble['estacionamientos'] ?? ''); ?>" />
        </div>
      </div>

      <div class="form-group">
        <label for="superficie_m2">Superficie m²</label>
        <input type="number" id="superficie_m2" name="superficie_m2" value="<?php echo htmlspecialchars($inmueble['superficie_m2']); ?>" step="0.01" required />
      </div>

      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" style="width:100%; height:80px; border:1px solid var(--gris); border-radius:6px; padding:10px; font-family:inherit;"><?php echo htmlspecialchars($inmueble['descripcion']); ?></textarea>
      </div>

      <div class="form-group">
        <label for="imagenes_inmueble">Añadir más fotografías a la galería (Opcional)</label>
        <input type="file" id="imagenes_inmueble" name="imagenes_inmueble[]" accept="image/*" multiple />
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="d_codigo">Código Postal</label>
          <input type="text" id="d_codigo" name="d_codigo" value="<?php echo htmlspecialchars($inmueble['d_codigo']); ?>" maxlength="5" required />
        </div>
        <div class="form-group">
          <label for="id_asenta_cpcons">Colonia</label>
          <select id="id_asenta_cpcons" name="id_asenta_cpcons" required style="background: white; color: #333;">
            <option value="<?php echo htmlspecialchars($inmueble['id_asenta_cpcons']); ?>" selected>
                <?php echo htmlspecialchars($inmueble['d_asenta']); ?>
            </option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="municipio">Delegación / Municipio</label>
          <input type="text" id="municipio" name="municipio" value="<?php echo htmlspecialchars($inmueble['D_mnpio'] ?? ''); ?>" style="background-color: #f3f4f6; color: #374151;" readonly />
        </div>
        <div class="form-group">
          <label for="estado">Estado</label>
          <input type="text" id="estado" name="estado" value="<?php echo htmlspecialchars($inmueble['d_estado'] ?? ''); ?>" style="background-color: #f3f4f6; color: #374151;" readonly />
        </div>
      </div>
      <div class="form-group">
        <label for="ciudad">Ciudad</label>
        <input type="text" id="ciudad" name="ciudad" value="<?php echo htmlspecialchars($inmueble['d_ciudad'] ?? ''); ?>" style="background-color: #f3f4f6; color: #374151;" readonly />
      </div>

      <button type="submit" class="btn-submit" style="background-color: var(--azul); color: white; margin-top:15px;">Guardar Cambios Permanentes</button>
    </form>
  </div>
</div>

<script>
  // Lógica asíncrona idéntica a tus formularios de registro mapeada a D_mnpio (Mayúscula) y .trim()
  document.getElementById('d_codigo').addEventListener('blur', function() {
      const cp = this.value.trim();
      const selectColonia = document.getElementById('id_asenta_cpcons');
      const inputMnpio = document.getElementById('municipio');
      const inputEstado = document.getElementById('estado');
      const inputCiudad = document.getElementById('ciudad');

      if (cp.length === 5 && !isNaN(cp)) {
          fetch(`get_colonias.php?cp=${cp}`)
              .then(response => response.json())
              .then(data => {
                  selectColonia.innerHTML = '<option value="">Selecciona una colonia</option>';
                  if(data.error || data.length === 0) {
                      alert("CP no encontrado.");
                      inputMnpio.value = "";
                      inputEstado.value = "";
                      inputCiudad.value = "";
                      return;
                  }
                  
                  // Corrección con la propiedad D_mnpio exacta
                  inputMnpio.value = data[0].D_mnpio ? data[0].D_mnpio.trim() : "No aplica";
                  inputEstado.value = data[0].d_estado ? data[0].d_estado.trim() : "No aplica";
                  inputCiudad.value = data[0].d_ciudad ? data[0].d_ciudad.trim() : "No aplica";

                  data.forEach(col => {
                      const option = document.createElement('option');
                      option.value = col.id_asenta_cpcons.trim();
                      option.textContent = col.d_asenta.trim();
                      selectColonia.appendChild(option);
                  });
              });
      }
  });
</script>
</body>
</html>