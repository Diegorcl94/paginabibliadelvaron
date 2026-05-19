<?php
require_once '../config/database.php';
require_once '../config/helpers.php';
requiereAdmin();
$id = (int)($_GET['id'] ?? 0);
$accion = $_GET['accion'] ?? '';

if ($id > 0) {
    if ($accion === 'aprobar') {
        $pdo->prepare("UPDATE perfiles SET estado='aprobado' WHERE id=?")->execute([$id]);
    }
    if ($accion === 'publicar') {
        $pdo->prepare("UPDATE perfiles SET estado='publicado' WHERE id=?")->execute([$id]);
    }
    if ($accion === 'rechazar') {
        $pdo->prepare("UPDATE perfiles SET estado='rechazado' WHERE id=?")->execute([$id]);
    }
    if ($accion === 'eliminar') {
        $pdo->prepare("UPDATE perfiles SET estado='eliminado' WHERE id=?")->execute([$id]);
    }
    if ($accion === 'destacar') {
        $pdo->prepare("UPDATE perfiles SET destacado = IF(destacado=1,0,1) WHERE id=?")->execute([$id]);
    }
    if ($accion === 'verificar') {
        $pdo->prepare("UPDATE perfiles SET verificado = IF(verificado=1,0,1) WHERE id=?")->execute([$id]);
    }
}
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'dashboard.php'));
exit;
?>
