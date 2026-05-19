<?php
require_once 'config/database.php';
$pageTitle = 'La Biblia del Varón - Plataforma Premium +18';
$stmt = $pdo->query("SELECT * FROM perfiles WHERE estado='publicado' ORDER BY destacado DESC, creado_en DESC LIMIT 12");
$perfiles = $stmt->fetchAll();
$categories = [
    ['name' => 'Internacional', 'copy' => 'Bellezas de todo el mundo', 'img' => 'assets/img/models/model-01.jpg'],
    ['name' => 'Gold', 'copy' => 'Perfiles premium verificados', 'img' => 'assets/img/models/model-02.jpg'],
    ['name' => 'Nuevas caras', 'copy' => 'Perfiles recién incorporados', 'img' => 'assets/img/models/model-03.jpg'],
    ['name' => 'Diversidad', 'copy' => 'Todas las opciones para ti', 'img' => 'assets/img/models/model-04.jpg'],
    ['name' => 'Independientes', 'copy' => 'Perfiles 100% independientes', 'img' => 'assets/img/models/model-05.jpg'],
    ['name' => 'Destacadas', 'copy' => 'Las más visitadas del momento', 'img' => 'assets/img/models/model-06.jpg'],
];
include 'header.php';
?>
<main class="home-page">
  <section class="cover-hero" aria-label="Portada">
    <div class="cover-slider" data-cover-slider>
      <div class="cover-slide active">
        <img src="assets/img/models/modelofoto1.png" alt="">
      </div>
      <div class="cover-slide">
        <img src="assets/img/models/modelofoto2.png" alt="">
      </div>
    </div>
    <div class="container cover-inner">
      <div class="cover-brand">
        <img src="assets/img/logo-hero.png" alt="La Biblia del Varón">
        <div class="cover-title">
          <h1>LA BIBLIA</h1>
          <span>DEL VARÓN</span>
        </div>
      </div>
      <p class="cover-copy">Donde la discreción y la experiencia <strong>premium</strong> se encuentran.</p>
      <div class="cover-actions">
        <a class="btn" href="#escorts">VER ESCORTS</a>
        <a class="btn outline" href="publicate.php">QUIERO REGISTRARME</a>
      </div>
      <aside class="privacy-badge">
        <strong>DISCRECIÓN TOTAL</strong>
        <span>Tu privacidad es nuestra prioridad</span>
      </aside>
    </div>
  </section>

  <div class="container search-box">
    <form class="search-grid" action="index.php#escorts" method="GET">
      <label class="search-field">
        <span>REGIÓN / CIUDAD</span>
        <select name="ciudad">
          <option value="">Selecciona tu región</option>
          <option>Punta Arenas</option>
          <option>Santiago</option>
          <option>Valparaíso</option>
        </select>
      </label>
      <label class="search-field">
        <span>CATEGORÍA</span>
        <select name="categoria">
          <option value="">Todas las categorías</option>
          <option>Gold</option>
          <option>Internacional</option>
          <option>Independiente</option>
        </select>
      </label>
      <label class="search-field">
        <span>EDAD</span>
        <select name="edad">
          <option value="">Selecciona edad</option>
          <option>18-25</option>
          <option>26-35</option>
          <option>36+</option>
        </select>
      </label>
      <label class="search-field">
        <span>NACIONALIDAD</span>
        <input type="text" name="nacionalidad" placeholder="Todas">
      </label>
      <button class="btn search-button" type="submit">BUSCAR</button>
    </form>
  </div>

  <section class="featured-strip" aria-label="Categorías destacadas">
    <div class="container section-heading">
      <span>Planes destacados</span>
      <h2>Categorías destacadas</h2>
      <p>Una vitrina premium para quienes desean aparecer primero y verse mejor.</p>
    </div>
    <div class="container featured-grid">
      <?php foreach($categories as $cat): ?>
      <a class="featured-card" href="#escorts" style="--cat-img:url('<?= htmlspecialchars($cat['img']) ?>')">
        <span class="featured-name"><?= htmlspecialchars($cat['name']) ?></span>
        <span class="featured-copy"><?= htmlspecialchars($cat['copy']) ?></span>
        <span class="featured-hover">VER PERFILES</span>
      </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section profiles-section" id="escorts">
    <div class="container section-heading">
      <span>Publicaciones aprobadas</span>
      <h2>Perfiles publicados</h2>
      <p>Solo aparecen perfiles aprobados y publicados por administración.</p>
    </div>
    <div class="container">
      <div class="cards">
        <?php if(!$perfiles): ?>
          <div class="card empty-card"><div class="card-body"><h3>Aún no hay perfiles publicados</h3><p>Cuando el administrador apruebe perfiles, aparecerán en esta sección.</p></div></div>
        <?php endif; ?>
        <?php foreach($perfiles as $p): ?>
        <a class="card" href="perfil.php?id=<?= $p['id'] ?>">
          <img class="card-img" src="<?= htmlspecialchars($p['foto_perfil'] ?: 'assets/img/models/model-01.jpg') ?>" alt="Perfil">
          <div class="card-body">
            <h3><?= htmlspecialchars($p['nombre_fantasia']) ?></h3>
            <p><?= htmlspecialchars($p['ciudad']) ?> · <?= (int)$p['edad'] ?> años</p>
            <div class="meta">
              <?php if($p['verificado']): ?><span class="tag">Verificado</span><?php endif; ?>
              <?php if($p['destacado']): ?><span class="tag">Destacado</span><?php endif; ?>
              <span class="tag"><?= htmlspecialchars($p['monto'] ?: 'Consultar precio') ?></span>
            </div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php include 'footer.php'; ?>
