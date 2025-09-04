<?php
require_once '../db/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    // Validaciones adicionales en backend
    if (empty($nombre) || empty($email) || empty($usuario) || empty($contrasena)) {
        die('Todos los campos son obligatorios');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Email no válido');
    }

    // Hash de contraseña
    $contrasena_hash = password_hash($contrasena, PASSWORD_BCRYPT, ['cost' => 12]);

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, usuario, contrasena) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $usuario, $contrasena_hash]);

        header('Location: ../frontend/login.html?registro=exitoso');

    } catch (PDOException $e) {
        if ($e->errorInfo[1] === 1062) {
            die('El email o usuario ya está registrado');
        }
        die('Error al registrar: ' . $e->getMessage());
    }
}
?>