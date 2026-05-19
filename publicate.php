<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
$pageTitle = 'Publicítate Aquí - La Biblia del Varón';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = limpiar($_POST['nombre_fantasia']);
    $edad = (int)$_POST['edad'];
    $correo = limpiar($_POST['correo']);
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password_confirm'] ?? '';

    if ($pass !== $pass2) {
        $mensaje = 'Las contraseñas no coinciden.';
    } else {
        $foto = subirArchivo($_FILES['foto_perfil'], 'uploads/perfiles', ['jpg','jpeg','png','webp']);
        $doc = subirArchivo($_FILES['documento_identidad'], 'uploads/docs', ['jpg','jpeg','png','webp','pdf']);
        $passwordHash = password_hash($pass, PASSWORD_DEFAULT);
        $servicios = isset($_POST['servicios']) ? implode(', ', array_map('limpiar', $_POST['servicios'])) : '';
        $caracteristicas = isset($_POST['caracteristicas']) ? implode(', ', array_map('limpiar', $_POST['caracteristicas'])) : '';

        $stmt = $pdo->prepare("INSERT INTO perfiles
        (nombre_fantasia, edad, nacionalidad, genero, ciudad, telefono, correo, password, foto_perfil, documento_identidad, resena, servicio_ofrecer, servicios, caracteristicas, tono_piel, estatura, peso, medidas, horario, monto, estado)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, 'pendiente')");
        $stmt->execute([
            $nombre,
            $edad,
            limpiar($_POST['nacionalidad']),
            limpiar($_POST['genero']),
            limpiar($_POST['ciudad']),
            limpiar($_POST['telefono']),
            $correo,
            $passwordHash,
            $foto,
            $doc,
            limpiar($_POST['resena']),
            limpiar($_POST['servicio_ofrecer']),
            $servicios,
            $caracteristicas,
            limpiar($_POST['tono_piel']),
            limpiar($_POST['estatura']),
            limpiar($_POST['peso']),
            limpiar($_POST['medidas']),
            limpiar($_POST['horario']),
            limpiar($_POST['monto'])
        ]);
        $perfilId = $pdo->lastInsertId();

        if (!empty($_FILES['galeria']['name'][0])) {
            $total = min(count($_FILES['galeria']['name']), 10);
            for ($i=0; $i<$total; $i++) {
                $archivo = [
                    'name' => $_FILES['galeria']['name'][$i],
                    'type' => $_FILES['galeria']['type'][$i],
                    'tmp_name' => $_FILES['galeria']['tmp_name'][$i],
                    'error' => $_FILES['galeria']['error'][$i],
                    'size' => $_FILES['galeria']['size'][$i]
                ];
                $ruta = subirArchivo($archivo, 'uploads/perfiles', ['jpg','jpeg','png','webp','mp4','mov']);
                if ($ruta) {
                    $tipo = preg_match('/\.(mp4|mov)$/i', $ruta) ? 'video' : 'imagen';
                    $g = $pdo->prepare("INSERT INTO galeria (perfil_id, archivo, tipo) VALUES (?,?,?)");
                    $g->execute([$perfilId, $ruta, $tipo]);
                }
            }
        }
        $mensaje = 'Solicitud enviada correctamente. Quedará pendiente de revisión administrativa.';
    }
}
include 'header.php';
$serviciosLista = ['Masaje NO Profesional','Masaje a 4 manos','Masaje Craneal','Masaje Desnuda','Masaje en Lencería','Masaje Erótico','Masaje Prostático','Masaje Relajante','Masaje Tántrico','Masaje Descontracturante','Masaje Profesional','Masaje Thai','Oral Natural','Oral Preservativo','Oral Americana','Besos','Sexo Anal','Masturbación Rusa','Bailes Eróticos','Disfraces','Juguetes','Video Erótico Webcam','Eventos y Cenas','Ducha Erótica','Despedida de Solteros','Atención Personas con Discapacidad','Atención Lésbica','Parejas Hetero','Dos Hombres','Amiga para un trío','Sadomasoquismo','Reflexología','Fetichismo','Venta de Contenido Erótico','Hoteles','Viajes','Domicilios','Depto. Propio'];
$caracteristicasLista = ['Contextura Delgada','Contextura Mediana','Contextura Pequeña','Ojos Azules','Ojos Castaños','Ojos Negros','Ojos Verdes','Ojos Ámbar','Cabello Castaño','Cabello Negro','Cabello Rubio','Busto Grande','Busto Mediano','Busto Pequeño','Cola Grande','Cola Mediana','Cola Voluptuosa','Español','Francés','Inglés','Italiano','Portugués','Depilación Full','Depilación Rebaje','No Fuma','Tatuada'];
?>
<section class="form-page">
  <div class="container">
    <div class="section-title"><h2>Publicítate Aquí</h2><p>Completa tus datos. La publicación no es automática, quedará pendiente de revisión.</p></div>
    <?php if($mensaje): ?><div class="form-box" style="margin-bottom:20px;color:var(--gold);"><?= $mensaje ?></div><?php endif; ?>
    <form class="form-box" method="POST" enctype="multipart/form-data">
      <div class="form-grid">
        <input name="nombre_fantasia" placeholder="Nombre de fantasía" required>
        <input name="edad" type="number" min="18" placeholder="Edad a mostrar" required>
        <input name="nacionalidad" placeholder="Nacionalidad">
        <select name="genero"><option value="">Género</option><option>Mujer</option><option>Hombre</option><option>Trans</option><option>No binario</option></select>
        <input name="ciudad" placeholder="Ciudad">
        <input name="telefono" placeholder="Teléfono / WhatsApp">
        <input name="correo" type="email" placeholder="Correo electrónico">
        <select name="servicio_ofrecer"><option value="">Servicio a ofrecer</option><option>Escort</option><option>Masajista</option></select>
        <input name="password" type="password" placeholder="Contraseña" required>
        <input name="password_confirm" type="password" placeholder="Confirmar contraseña" required>
        <textarea class="full" name="resena" placeholder="Reseña que aparecerá en el perfil"></textarea>
        <input name="tono_piel" placeholder="Tono de piel">
        <input name="estatura" placeholder="Estatura">
        <input name="peso" placeholder="Peso">
        <input name="medidas" placeholder="Medidas">
        <input name="horario" placeholder="Horario">
        <input name="monto" placeholder="Monto o Consultar precio">
        <div class="full"><label>Foto de perfil</label><input type="file" name="foto_perfil" accept="image/*" required></div>
        <div class="full"><label>Galería de fotos/videos, máximo 10 archivos</label><input type="file" name="galeria[]" multiple accept="image/*,video/*"></div>
        <div class="full"><label>Documento de identidad para verificación privada. No será público.</label><input type="file" name="documento_identidad" accept="image/*,.pdf"></div>
        <div class="full"><h3 style="color:var(--gold);margin:15px 0;">Servicios que realiza</h3><div class="check-grid">
          <?php foreach($serviciosLista as $s): ?><label><input type="checkbox" name="servicios[]" value="<?= $s ?>"> <?= $s ?></label><?php endforeach; ?>
        </div></div>
        <div class="full"><h3 style="color:var(--gold);margin:15px 0;">Características físicas</h3><div class="check-grid">
          <?php foreach($caracteristicasLista as $c): ?><label><input type="checkbox" name="caracteristicas[]" value="<?= $c ?>"> <?= $c ?></label><?php endforeach; ?>
        </div></div>
        <div class="full"><button class="btn" type="submit">ENVIAR SOLICITUD</button></div>
      </div>
    </form>
  </div>
</section>
<?php include 'footer.php'; ?>
