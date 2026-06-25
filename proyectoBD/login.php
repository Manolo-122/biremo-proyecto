<?php require_once 'conexion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Iniciar sesión — BiReMo</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/login.css" />
</head>
<body class="body-login">

<nav>
  <a href="index.php" class="nav-logo">BiReMo</a>
  <div class="nav-btns">
    <a href="registro.php" class="btn-primary">Crear cuenta</a>
  </div>
</nav>

<div class="login-wrapper">
  <div class="login-left">
    <h2>Bienvenido de regreso a BiReMo</h2>
    <p>Conéctate con compradores, agentes e inversionistas en la plataforma de inmuebles más completa de México.</p>
  </div>

  <div class="login-right">
    <div class="login-box">
      <h1>Iniciar sesión</h1>
      <p class="subtitle">Ingresa tus datos para acceder a tu cuenta</p>

      <form method="POST" action="procesar_login.php">
        <div class="form-group">
          <label for="correo">Correo electrónico</label>
          <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required />
        </div>

        <div class="form-group">
          <label for="contrasena">Contraseña</label>
          <input type="password" id="contrasena" name="contrasena" placeholder="Tu contraseña" required />
        </div>

        <button type="submit" class="btn-submit">Iniciar sesión</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>