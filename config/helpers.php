<?php
function limpiar($valor) {
    return htmlspecialchars(trim($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function subirArchivo($archivo, $carpeta, $permitidos = ['jpg','jpeg','png','webp','mp4','mov','pdf']) {
    if (!isset($archivo) || $archivo['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $permitidos)) {
        return null;
    }

    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    $nombre = uniqid('lbv_', true) . '.' . $extension;
    $ruta = rtrim($carpeta, '/') . '/' . $nombre;

    if (move_uploaded_file($archivo['tmp_name'], $ruta)) {
        return $ruta;
    }

    return null;
}

function requiereAdmin() {
    session_start();
    if (!isset($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}
?>
