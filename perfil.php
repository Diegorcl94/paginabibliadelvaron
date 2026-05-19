<?php
require_once 'config/database.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM perfiles WHERE id=? AND estado='publicado'");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) die('Perfil no encontrado o no publicado.');
$gal = $pdo->prepare("SELECT * FROM galeria WHERE perfil_id=?");
$gal->execute([$id]);
$fotos = $gal->fetchAll();
$pageTitle = $p['nombre_fantasia'] . ' - La Biblia del Varón';
include 'header.php';
?>
<section class="section">
  <div class="container profile-layout">
    <div>
      <div class="slider">
        <?php if($fotos): foreach($fotos as $foto): ?>
          <img class="slide" src="<?= htmlspecialchars($foto['archivo']) ?>" alt="Galería">
        <?php endforeach; else: ?>
          <img class="slide" src="<?= htmlspecialchars($p['foto_perfil']) ?>" alt="Perfil">
        <?php endif; ?>
      </div>
      <div class="dots"></div>
    </div>
    <div class="profile-box">
      <h1 style="font-size:48px;"><?= htmlspecialchars($p['nombre_fantasia']) ?></h1>
      <span class="status">DISPONIBLE</span>
      <p style="color:#ccc;line-height:1.7;margin:15px 0;"><?= nl2br(htmlspecialchars($p['resena'])) ?></p>
      <a class="btn" href="https://wa.me/<?= preg_replace('/\D/','',$p['telefono']) ?>" target="_blank">ESCRIBIR POR WHATSAPP</a>
      <div class="attrs">
        <div class="attr"><strong>Estatura</strong><?= htmlspecialchars($p['estatura']) ?></div>
        <div class="attr"><strong>Peso</strong><?= htmlspecialchars($p['peso']) ?></div>
        <div class="attr"><strong>Medidas</strong><?= htmlspecialchars($p['medidas']) ?></div>
        <div class="attr"><strong>Figura</strong><?= htmlspecialchars($p['caracteristicas']) ?></div>
        <div class="attr"><strong>Nacionalidad</strong><?= htmlspecialchars($p['nacionalidad']) ?></div>
        <div class="attr"><strong>Edad</strong><?= (int)$p['edad'] ?> años</div>
        <div class="attr"><strong>Ciudad</strong><?= htmlspecialchars($p['ciudad']) ?></div>
        <div class="attr"><strong>Tono de piel</strong><?= htmlspecialchars($p['tono_piel']) ?></div>
        <div class="attr"><strong>Monto</strong><?= htmlspecialchars($p['monto'] ?: 'Consultar precio') ?></div>
        <div class="attr"><strong>Horario</strong><?= htmlspecialchars($p['horario']) ?></div>
      </div>
      <div class="profile-box" style="margin-top:18px;">
        <h3 style="color:var(--gold);">Perfil verificado</h3>
        <p class="legal">La verificación corresponde únicamente a revisión administrativa interna. La plataforma no coordina encuentros ni participa en acuerdos privados.</p>
      </div>
    </div>
  </div>
</section>
<?php include 'footer.php'; ?>
