<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$usuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard del Usuario</title>

    <!-- Frameworks y Librerías -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .dashboard-page {
            background-color: #1f2937; 
        }
        .dashboard-card {
            background-color: #374151; 
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body class="text-white dashboard-page">

    <!-- BARRA DE NAVEGACIÓN -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #2c3e50;">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-user-shield"></i>
                Mi Dashboard
            </a>
            <div class="ms-auto">
                <span class="navbar-text me-3">
                    Hola, <?= htmlspecialchars($usuario) ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">

            <!-- Tarjeta de Estadísticas -->
            <div class="col-md-4 mb-4">
                <div class="card text-white dashboard-card">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title">Estadísticas</h5>
                        <p class="card-text">Visualiza tus estadísticas del día.</p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Tareas -->
            <div class="col-md-4 mb-4">
                <div class="card text-white dashboard-card">
                    <div class="card-body text-center">
                        <i class="fas fa-tasks fa-3x mb-3 text-warning"></i>
                        <h5 class="card-title">Tareas</h5>
                        <p class="card-text">Revisa tus tareas pendientes.</p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de Mensajes -->
            <div class="col-md-4 mb-4">
                <div class="card text-white dashboard-card">
                    <div class="card-body text-center">
                        <i class="fas fa-envelope fa-3x mb-3 text-info"></i>
                        <h5 class="card-title">Mensajes</h5>
                        <p class="card-text">Tienes 5 mensajes nuevos.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>