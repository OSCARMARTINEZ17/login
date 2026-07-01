<?php
// conexion.php
// Archivo central de conexión a la base de datos.
// Todos los demás archivos lo incluyen usando __DIR__ para que la ruta
// funcione sin importar desde qué carpeta se llame el archivo.

$host = 'localhost';
$dbname = 'proyecto_login';
$usuario_db = 'root';   // usuario por defecto de XAMPP
$password_db = '';      // contraseña por defecto de XAMPP (vacía)

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $usuario_db,
        $password_db,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}