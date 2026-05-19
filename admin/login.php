<?php
session_start();

require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE usuario = ?");
    $stmt->execute([$usuario]);

    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_usuario'] = $admin['usuario'];

        header('Location: dashboard.php');
        exit;

    } else {

        $error = 'Usuario o contraseña incorrectos.';

    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Admin</title>

<style>

body{
    background:#000;
    color:#fff;
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.login-box{
    width:380px;
    background:#050505;
    border:1px solid #d4af37;
    border-radius:20px;
    padding:40px;
}

h1{
    color:#fff;
    margin-bottom:10px;
}

p{
    color:#ccc;
}

input{
    width:100%;
    padding:14px;
    margin-top:15px;
    background:#0d0d0d;
    border:1px solid #222;
    color:#fff;
    border-radius:10px;
}

button{
    margin-top:25px;
    background:#d4af37;
    color:#000;
    border:none;
    padding:14px 30px;
    border-radius:30px;
    font-weight:bold;
    cursor:pointer;
}

.error{
    color:red;
    margin-top:15px;
}

</style>

</head>
<body>

<div class="login-box">

<h1>PANEL ADMIN</h1>

<p>Acceso privado de administración.</p>

<?php if($error): ?>
<div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

<input type="text" name="usuario" placeholder="Usuario" required>

<input type="password" name="password" placeholder="Contraseña" required>

<button type="submit">Ingresar</button>

</form>

</div>

</body>
</html>