<?php 
require_once 'conexion.php'; 
$old = $_SESSION['old_data'] ?? [];
unset($_SESSION['old_data']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Crear cuenta — BiReMo</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/registro.css" />
</head>
<body class="body-registro">

<nav>
  <a href="index.php" class="nav-logo">BiReMo</a>
  <div class="nav-btns">
    <a href="login.php" class="btn-outline">Iniciar sesión</a>
  </div>
</nav>

<div class="registro-wrapper">
  <div class="registro-header">
    <h1>Crear cuenta en BiReMo</h1>
    <?php if(isset($_GET['error'])): ?>
      <p style="color: #EF4444; font-weight: 700; background: #FEE2E2; padding: 10px; border-radius: 6px; margin-top: 10px;">
         <?php echo htmlspecialchars($_GET['error']); ?>
      </p>
    <?php endif; ?>
  </div>

  <div class="registro-card">
    <form method="POST" action="procesar_registro.php" enctype="multipart/form-data">

      <div class="seccion-titulo">Datos personales</div>
      <div class="form-spacer">
        <div class="form-row">
          <div class="form-group">
            <label for="nombre">Nombre(s)</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($old['nombre'] ?? ''); ?>" maxlength="50" required />
          </div>
          <div class="form-group">
            <label for="apellidoP">Apellido Paterno</label>
            <input type="text" id="apellidoP" name="apellidoP" value="<?php echo htmlspecialchars($old['apellidoP'] ?? ''); ?>" maxlength="50" required />
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="apellidoM">Apellido Materno</label>
            <input type="text" id="apellidoM" name="apellidoM" value="<?php echo htmlspecialchars($old['apellidoM'] ?? ''); ?>" maxlength="50" required />
          </div>
          <div class="form-group">
            <label for="user">Nombre de Usuario</label>
            <input type="text" id="user" name="user" value="<?php echo htmlspecialchars($old['user'] ?? ''); ?>" maxlength="10" required />
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($old['correo'] ?? ''); ?>" maxlength="40" placeholder="correo@ejemplo.com" required />
          </div>
          <div class="form-group">
            <label for="contrasena">Contraseña</label>
            <input type="password" id="contrasena" name="contrasena" placeholder="Mayúscula, minúscula, número y símbolo" required />
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="telefono">Teléfono Celular (10 dígitos)</label>
            <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($old['telefono'] ?? ''); ?>" maxlength="10" placeholder="Ej. 5512345678" required />
          </div>
          <div class="form-group">
            <label for="imagen_usuario">Fotografía de Perfil</label>
            <input type="file" id="imagen_usuario" name="imagen_usuario" accept="image/*" />
          </div>
        </div>

        <div class="seccion-titulo">Domicilio Particular</div>
        <div class="form-row">
          <div class="form-group">
            <label for="num_ext">Número Exterior</label>
            <input type="text" id="num_ext" name="num_ext" value="<?php echo htmlspecialchars($old['num_ext'] ?? ''); ?>" maxlength="10" required />
          </div>
          <div class="form-group">
            <label for="num_int">Número Interior</label>
            <input type="text" id="num_int" name="num_int" value="<?php echo htmlspecialchars($old['num_int'] ?? ''); ?>" maxlength="10" placeholder="S/N si no aplica" required />
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="d_codigo">Código Postal</label>
            <input type="text" id="d_codigo" name="d_codigo" value="<?php echo htmlspecialchars($old['d_codigo'] ?? ''); ?>" maxlength="5" required />
          </div>
          <div class="form-group">
            <label for="id_asenta_cpcons">Colonia</label>
            <select id="id_asenta_cpcons" name="id_asenta_cpcons" disabled required>
              <option value="">Ingresa tu C.P. primero</option>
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

      </div>

      <div class="seccion-titulo">Tipo de Cuenta</div>
      <div class="rol-selector" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
        <label class="rol-card selected" onclick="selectRol(this)">
          <input type="radio" name="id_rol" value="3" checked />
          <div class="rol-nombre">Comprador</div>
        </label>
        <label class="rol-card" onclick="selectRol(this)">
          <input type="radio" name="id_rol" value="2" />
          <div class="rol-nombre">Agente Inmobiliario</div>
        </label>
      </div>

      <button type="submit" class="btn-submit" style="margin-top:24px;">Crear Cuenta</button>
    </form>
  </div>
</div>

<script>
  function selectRol(el) {
    document.querySelectorAll('.rol-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
  }

  window.addEventListener('DOMContentLoaded', () => {
    const cpInput = document.getElementById('d_codigo');
    if(cpInput.value.length === 5) {
       buscarColonias(cpInput.value, "<?php echo $old['id_asenta_cpcons'] ?? ''; ?>");
    }
  });

  document.getElementById('d_codigo').addEventListener('blur', function() {
      buscarColonias(this.value.trim(), "");
  });

  function buscarColonias(cp, seleccionado) {
      const selectColonia = document.getElementById('id_asenta_cpcons');
      const inputMnpio = document.getElementById('municipio');
      const inputEstado = document.getElementById('estado');
      const inputCiudad = document.getElementById('ciudad');

      if (cp.length === 5 && !isNaN(cp)) {
          fetch(`get_colonias.php?cp=${cp}`)
              .then(response => response.json())
              .then(data => {
                  selectColonia.innerHTML = '<option value="">Selecciona tu colonia</option>';
                  if(data.error || data.length === 0) {
                      alert("Código Postal no encontrado.");
                      selectColonia.disabled = true;
                      inputMnpio.value = "";
                      inputEstado.value = "";
                      inputCiudad.value = "";
                      return;
                  }
                  
                  // CORRECCIÓN: Acceso mapeado a D_mnpio con Mayúscula inicial
                  inputMnpio.value = data[0].D_mnpio ? data[0].D_mnpio.trim() : "No aplica";
                  inputEstado.value = data[0].d_estado ? data[0].d_estado.trim() : "No aplica";
                  inputCiudad.value = data[0].d_ciudad ? data[0].d_ciudad.trim() : "No aplica";

                  data.forEach(col => {
                      const option = document.createElement('option');
                      option.value = col.id_asenta_cpcons.trim();
                      option.textContent = col.d_asenta.trim();
                      if(col.id_asenta_cpcons.trim() === seleccionado.trim()) {
                          option.selected = true;
                      }
                      selectColonia.appendChild(option);
                  });
                  selectColonia.disabled = false;
              });
      }
  }
</script>
</body>
</html>