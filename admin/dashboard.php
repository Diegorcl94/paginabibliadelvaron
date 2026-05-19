<?php
require_once '../config/database.php';
require_once '../config/helpers.php';
requiereAdmin();
$pendientes = $pdo->query("SELECT COUNT(*) total FROM perfiles WHERE estado='pendiente'")->fetch()['total'];
$publicados = $pdo->query("SELECT COUNT(*) total FROM perfiles WHERE estado='publicado'")->fetch()['total'];
$rechazados = $pdo->query("SELECT COUNT(*) total FROM perfiles WHERE estado='rechazado'")->fetch()['total'];
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Dashboard</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="admin-layout"><?php include 'sidebar.php'; ?><main class="admin-main"><h1>Dashboard</h1><div class="cards" style="margin-top:25px;"><div class="card"><div class="card-body"><h3><?= $pendientes ?></h3><p>Solicitudes pendientes</p></div></div><div class="card"><div class="card-body"><h3><?= $publicados ?></h3><p>Perfiles publicados</p></div></div><div class="card"><div class="card-body"><h3><?= $rechazados ?></h3><p>Rechazados</p></div></div></div></main></div>
</body></html>
