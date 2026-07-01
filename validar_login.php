<?php
// validar_login.php
// Procesa el formulario de login.php: valida datos, verifica el hash
// de la contraseña y crea la sesión si todo es correcto.

session_start();
require_once __DIR__ . '/conexion.php';

// Solo aceptar peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$correo = trim($_POST['correo'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';

if ($correo === '' || $contrasena === '') {
    $_SESSION['error_login'] = 'Debes completar todos los campos.';
    header('Location: index.php');
    exit;
}

// Buscar el usuario por correo
$stmt = $pdo->prepare('SELECT id, nombre, correo, contrasena FROM usuarios WHERE correo = :correo LIMIT 1');
$stmt->execute(['correo' => $correo]);
$usuario = $stmt->fetch();

// password_verify compara la contraseña en texto plano contra el hash guardado
if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
    // Login correcto: regenerar el id de sesión por seguridad
    session_regenerate_id(true);

    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];
    $_SESSION['usuario_correo'] = $usuario['correo'];

    header('Location: dashboard.php');
    exit;
} else {
    $_SESSION['error_login'] = 'Correo o contraseña incorrectos.';
    header('Location: index.php');
    exit;
}