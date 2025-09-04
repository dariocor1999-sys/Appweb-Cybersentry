<?php
session_start();
require_once '../db/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    // Validaciones básicas
    if (empty($usuario) || empty($contrasena)) {
        die('Usuario y contraseña son obligatorios');
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($contrasena, $user['contrasena'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['usuario'];
            $_SESSION['logged_in'] = true;
            
            header('Location: ../backend/dashboard.php'); // Redirige al panel
            exit;
        } else {
            header('Location: ../frontend/login.html?error=credenciales');
            exit;
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>