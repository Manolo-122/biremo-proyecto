<?php
require_once 'conexion.php';
if (!isset($_SESSION['id_usuario']) || !in_array($_SESSION['id_rol'], [1, 2])) {
    die("Acceso restringido.");
}

try {
    // CONSULTA DINÁMICA: Traemos todos los tipos registrados en tu catálogo maestro de la base de datos
    $stmtTipos = $pdo->query("SELECT id_tipo, nombre_tipo FROM Tipos_de_Inmueble ORDER BY id_tipo ASC");
    $tipos_inmueble = $stmtTipos->fetchAll();
} catch (\PDOException $e) {
    die("Error al cargar los tipos de inmueble: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Publicar Inmueble — BiReMo</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/registro.css" />
</head>
<body class="body-registro">

<nav>
  <a href="index.php" class="nav-logo">BiReMo</a>
  <div class="nav-btns"><a href="index.php" class="btn-outline">Volver al Inicio</a></div>
</nav>

<div class="registro-wrapper" style="max-width:700px; margin:30px auto;">
  <div class="registro-card">
    <form method="POST" action="procesar_inmueble.php" enctype="multipart/form-data">
      <div class="seccion-titulo">Dar de Alta Nuevo Inmueble</div>
      
      <div class="form-group">
        <label for="titulo">Título Comercial</label>
        <input type="text" id="titulo" name="titulo" maxlength="50" required />
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="id_tipo">Tipo de Inmueble</label>
          <select id="id_tipo" name="id_tipo" required style="width:100%; padding:10px; border:1px solid var(--gris); border-radius:6px; background: white;">
            <option value="">-- Selecciona el tipo --</option>
            <?php foreach($tipos_inmueble as $tipo): ?>
              <option value="<?php echo $tipo['id_tipo']; ?>">
                <?php echo htmlspecialchars($tipo['nombre_tipo']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="form-group">
          <label for="id_estatus">Esquema de Publicación</label>
          <select id="id_estatus" name="id_estatus" required style="width:100%; padding:10px; border:1px solid var(--gris); border-radius:6px; background: white;">
            <option value="1">En Venta</option>
            <option value="2">En Renta</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="precio">Precio Mensual / Total (MXN)</label>
        <input type="number" id="precio" name="precio" step="0.01" required />
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="recamaras">Recámaras</label>
          <input type="number" id="recamaras" name="recamaras" />
        </div>
        <div class="form-group">
          <label for="banos">Baños</label>
          <input type="number" id="banos" name="banos" />
        </div>
        <div class="form-group">
          <label for="estacionamientos">Estacionamientos</label>
          <input type="number" id="estacionamientos" name="estacionamientos" />
        </div>
      </div>

      <div class="form-group">
        <label for="superficie_m2">Superficie m²</label>
        <input type="number" id="superficie_m2" name="superficie_m2" step="0.01" required />
      </div>

      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" style="width:100%; height:80px; border:1px solid var(--gris); border-radius:6px; padding:10px; font-family: inherit;"></textarea>
      </div>

      <div class="form-group">
        <label for="imagenes_inmueble">Selecciona las fotografías del inmueble (Mínimo una)</label>
        <input type="file" id="imagenes_inmueble" name="imagenes_inmueble[]" accept="image/*" multiple required />
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="d_codigo">Código Postal</label>
          <input type="text" id="d_codigo" name="d_codigo" maxlength="5" required />
        </div>
        <div class="form-group">
          <label for="id_asenta_cpcons">Colonia</label>
          <select id="id_asenta_cpcons" name="id_asenta_cpcons" disabled required>
            <option value="">Ingresa el CP primero</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="municipio">Delegación / Municipio</label>
          <input type="text" id="municipio" name="municipio" style="background-color: #f3f4f6; color: #374151;" readonly />
        </div>
        <div class="form-group">
          <label for="estado">Estado</label>
          <input type="text" id="estado" name="estado" style="background-color: #f3f4f6; color: #374151;" readonly />
        </div>
      </div>
      <div class="form-group">
        <label for="ciudad">Ciudad</label>
        <input type="text" id="ciudad" name="ciudad" style="background-color: #f3f4f6; color: #374151;" readonly />
      </div>

      <button type="submit" class="btn-submit">Publicar Inmueble</button>
    </form>
  </div>
</div>

<script>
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
                      selectColonia.disabled = true;
                      inputMnpio.value = "";
                      inputEstado.value = "";
                      inputCiudad.value = "";
                      return;
                  }
                  
                  inputMnpio.value = data[0].D_mnpio ? data[0].D_mnpio.trim() : "No aplica";
                  inputEstado.value = data[0].d_estado ? data[0].d_estado.trim() : "No aplica";
                  inputCiudad.value = data[0].d_ciudad ? data[0].d_ciudad.trim() : "No aplica";

                  data.forEach(col => {
                      const option = document.createElement('option');
                      option.value = col.id_asenta_cpcons.trim();
                      option.textContent = col.d_asenta.trim();
                      selectColonia.appendChild(option);
                  });
                  selectColonia.disabled = false;
              });
      }
  });
</script>
</body>
</html>