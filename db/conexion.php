<?php
$host = 'localhost';
$dbname = 'empleados';
$username = 'root';  // Cambiar en producción
$password = '';      // Cambiar en producción

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

?>