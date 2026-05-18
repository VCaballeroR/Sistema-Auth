<?php
// ============================================
// cambiar_password.php  —  Cambio de contraseña
// ============================================
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/db.php';
$pdo = getDB();

$stmt = $pdo->prepare('SELECT id, nombre, correo, password FROM usuarios WHERE id = ? LIMIT 1');
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

if (!$usuario) { session_destroy(); header('Location: login.php'); exit; }

$errores = [];
$exito   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass_actual   = $_POST['password_actual']   ?? '';
    $pass_nueva    = $_POST['password_nueva']     ?? '';
    $pass_confirma = $_POST['password_confirma']  ?? '';

    if ($pass_actual === '') $errores[] = 'Debes ingresar tu contraseña actual.';

    if ($pass_nueva === '') {
        $errores[] = 'La nueva contraseña no puede estar vacía.';
    } elseif (!preg_match('/^[A-Za-z0-9]{8,10}$/', $pass_nueva)) {
        $errores[] = 'La nueva contraseña debe tener entre 8 y 10 caracteres, solo letras y números.';
    }

    if ($pass_nueva !== $pass_confirma) {
        $errores[] = 'La nueva contraseña y su confirmación no coinciden.';
    }

    if (empty($errores) && !password_verify($pass_actual, $usuario['password'])) {
        $errores[] = 'La contraseña actual es incorrecta.';
    }

    if (empty($errores) && password_verify($pass_nueva, $usuario['password'])) {
        $errores[] = 'La nueva contraseña no puede ser igual a la actual.';
    }

    if (empty($errores)) {
        $hash = password_hash($pass_nueva, PASSWORD_DEFAULT);
        $upd  = $pdo->prepare('UPDATE usuarios SET password = ? WHERE id = ?');
        $upd->execute([$hash, $usuario['id']]);
        $exito = '¡Contraseña actualizada correctamente!';
    }
}

$inicial = strtoupper(mb_substr($usuario['nombre'], 0, 1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cambiar contraseña — SistemaAuth</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="card card-wide">
  <nav class="profile-nav">
    <a href="perfil.php">Perfil</a>
    <a href="cambiar_password.php" class="active">Contraseña</a>
    <a href="logout.php" class="nav-logout">Cerrar sesión</a>
  </nav>

  <div class="user-badge">
    <div class="avatar"><?= htmlspecialchars($inicial) ?></div>
    <div class="user-badge-info">
      <div class="name"><?= htmlspecialchars($usuario['nombre']) ?></div>
      <div class="email"><?= htmlspecialchars($usuario['correo']) ?></div>
    </div>
  </div>

  <div class="card-header" style="text-align:left; margin-bottom:1.4rem;">
    <h1 style="font-size:1.35rem;">Cambiar contraseña</h1>
    <p>Verifica tu contraseña actual antes de establecer una nueva.</p>
  </div>

  <?php if ($errores): ?>
    <div class="alert alert-error">
      <?php foreach ($errores as $e): ?><div>• <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if ($exito): ?>
    <div class="alert alert-success"><?= htmlspecialchars($exito) ?></div>
  <?php endif; ?>

  <form method="POST" novalidate>
    <div class="form-group">
      <label for="password_actual">Contraseña actual</label>
      <input
        type="password" id="password_actual" name="password_actual"
        placeholder="Tu contraseña actual"
        pattern="[A-Za-z0-9]{8,10}"
        minlength="8" maxlength="10"
        required autofocus
      >
      <ul class="req-list">
        <li>Ingresa la contraseña que usas actualmente</li>
      </ul>
    </div>

    <div class="form-group">
      <label for="password_nueva">Nueva contraseña</label>
      <input
        type="password" id="password_nueva" name="password_nueva"
        placeholder="Entre 8 y 10 caracteres"
        pattern="[A-Za-z0-9]{8,10}"
        minlength="8" maxlength="10"
        required
      >
      <ul class="req-list">
        <li>Entre 8 y 10 caracteres</li>
        <li>Solo letras (a–z, A–Z) y números (0–9)</li>
        <li>No puede ser igual a la contraseña actual</li>
      </ul>
    </div>

    <div class="form-group">
      <label for="password_confirma">Confirmar nueva contraseña</label>
      <input
        type="password" id="password_confirma" name="password_confirma"
        placeholder="Repite la nueva contraseña"
        pattern="[A-Za-z0-9]{8,10}"
        minlength="8" maxlength="10"
        required
      >
      <ul class="req-list">
        <li>Debe coincidir con la nueva contraseña</li>
      </ul>
    </div>

    <button type="submit" class="btn btn-primary">Actualizar contraseña</button>
  </form>

  <div class="mt-2"></div>
  <a href="perfil.php" class="btn btn-secondary">← Volver al perfil</a>
</div>
</body>
</html>
