<?php
// ============================================
// perfil.php  —  Zona privada del perfil
// ============================================
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/db.php';
$pdo = getDB();

$stmt = $pdo->prepare(
    'SELECT id, cedula, nombre, correo, fecha_registro FROM usuarios WHERE id = ? LIMIT 1'
);
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

if (!$usuario) { session_destroy(); header('Location: login.php'); exit; }

$errores = [];
$exito   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $cedula = trim($_POST['cedula'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');

    if ($nombre === '' || strlen($nombre) < 3) {
        $errores[] = 'El nombre debe tener al menos 3 caracteres.';
    }
    if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El formato del correo no es válido.';
    }

    if (empty($errores) && $correo !== $usuario['correo']) {
        $chk = $pdo->prepare('SELECT id FROM usuarios WHERE correo = ? AND id != ? LIMIT 1');
        $chk->execute([$correo, $usuario['id']]);
        if ($chk->fetch()) $errores[] = 'Ese correo ya está en uso por otra cuenta.';
    }

    if (empty($errores)) {
        $upd = $pdo->prepare('UPDATE usuarios SET cedula = ?,nombre = ?, correo = ? WHERE id = ?');
        $upd->execute([$cedula, $nombre, $correo, $usuario['id']]);
        $usuario['cedula'] = $cedula;
        $_SESSION['usuario_nombre'] = $nombre;
        $_SESSION['usuario_correo'] = $correo;
        $usuario['nombre'] = $nombre;
        $usuario['correo'] = $correo;
        $exito = 'Perfil actualizado correctamente.';
    }
}

$inicial = strtoupper(mb_substr($usuario['nombre'], 0, 1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi perfil — SistemaAuth</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="card card-wide">
  <nav class="profile-nav">
    <a href="perfil.php" class="active">Perfil</a>
    <a href="cambiar_password.php">Contraseña</a>
    <a href="logout.php" class="nav-logout">Cerrar sesión</a>
  </nav>

  <div class="user-badge">
    <div class="avatar"><?= htmlspecialchars($inicial) ?></div>
    <div class="user-badge-info">
      <div class="name"><?= htmlspecialchars($usuario['nombre']) ?></div>
      <div class="email"><?= htmlspecialchars($usuario['correo']) ?></div>
    </div>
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
    <div class="grid-2">





     <div class="form-group">
  <label for="cedula">Cédula</label>

  <input
    type="text"
    id="cedula"
    name="cedula"
    value="<?= htmlspecialchars($usuario['cedula']) ?>"
    pattern="[0-9]{10}"
    minlength="10"
    maxlength="10"
    required
  >
</div>





      <div class="form-group">
        <label>Miembro desde</label>
        <input type="text" value="<?= date('d/m/Y', strtotime($usuario['fecha_registro'])) ?>" disabled>
      </div>
    </div>

    <div class="form-group">
      <label for="nombre">Nombre completo</label>
      <input
        type="text" id="nombre" name="nombre"
        value="<?= htmlspecialchars($usuario['nombre']) ?>"
        minlength="3" maxlength="100" required
      >
      <ul class="req-list"><li>Mínimo 3 caracteres</li></ul>
    </div>

    <div class="form-group">
      <label for="correo">Correo electrónico</label>
      <input
        type="email" id="correo" name="correo"
        value="<?= htmlspecialchars($usuario['correo']) ?>"
        maxlength="150" required
      >
      <ul class="req-list"><li>Formato: usuario@dominio.com</li></ul>
    </div>

    <button type="submit" class="btn btn-primary">Guardar cambios</button>
  </form>

  <div class="divider">seguridad</div>
  <a href="cambiar_password.php" class="btn btn-secondary">Cambiar contraseña</a>
</div>
</body>
</html>
