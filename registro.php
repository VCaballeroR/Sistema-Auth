<?php
// ============================================================
// registro.php  —  Registro de usuarios
//
// VALIDACIÓN EN SERVIDOR (PHP):
//   • Cedula: exactamente 10 
//   • Correo: formato válido (filter_var)
//   • Contraseña: 8–10 chars, solo letras y números
//   • Nombre: no vacío, mínimo 3 chars
//
// SEGURIDAD:
//   • Consulta SELECT antes de INSERT para verificar cedula/correo únicos
//   • password_hash con PASSWORD_DEFAULT (bcrypt)
//   • PDO Prepared Statements en todas las consultas
//   • htmlspecialchars en todo output (previene XSS)
// ============================================================

session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: perfil.php');
    exit;
}

// ── Conexión PDO ─────────────────────────────────────────────
require_once 'config/db.php';

$errores = [];
$exito   = '';
$old     = ['cedula' => '', 'nombre' => '', 'correo' => ''];

// ── Procesar formulario ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Recoger y limpiar entradas
    $cedula = trim($_POST['cedula']               ?? '');       
    $nombre = trim($_POST['nombre']               ?? '');
    $correo = trim($_POST['correo']               ?? '');
    $pass   = $_POST['password']                  ?? '';
    $pass2  = $_POST['password2']                 ?? '';

    $old = compact('cedula', 'nombre', 'correo');

    // 2. Validaciones con expresiones regulares en PHP
    //    (independientes de la validación HTML5 del lado cliente)

    // Cédula: 10 caracteres, solo dígitos (0-9)
   if ($cedula === '') {

    $errores[] = 'La cédula es obligatoria.';

  } elseif (!preg_match('/^[0-9]{10}$/', $cedula)) {

    $errores[] = 'La cédula debe tener exactamente 10 números.';
  }

    // Nombre: no vacío, mínimo 3 chars
    if ($nombre === '') {
        $errores[] = 'El nombre es obligatorio.';
    } elseif (strlen($nombre) < 3) {
        $errores[] = 'El nombre debe tener al menos 3 caracteres.';
    }

    // Correo: formato válido
    if ($correo === '') {
        $errores[] = 'El correo es obligatorio.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El formato del correo no es válido (usuario@dominio.com).';
    }

    // Contraseña: 8–10 chars, solo letras y números
    if ($pass === '') {
        $errores[] = 'La contraseña es obligatoria.';
    } elseif (!preg_match('/^[A-Za-z0-9]{8,10}$/', $pass)) {
        $errores[] = 'La contraseña debe tener entre 8 y 10 caracteres, solo letras y números.';
    }

    if ($pass !== $pass2) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    // 3. Verificar que la cédula y correo no estén ya registrados (SELECT)
    if (empty($errores)) {
        $pdo  = getDB();

        // Consulta preparada: busca coincidencia de Cédula o correo
        $stmt = $pdo->prepare(
            'SELECT id, cedula, correo FROM usuarios WHERE cedula = ? OR correo = ? LIMIT 1'
        );
        $stmt->execute([$cedula, $correo]);
        $existente = $stmt->fetch();

        if ($existente) {
            if ($existente['cedula'] === $cedula) {
                $errores[] = 'Esa cédula ya está registrada en el sistema.';
            }
            if (strtolower($existente['correo']) === strtolower($correo)) {
                $errores[] = 'Ese correo ya está asociado a otra cuenta.';
            }
        }
    }

    // 4. Insertar nuevo usuario con contraseña encriptada
    if (empty($errores)) {
        // password_hash genera hash bcrypt con salt aleatorio automático
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        $insert = $pdo->prepare(
            'INSERT INTO usuarios (cedula, nombre, correo, password) VALUES (?, ?, ?, ?)'
        );
        $insert->execute([$cedula, $nombre, $correo, $hash]);

        $exito = '¡Cuenta creada exitosamente! Ya puedes iniciar sesión.';
        $old   = ['cedula' => '', 'nombre' => '', 'correo' => ''];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro — SistemaAuth</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="card">
  <div class="card-header">
    <div class="logo">SistemaAuth</div>
    <h1>Crear cuenta</h1>
    <p>Completa todos los campos para registrarte</p>
  </div>

  <!-- Alertas del servidor -->
  <?php if ($errores): ?>
    <div class="alert alert-error">
      <?php foreach ($errores as $e): ?>
        <div>• <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($exito): ?>
    <div class="alert alert-success"><?= htmlspecialchars($exito) ?></div>
  <?php endif; ?>

  <!--
    ══════════════════════════════════════════════
    VALIDACIÓN VISUAL — SOLO CSS + HTML5
    ══════════════════════════════════════════════
    • Atributos HTML5: pattern, minlength, maxlength, required, type
    • CSS: :not(:placeholder-shown):valid  → requisitos verdes
           :not(:placeholder-shown):invalid → requisitos rojos
           :placeholder-shown               → requisitos grises (estado inicial)
    • CERO JavaScript
    ══════════════════════════════════════════════
  -->
  <form method="POST" novalidate>

    <!-- ── Cédula ───────────────────────────────── -->
    <div class="form-group">
      <label for="cedula">Cedula</label>
      <!--
        pattern="[A-Z0-9]{13}" : exactamente 13 chars, mayúsculas y dígitos
        minlength/maxlength=13 : refuerza longitud
        El placeholder activa :placeholder-shown cuando está vacío
      -->
      <input
        type="text"
        id="cedula"
        name="cedula"
        placeholder="1234567890"
        value="<?= htmlspecialchars($old['cedula']) ?>"
        pattern="[0-9]{10}"
        minlength="10"
        maxlength="10"
        autocomplete="off"
        required
      >
      <ul class="req-list">
         <li>Exactamente 10 números</li>
         <li>Solo dígitos del 0 al 9</li>
      </ul>
    </div>

    <!-- ── Nombre ─────────────────────────────── -->
    <div class="form-group">
      <label for="nombre">Nombre completo</label>
      <input
        type="text"
        id="nombre"
        name="nombre"
        placeholder="Ej: Ana García López"
        value="<?= htmlspecialchars($old['nombre']) ?>"
        minlength="3"
        maxlength="100"
        required
      >
      <ul class="req-list">
        <li>Mínimo 3 caracteres</li>
      </ul>
    </div>

    <!-- ── Correo ─────────────────────────────── -->
    <div class="form-group">
      <label for="correo">Correo electrónico</label>
      <!--
        type="email" valida formato usuario@dominio.com nativo en HTML5
      -->
      <input
        type="email"
        id="correo"
        name="correo"
        placeholder="usuario@dominio.com"
        value="<?= htmlspecialchars($old['correo']) ?>"
        maxlength="150"
        required
      >
      <ul class="req-list">
        <li>Formato: usuario@dominio.com</li>
        <li>No debe estar ya registrado</li>
      </ul>
    </div>

    <!-- ── Contraseña ─────────────────────────── -->
    <div class="form-group">
      <label for="password">Contraseña</label>
      <!--
        pattern="[A-Za-z0-9]{8,10}" : solo letras y números, 8–10 chars
        minlength/maxlength refuerzan longitud
      -->
      <input
        type="password"
        id="password"
        name="password"
        placeholder="Entre 8 y 10 caracteres"
        pattern="[A-Za-z0-9]{8,10}"
        minlength="8"
        maxlength="10"
        required
      >
      <ul class="req-list">
        <li>Entre 8 y 10 caracteres</li>
        <li>Solo letras (a–z, A–Z) y números (0–9)</li>
        <li>Sin espacios ni símbolos especiales</li>
      </ul>
    </div>

    <!-- ── Confirmar contraseña ───────────────── -->
    <div class="form-group">
      <label for="password2">Confirmar contraseña</label>
      <input
        type="password"
        id="password2"
        name="password2"
        placeholder="Repite tu contraseña"
        pattern="[A-Za-z0-9]{8,10}"
        minlength="8"
        maxlength="10"
        required
      >
      <ul class="req-list">
        <li>Debe coincidir con la contraseña anterior</li>
        <li>Entre 8 y 10 caracteres, solo letras y números</li>
      </ul>
    </div>

    <button type="submit" class="btn btn-primary">Crear mi cuenta</button>
  </form>

  <div class="divider">¿ya tienes cuenta?</div>
  <a href="login.php" class="btn btn-secondary">Iniciar sesión</a>
</div>
</body>
</html>

<?php
/*
 * ════════════════════════════════════════════════════════════
 *  SQL — CREATE TABLE necesario para este sistema
 *  Ejecutar en phpMyAdmin antes de usar la aplicación
 * ════════════════════════════════════════════════════════════
 *
 * CREATE DATABASE IF NOT EXISTS sistema_auth
 *     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
 *
 * USE sistema_auth;
 *
 * CREATE TABLE IF NOT EXISTS usuarios (
 *     id             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
 *     cedula           CHAR(13)      NOT NULL,   -- exactamente 13 chars
 *     nombre         VARCHAR(100)  NOT NULL,
 *     correo         VARCHAR(150)  NOT NULL,
 *     password       VARCHAR(255)  NOT NULL,   -- hash bcrypt (password_hash)
 *     fecha_registro DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
 *     PRIMARY KEY (id),
 *     UNIQUE KEY uq_cedula    (cedula),
 *     UNIQUE KEY uq_correo (correo)
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
 *
 * Tipos de datos justificados:
 *   cedula    → CHAR(13)     : longitud FIJA siempre (13 chars), sin variabilidad
 *   nombre → VARCHAR(100) : longitud VARIABLE, máximo 100 chars
 *   correo → VARCHAR(150) : longitud VARIABLE, máximo 150 chars
 *   password → VARCHAR(255): bcrypt genera hashes de ~60 chars; 255 deja margen
 * ════════════════════════════════════════════════════════════
 */
?>
