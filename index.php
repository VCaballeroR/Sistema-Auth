<?php
// index.php  —  Punto de entrada: redirige según estado de sesión
session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: perfil.php');
} else {
    header('Location: login.php');
}
exit;
