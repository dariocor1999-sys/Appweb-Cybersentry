<?php
session_start();

// Verifica si el usuario está logueado
if (!isset($_SESSION['logged_in'])){
    header('Location: ../frontend/login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel - CyberSentry HR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">CyberSentry HR</a>
            <div class="ms-auto">
                <span class="text-white me-3">Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php" class="btn btn-outline-light">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Panel de Control</h1>
        <div class="alert alert-success">
            Has iniciado sesión correctamente.
        </div>
    </div>
</body>
</html>