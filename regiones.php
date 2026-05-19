<?php $pageTitle='Regiones'; include 'header.php'; ?>
<section class="section"><div class="container"><div class="section-title"><h2>Regiones</h2><p>Explora publicaciones por ciudad o región.</p></div><div class="cards"><?php foreach(['Punta Arenas','Santiago','Valparaíso','Concepción','Puerto Montt','La Serena'] as $r): ?><div class="card"><div class="card-body"><h3><?= $r ?></h3><p>Perfiles disponibles según publicaciones aprobadas.</p><a class="btn outline" href="index.php#escorts">Ver perfiles</a></div></div><?php endforeach; ?></div></div></section>
<?php include 'footer.php'; ?>
