<?php
// Conexión simple a base de datos (placeholder)
$host = 'localhost';
$db   = 'ai_studio';
$user = 'root';
$pass = '';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (Exception $e) {
    // En producción no mostrar detalles
    die('Error de conexión a la base de datos');
}
?>