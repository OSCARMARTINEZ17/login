<?php
// logout.php
// Destruye la sesión activa y redirige al login.

session_start();
$_SESSION = [];
session_destroy();

header('Location: index.php');
exit;