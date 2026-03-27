<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['title'] ?? 'TIENDA CRUZ') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .navbar-brand { font-weight: bold; }
        .card { transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/home">
            <i class="fas fa-store"></i> TIENDA CRUZ
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/home"><i class="fas fa-home"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/producto/index"><i class="fas fa-box"></i> Productos</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/categoria/index"><i class="fas fa-tags"></i> Categorías</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/venta/create"><i class="fas fa-cash-register"></i> Nueva Venta</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/venta/index"><i class="fas fa-chart-line"></i> Ventas</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/profile"><i class="fas fa-user"></i> Mi Perfil</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="<?= BASE_URL ?>/logout"><i class="fas fa-sign-out-alt"></i> Salir</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">