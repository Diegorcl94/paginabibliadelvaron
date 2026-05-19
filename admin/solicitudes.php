<?php
require_once '../config/database.php';
require_once '../config/helpers.php';
requiereAdmin();

$estadosPermitidos = ['pendiente', 'aprobado', 'publicado', 'rechazado', 'eliminado', 'todos'];
$estado = $_GET['estado'] ?? 'pendiente';
if (!in_array($estado, $estadosPermitidos, true)) {
    $estado = 'pendiente';
}

if ($estado === 'todos') {
    $stmt = $pdo->query("SELECT * FROM perfiles ORDER BY creado_en DESC");
} else {
    $stmt = $pdo->prepare("SELECT * FROM perfiles WHERE estado=? ORDER BY creado_en DESC");
    $stmt->execute([$estado]);
}
$perfiles = $stmt->fetchAll();

$titulos = [
    'pendiente' => 'Solicitudes pendientes',
    'aprobado' => 'Aprobados por publicar',
    'publicado' => 'Perfiles publicados',
    'rechazado' => 'Rechazados',
    'eliminado' => 'Eliminados',
    'todos' => 'Todos los perfiles',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titulos[$estado]) ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-layout">
  <?php include 'sidebar.php'; ?>
  <main class="admin-main">
    <h1><?= htmlspecialchars($titulos[$estado]) ?></h1>

    <div class="admin-tabs">
      <a class="<?= $estado === 'pendiente' ? 'active' : '' ?>" href="solicitudes.php?estado=pendiente">Pendientes</a>
      <a class="<?= $estado === 'aprobado' ? 'active' : '' ?>" href="solicitudes.php?estado=aprobado">Aprobados</a>
      <a class="<?= $estado === 'publicado' ? 'active' : '' ?>" href="solicitudes.php?estado=publicado">Publicados</a>
      <a class="<?= $estado === 'rechazado' ? 'active' : '' ?>" href="solicitudes.php?estado=rechazado">Rechazados</a>
      <a class="<?= $estado === 'todos' ? 'active' : '' ?>" href="solicitudes.php?estado=todos">Todos</a>
    </div>

    <div style="overflow-x:auto;margin-top:25px;">
      <table class="table">
        <thead>
          <tr>
            <th>Foto</th>
            <th>Nombre</th>
            <th>Ciudad</th>
            <th>Edad</th>
            <th>Estado</th>
            <th>Flags</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$perfiles): ?>
            <tr>
              <td colspan="7" style="padding:28px;color:#bbb;">No hay perfiles en esta sección.</td>
            </tr>
          <?php endif; ?>
          <?php foreach($perfiles as $p): ?>
            <tr>
              <td>
                <?php if($p['foto_perfil']): ?>
                  <img src="../<?= htmlspecialchars($p['foto_perfil']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:10px;" alt="">
                <?php else: ?>
                  <span class="tag">Sin foto</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($p['nombre_fantasia']) ?></td>
              <td><?= htmlspecialchars($p['ciudad']) ?></td>
              <td><?= (int)$p['edad'] ?></td>
              <td><span class="tag"><?= htmlspecialchars($p['estado']) ?></span></td>
              <td>
                <div class="meta">
                  <?php if($p['verificado']): ?><span class="tag">Verificado</span><?php endif; ?>
                  <?php if($p['destacado']): ?><span class="tag">Destacado</span><?php endif; ?>
                </div>
              </td>
              <td>
                <div class="actions">
                  <a class="mini-btn" href="ver.php?id=<?= $p['id'] ?>">Ver</a>
                  <a class="mini-btn" href="editar.php?id=<?= $p['id'] ?>">Editar</a>
                  <?php if($p['estado'] !== 'aprobado' && $p['estado'] !== 'publicado'): ?>
                    <a class="mini-btn success" href="accion.php?id=<?= $p['id'] ?>&accion=aprobar">Aprobar</a>
                  <?php endif; ?>
                  <?php if($p['estado'] !== 'publicado'): ?>
                    <a class="mini-btn success" href="accion.php?id=<?= $p['id'] ?>&accion=publicar">Publicar</a>
                  <?php endif; ?>
                  <a class="mini-btn" href="accion.php?id=<?= $p['id'] ?>&accion=destacar"><?= $p['destacado'] ? 'Quitar destacado' : 'Destacar' ?></a>
                  <a class="mini-btn" href="accion.php?id=<?= $p['id'] ?>&accion=verificar"><?= $p['verificado'] ? 'Quitar verificado' : 'Verificar' ?></a>
                  <?php if($p['estado'] !== 'rechazado'): ?>
                    <a class="mini-btn danger" href="accion.php?id=<?= $p['id'] ?>&accion=rechazar">Rechazar</a>
                  <?php endif; ?>
                  <a class="mini-btn danger" onclick="return confirm('¿Eliminar perfil?')" href="accion.php?id=<?= $p['id'] ?>&accion=eliminar">Eliminar</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>
</body>
</html>
