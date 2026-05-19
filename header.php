<?php if (!isset($pageTitle)) $pageTitle = 'La Biblia del Varón'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="age-modal">
  <div class="age-box">
    <h2>BIENVENIDO A LA BIBLIA DEL VARÓN</h2>
    <p>Acceso exclusivo para personas mayores de 18 años. La discreción, privacidad y responsabilidad son parte de nuestra comunidad.</p>
    <div class="age-actions">
      <button class="btn" data-age-enter>INGRESAR</button>
      <button class="btn outline" data-age-exit>NO SOY MAYOR DE EDAD</button>
    </div>
  </div>
</div>
<header class="topbar">
  <div class="container header">
    <a class="logo" href="index.php" aria-label="La Biblia del Varón">
      <img src="assets/img/logo-navbar.png" alt="La Biblia del Varón">
    </a>
    <button class="mobile-menu" aria-label="Abrir menú">☰</button>
    <nav class="nav" aria-label="Menú principal">
      <a href="index.php">INICIO</a>
      <a href="index.php#escorts">ESCORTS</a>
      <a href="regiones.php">REGIONES</a>
      <a href="publicate.php">PUBLICÍTATE AQUÍ</a>
      <a href="contacto.php">CONTACTO</a>
    </nav>
    <div class="header-actions">
      <a class="btn outline" href="https://wa.me/56912345678" target="_blank" rel="noopener">WHATSAPP</a>
      <a class="btn outline" href="admin/login.php">INICIAR SESIÓN</a>
      <a class="btn" href="publicate.php">REGISTRARSE</a>
    </div>
  </div>
</header>
