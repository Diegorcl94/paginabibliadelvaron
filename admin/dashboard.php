<?php
require_once '../config/database.php';
require_once '../config/helpers.php';
requiereAdmin();

$conteos = [];
$stmt = $pdo->query("SELECT estado, COUNT(*) total FROM perfiles GROUP BY estado");
foreach ($stmt->fetchAll() as $row) {
    $conteos[$row['estado']] = (int)$row['total'];
}

$pendientes = $conteos['pendiente'] ?? 0;
$aprobados = $conteos['aprobado'] ?? 0;
$publicados = $conteos['publicado'] ?? 0;
$rechazados = $conteos['rechazado'] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-layout">
  <?php include 'sidebar.php'; ?>
  <main class="admin-main">
    <h1>Dashboard</h1>
    <div class="cards admin-stats" style="margin-top:25px;">
      <a class="card" href="solicitudes.php?estado=pendiente">
        <div class="card-body">
          <h3><?= $pendientes ?></h3>
          <p>Solicitudes pendientes</p>
        </div>
      </a>
      <a class="card" href="solicitudes.php?estado=aprobado">
        <div class="card-body">
          <h3><?= $aprobados ?></h3>
          <p>Aprobados por publicar</p>
        </div>
      </a>
      <a class="card" href="solicitudes.php?estado=publicado">
        <div class="card-body">
          <h3><?= $publicados ?></h3>
          <p>Perfiles publicados</p>
        </div>
      </a>
      <a class="card" href="solicitudes.php?estado=rechazado">
        <div class="card-body">
          <h3><?= $rechazados ?></h3>
          <p>Rechazados</p>
        </div>
      </a>
    </div>
  </main>
</div>
</body>
</html>
