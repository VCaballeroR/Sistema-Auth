<?php
// ============================================
// login.php  —  Inicio de sesión
// ============================================
session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: perfil.php');
    exit;
}

require_once 'config/db.php';

$error  = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $pass   = $_POST['password']   ?? '';

    if ($correo === '' || $pass === '') {
        $error = 'Por favor, completa todos los campos.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'El formato del correo no es válido.';
    } else {
        $pdo  = getDB();
        $stmt = $pdo->prepare(
            'SELECT id, nombre, correo, password FROM usuarios WHERE correo = ? LIMIT 1'
        );
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($pass, $usuario['password'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id']     = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_correo'] = $usuario['correo'];
            header('Location: perfil.php');
            exit;
        } else {
            $error = 'Credenciales incorrectas. Verifica tu correo o contraseña.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión — SistemaAuth</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="card">
  <div class="card-header">
    <div class="logo">SistemaAuth</div>
    <h1>Bienvenido</h1>
    <p>Ingresa tus credenciales para continuar</p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if (isset($_GET['logout'])): ?>
    <div class="alert alert-info">Sesión cerrada correctamente.</div>
  <?php endif; ?>

  <form method="POST" novalidate>
    <div class="form-group">
      <label for="correo">Correo electrónico</label>
      <input
        type="email"
        id="correo"
        name="correo"
        placeholder="usuario@dominio.com"
        value="<?= htmlspecialchars($correo) ?>"
        required autofocus
      >
      <ul class="req-list">
        <li>Formato: usuario@dominio.com</li>
      </ul>
    </div>

    <div class="form-group">
      <label for="password">Contraseña</label>
      <input
        type="password"
        id="password"
        name="password"
        placeholder="Tu contraseña"
        pattern="[A-Za-z0-9]{8,10}"
        minlength="8"
        maxlength="10"
        required
      >
      <ul class="req-list">
        <li>Entre 8 y 10 caracteres, solo letras y números</li>
      </ul>
    </div>

    <button type="submit" class="btn btn-primary">Iniciar sesión</button>
  </form>

  <div class="divider">¿no tienes cuenta?</div>
  <a href="registro.php" class="btn btn-secondary">Crear cuenta nueva</a>
</div>
</body>
</html>
