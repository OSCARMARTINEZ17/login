<?php
// validar_register.php
// Procesa el formulario de register.php: valida datos, revisa que el
// correo no exista, genera el hash de la contraseña y guarda el usuario.

session_start();
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';
$confirmar = $_POST['confirmar_contrasena'] ?? '';
$acepto_terminos = isset($_POST['acepto_terminos']) ? 1 : 0;

$errores = [];

if ($nombre === '') {
    $errores[] = 'El nombre es obligatorio.';
}

if ($apellido === '') {
    $errores[] = 'El apellido es obligatorio.';
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El correo electrónico no es válido.';
}

if ($telefono === '' || !preg_match('/^[0-9+\s()-]{7,20}$/', $telefono)) {
    $errores[] = 'El teléfono no es válido.';
}

if ($fecha_nacimiento === '') {
    $errores[] = 'La fecha de nacimiento es obligatoria.';
} else {
    // Validar que sea una fecha real y que el usuario tenga al menos 18 años
    $fecha = DateTime::createFromFormat('Y-m-d', $fecha_nacimiento);
    if (!$fecha) {
        $errores[] = 'La fecha de nacimiento no es válida.';
    } else {
        $edad = $fecha->diff(new DateTime())->y;
        if ($edad < 18) {
            $errores[] = 'Debes tener al menos 18 años para registrarte.';
        }
    }
}

// Validación de la contraseña
if (strlen($contrasena) < 8) {
    $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
}

if (!preg_match('/[A-Z]/', $contrasena)) {
    $errores[] = 'La contraseña debe contener al menos una letra mayúscula.';
}

if (!preg_match('/[a-z]/', $contrasena)) {
    $errores[] = 'La contraseña debe contener al menos una letra minúscula.';
}

if (!preg_match('/[0-9]/', $contrasena)) {
    $errores[] = 'La contraseña debe contener al menos un número.';
}

if (!preg_match('/[\W_]/', $contrasena)) {
    $errores[] = 'La contraseña debe contener al menos un carácter especial.';
}

if ($contrasena !== $confirmar) {
    $errores[] = 'Las contraseñas no coinciden.';
}

if (!$acepto_terminos) {
    $errores[] = 'Debes aceptar los términos y condiciones.';
}

// Si pasó las validaciones básicas, revisamos que el correo no esté registrado
if (empty($errores)) {
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE correo = :correo LIMIT 1');
    $stmt->execute(['correo' => $correo]);
    if ($stmt->fetch()) {
        $errores[] = 'Ese correo ya está registrado.';
    }
}

if (!empty($errores)) {
    $_SESSION['errores_registro'] = $errores;
    $_SESSION['datos_registro'] = [
        'nombre' => $nombre,
        'apellido' => $apellido,
        'correo' => $correo,
        'telefono' => $telefono,
        'fecha_nacimiento' => $fecha_nacimiento,
        'acepto_terminos' => $acepto_terminos,
    ];
    header('Location: register.php');
    exit;
}

// password_hash genera un hash seguro (bcrypt por defecto), nunca se guarda texto plano
$hash = password_hash($contrasena, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO usuarios (nombre, apellido, correo, contrasena, telefono, fecha_nacimiento, acepto_terminos)
    VALUES (:nombre, :apellido, :correo, :contrasena, :telefono, :fecha_nacimiento, :acepto_terminos)');
$stmt->execute([
    'nombre' => $nombre,
    'apellido' => $apellido,
    'correo' => $correo,
    'contrasena' => $hash,
    'telefono' => $telefono,
    'fecha_nacimiento' => $fecha_nacimiento,
    'acepto_terminos' => $acepto_terminos,
]);

$_SESSION['exito_registro'] = 'Cuenta creada correctamente. Ya puedes iniciar sesión.';
header('Location: index.php');
exit;