<?php
// dashboard.php
// Página protegida: solo accesible si hay una sesión activa.

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="caja caja-dashboard">
        <h2>¡Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>!</h2>
        <p>Has iniciado sesión con el correo: <?= htmlspecialchars($_SESSION['usuario_correo']) ?></p>
        <a class="salir" href="logout.php">Cerrar sesión</a>
    </div>
</body>
</html>