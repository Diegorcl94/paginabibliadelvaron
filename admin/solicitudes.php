<?php
require_once '../config/database.php';
require_once '../config/helpers.php';
requiereAdmin();
$estado = $_GET['estado'] ?? 'pendiente';
$stmt = $pdo->prepare("SELECT * FROM perfiles WHERE estado=? ORDER BY creado_en DESC");
$stmt->execute([$estado]);
$perfiles = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Solicitudes</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="admin-layout"><?php include 'sidebar.php'; ?><main class="admin-main"><h1>Solicitudes: <?= htmlspecialchars($estado) ?></h1><div style="overflow-x:auto;margin-top:25px;"><table class="table"><thead><tr><th>Foto</th><th>Nombre</th><th>Ciudad</th><th>Edad</th><th>Estado</th><th>Acciones</th></tr></thead><tbody><?php foreach($perfiles as $p): ?><tr><td><?php if($p['foto_perfil']): ?><img src="../<?= htmlspecialchars($p['foto_perfil']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:10px;"><?php endif; ?></td><td><?= htmlspecialchars($p['nombre_fantasia']) ?></td><td><?= htmlspecialchars($p['ciudad']) ?></td><td><?= (int)$p['edad'] ?></td><td><?= htmlspecialchars($p['estado']) ?></td><td><div class="actions"><a class="mini-btn" href="ver.php?id=<?= $p['id'] ?>">Ver</a><a class="mini-btn" href="editar.php?id=<?= $p['id'] ?>">Editar</a><a class="mini-btn success" href="accion.php?id=<?= $p['id'] ?>&accion=aprobar">Aprobar</a><a class="mini-btn success" href="accion.php?id=<?= $p['id'] ?>&accion=publicar">Publicar</a><a class="mini-btn" href="accion.php?id=<?= $p['id'] ?>&accion=destacar">Destacar</a><a class="mini-btn" href="accion.php?id=<?= $p['id'] ?>&accion=verificar">Verificar</a><a class="mini-btn danger" href="accion.php?id=<?= $p['id'] ?>&accion=rechazar">Rechazar</a><a class="mini-btn danger" onclick="return confirm('¿Eliminar perfil?')" href="accion.php?id=<?= $p['id'] ?>&accion=eliminar">Eliminar</a></div></td></tr><?php endforeach; ?></tbody></table></div></main></div>
</body></html>
