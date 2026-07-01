<?php
// register.php
session_start();

// Evita que el navegador guarde en caché esta página (por ejemplo al usar "atrás")
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errores = $_SESSION['errores_registro'] ?? [];
$datos_previos = $_SESSION['datos_registro'] ?? [];
unset($_SESSION['errores_registro'], $_SESSION['datos_registro']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear cuenta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="caja">
        <h2>Crear cuenta</h2>

        <?php if (!empty($errores)): ?>
            <div class="errores">
                <ul>
                    <?php foreach ($errores as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="validar_register.php" method="POST" autocomplete="off">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($datos_previos['nombre'] ?? '') ?>" required>

            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" value="<?= htmlspecialchars($datos_previos['apellido'] ?? '') ?>" required>

            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($datos_previos['correo'] ?? '') ?>" required>

            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono" value="<?= htmlspecialchars($datos_previos['telefono'] ?? '') ?>" required>

            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?= htmlspecialchars($datos_previos['fecha_nacimiento'] ?? '') ?>" required>

            <label for="contrasena">Contraseña</label>
            <div class="campo-contrasena">
                <input type="password" id="contrasena" name="contrasena" required>
                <button type="button" class="btn-ver-contrasena" data-target="contrasena">👁</button>
            </div>

            <small>
                La contraseña debe tener mínimo 8 caracteres, una letra mayúscula, una letra minúscula, un número y un carácter especial.
            </small>

            <label for="confirmar_contrasena">Confirmar contraseña</label>
            <div class="campo-contrasena">
                <input type="password" id="confirmar_contrasena" name="confirmar_contrasena" required>
                <button type="button" class="btn-ver-contrasena" data-target="confirmar_contrasena">👁</button>
            </div>

            <label class="checkbox">
                <input type="checkbox" id="acepto_terminos" name="acepto_terminos" value="1"
                    <?= !empty($datos_previos['acepto_terminos']) ? 'checked' : '' ?>>
                Acepto los términos y condiciones
            </label>

            <button type="submit" class="btn-register">Registrarme</button>
        </form>

        <p class="enlace">¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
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