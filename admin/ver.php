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
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Ver Perfil</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="admin-layout"><?php include 'sidebar.php'; ?><main class="admin-main"><h1><?= htmlspecialchars($p['nombre_fantasia']) ?></h1><div class="profile-layout" style="margin-top:25px;"><div class="profile-box"><?php if($p['foto_perfil']): ?><img src="../<?= htmlspecialchars($p['foto_perfil']) ?>" style="border-radius:18px;margin-bottom:18px;max-height:420px;object-fit:cover;width:100%;"><?php endif; ?><h3 style="color:var(--gold);">Galería</h3><div class="cards" style="grid-template-columns:repeat(2,1fr);margin-top:15px;"><?php foreach($fotos as $f): ?><img src="../<?= htmlspecialchars($f['archivo']) ?>" style="height:180px;width:100%;object-fit:cover;border-radius:14px;"><?php endforeach; ?></div></div><div class="profile-box"><p><strong>Estado:</strong> <?= htmlspecialchars($p['estado']) ?></p><p><strong>Teléfono:</strong> <?= htmlspecialchars($p['telefono']) ?></p><p><strong>Correo:</strong> <?= htmlspecialchars($p['correo']) ?></p><p><strong>Ciudad:</strong> <?= htmlspecialchars($p['ciudad']) ?></p><p><strong>Nacionalidad:</strong> <?= htmlspecialchars($p['nacionalidad']) ?></p><p><strong>Género:</strong> <?= htmlspecialchars($p['genero']) ?></p><p><strong>Servicios:</strong> <?= htmlspecialchars($p['servicios']) ?></p><p><strong>Características:</strong> <?= htmlspecialchars($p['caracteristicas']) ?></p><p><strong>Reseña:</strong><br><?= nl2br(htmlspecialchars($p['resena'])) ?></p><?php if($p['documento_identidad']): ?><p><strong>Documento privado:</strong> <a class="mini-btn" href="../<?= htmlspecialchars($p['documento_identidad']) ?>" target="_blank">Ver documento</a></p><?php endif; ?><div class="actions" style="margin-top:20px;"><a class="mini-btn" href="editar.php?id=<?= $id ?>">Editar</a><a class="mini-btn success" href="accion.php?id=<?= $id ?>&accion=publicar">Publicar</a><a class="mini-btn danger" href="accion.php?id=<?= $id ?>&accion=rechazar">Rechazar</a></div></div></div></main></div>
</body></html>
