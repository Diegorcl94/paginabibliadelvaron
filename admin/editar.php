<?php
require_once '../config/database.php';
require_once '../config/helpers.php';
requiereAdmin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM perfiles WHERE id=?');
$stmt->execute([$id]);
$p = $stmt->fetch();
if(!$p) die('Perfil no encontrado');
$mensaje = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $stmt = $pdo->prepare("UPDATE perfiles SET nombre_fantasia=?, edad=?, nacionalidad=?, genero=?, ciudad=?, telefono=?, correo=?, resena=?, servicio_ofrecer=?, servicios=?, caracteristicas=?, tono_piel=?, estatura=?, peso=?, medidas=?, horario=?, monto=?, estado=?, destacado=?, verificado=? WHERE id=?");
  $stmt->execute([
    limpiar($_POST['nombre_fantasia']), (int)$_POST['edad'], limpiar($_POST['nacionalidad']), limpiar($_POST['genero']), limpiar($_POST['ciudad']), limpiar($_POST['telefono']), limpiar($_POST['correo']), limpiar($_POST['resena']), limpiar($_POST['servicio_ofrecer']), limpiar($_POST['servicios']), limpiar($_POST['caracteristicas']), limpiar($_POST['tono_piel']), limpiar($_POST['estatura']), limpiar($_POST['peso']), limpiar($_POST['medidas']), limpiar($_POST['horario']), limpiar($_POST['monto']), limpiar($_POST['estado']), isset($_POST['destacado'])?1:0, isset($_POST['verificado'])?1:0, $id
  ]);
  $mensaje='Perfil actualizado correctamente.';
  $stmt = $pdo->prepare('SELECT * FROM perfiles WHERE id=?');
  $stmt->execute([$id]);
  $p = $stmt->fetch();
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Editar Perfil</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="admin-layout"><?php include 'sidebar.php'; ?><main class="admin-main"><h1>Editar perfil</h1><?php if($mensaje): ?><p style="color:var(--gold);margin:15px 0;"><?= $mensaje ?></p><?php endif; ?><form class="form-box" method="POST"><div class="form-grid"><input name="nombre_fantasia" value="<?= htmlspecialchars($p['nombre_fantasia']) ?>" placeholder="Nombre"><input name="edad" type="number" value="<?= (int)$p['edad'] ?>" placeholder="Edad"><input name="nacionalidad" value="<?= htmlspecialchars($p['nacionalidad']) ?>" placeholder="Nacionalidad"><input name="genero" value="<?= htmlspecialchars($p['genero']) ?>" placeholder="Género"><input name="ciudad" value="<?= htmlspecialchars($p['ciudad']) ?>" placeholder="Ciudad"><input name="telefono" value="<?= htmlspecialchars($p['telefono']) ?>" placeholder="Teléfono"><input name="correo" value="<?= htmlspecialchars($p['correo']) ?>" placeholder="Correo"><input name="servicio_ofrecer" value="<?= htmlspecialchars($p['servicio_ofrecer']) ?>" placeholder="Servicio"><textarea class="full" name="resena"><?= htmlspecialchars($p['resena']) ?></textarea><textarea class="full" name="servicios" placeholder="Servicios"><?= htmlspecialchars($p['servicios']) ?></textarea><textarea class="full" name="caracteristicas" placeholder="Características"><?= htmlspecialchars($p['caracteristicas']) ?></textarea><input name="tono_piel" value="<?= htmlspecialchars($p['tono_piel']) ?>" placeholder="Tono piel"><input name="estatura" value="<?= htmlspecialchars($p['estatura']) ?>" placeholder="Estatura"><input name="peso" value="<?= htmlspecialchars($p['peso']) ?>" placeholder="Peso"><input name="medidas" value="<?= htmlspecialchars($p['medidas']) ?>" placeholder="Medidas"><input name="horario" value="<?= htmlspecialchars($p['horario']) ?>" placeholder="Horario"><input name="monto" value="<?= htmlspecialchars($p['monto']) ?>" placeholder="Monto"><select name="estado"><option <?= $p['estado']=='pendiente'?'selected':'' ?>>pendiente</option><option <?= $p['estado']=='aprobado'?'selected':'' ?>>aprobado</option><option <?= $p['estado']=='rechazado'?'selected':'' ?>>rechazado</option><option <?= $p['estado']=='publicado'?'selected':'' ?>>publicado</option><option <?= $p['estado']=='eliminado'?'selected':'' ?>>eliminado</option></select><label><input type="checkbox" name="destacado" <?= $p['destacado']?'checked':'' ?>> Destacado</label><label><input type="checkbox" name="verificado" <?= $p['verificado']?'checked':'' ?>> Verificado</label><div class="full"><button class="btn" type="submit">Guardar cambios</button></div></div></form></main></div>
</body></html>
