<?php
require_once '../config/database.php';
require_once '../config/helpers.php';
requiereAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM perfiles WHERE id=?');
$stmt->execute([$id]);
$p = $stmt->fetch();
if(!$p) die('Perfil no encontrado');

$gal = $pdo->prepare('SELECT * FROM galeria WHERE perfil_id=?');
$gal->execute([$id]);
$fotos = $gal->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ver perfil</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-layout">
  <?php include 'sidebar.php'; ?>
  <main class="admin-main">
    <h1><?= htmlspecialchars($p['nombre_fantasia']) ?></h1>
    <div class="actions" style="margin-top:18px;">
      <a class="mini-btn" href="solicitudes.php?estado=<?= urlencode($p['estado']) ?>">Volver a <?= htmlspecialchars($p['estado']) ?></a>
      <a class="mini-btn" href="editar.php?id=<?= $id ?>">Editar</a>
      <?php if($p['estado'] !== 'aprobado' && $p['estado'] !== 'publicado'): ?>
        <a class="mini-btn success" href="accion.php?id=<?= $id ?>&accion=aprobar">Aprobar</a>
      <?php endif; ?>
      <?php if($p['estado'] !== 'publicado'): ?>
        <a class="mini-btn success" href="accion.php?id=<?= $id ?>&accion=publicar">Publicar</a>
      <?php endif; ?>
      <a class="mini-btn" href="accion.php?id=<?= $id ?>&accion=destacar"><?= $p['destacado'] ? 'Quitar destacado' : 'Destacar' ?></a>
      <a class="mini-btn" href="accion.php?id=<?= $id ?>&accion=verificar"><?= $p['verificado'] ? 'Quitar verificado' : 'Verificar' ?></a>
      <a class="mini-btn danger" href="accion.php?id=<?= $id ?>&accion=rechazar">Rechazar</a>
    </div>

    <div class="profile-layout" style="margin-top:25px;">
      <div class="profile-box">
        <?php if($p['foto_perfil']): ?>
          <img src="../<?= htmlspecialchars($p['foto_perfil']) ?>" style="border-radius:18px;margin-bottom:18px;max-height:420px;object-fit:cover;width:100%;" alt="">
        <?php endif; ?>
        <h3 style="color:var(--gold);">Galería</h3>
        <div class="cards" style="grid-template-columns:repeat(2,1fr);margin-top:15px;">
          <?php if(!$fotos): ?><p style="color:#bbb;">No hay fotos adicionales.</p><?php endif; ?>
          <?php foreach($fotos as $f): ?>
            <img src="../<?= htmlspecialchars($f['archivo']) ?>" style="height:180px;width:100%;object-fit:cover;border-radius:14px;" alt="">
          <?php endforeach; ?>
        </div>
      </div>
      <div class="profile-box">
        <p><strong>Estado:</strong> <?= htmlspecialchars($p['estado']) ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($p['telefono']) ?></p>
        <p><strong>Correo:</strong> <?= htmlspecialchars($p['correo']) ?></p>
        <p><strong>Ciudad:</strong> <?= htmlspecialchars($p['ciudad']) ?></p>
        <p><strong>Nacionalidad:</strong> <?= htmlspecialchars($p['nacionalidad']) ?></p>
        <p><strong>Género:</strong> <?= htmlspecialchars($p['genero']) ?></p>
        <p><strong>Servicios:</strong> <?= htmlspecialchars($p['servicios']) ?></p>
        <p><strong>Características:</strong> <?= htmlspecialchars($p['caracteristicas']) ?></p>
        <p><strong>Reseña:</strong><br><?= nl2br(htmlspecialchars($p['resena'])) ?></p>
        <?php if($p['documento_identidad']): ?>
          <p><strong>Documento privado:</strong> <a class="mini-btn" href="../<?= htmlspecialchars($p['documento_identidad']) ?>" target="_blank">Ver documento</a></p>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>
</body>
</html>
