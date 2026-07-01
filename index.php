<?php
// index.php (antes login.php)
session_start();

// Evita que el navegador guarde en caché esta página (por ejemplo al usar "atrás")
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

// Si ya hay una sesión activa, redirige directo al dashboard
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Si validar_login.php guardó un mensaje de error, lo mostramos y lo borramos
$error = $_SESSION['error_login'] ?? '';
$exito = $_SESSION['exito_registro'] ?? '';
unset($_SESSION['error_login'], $_SESSION['exito_registro']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="caja">
        <h2>Iniciar sesión</h2>

        <?php if ($exito): ?>
            <p class="exito"><?= htmlspecialchars($exito) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form action="validar_login.php" method="POST" autocomplete="off">
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" required>

            <label for="contrasena">Contraseña</label>
            <div class="campo-contrasena">
                <input type="password" id="contrasena" name="contrasena" required>
                <button type="button" class="btn-ver-contrasena" data-target="contrasena">👁</button>
            </div>

            <button type="submit" class="btn-login">Entrar</button>
        </form>

        <p class="enlace">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
    </div>

    <script>
        // Alterna entre mostrar y ocultar la contraseña al hacer click en el botón
        document.querySelectorAll('.btn-ver-contrasena').forEach(function (boton) {
            boton.addEventListener('click', function () {
                const input = document.getElementById(boton.dataset.target);
                const esPassword = input.type === 'password';
                input.type = esPassword ? 'text' : 'password';
                boton.textContent = esPassword ? '🙈' : '👁';
            });
        });
    </script>
</body>
</html>