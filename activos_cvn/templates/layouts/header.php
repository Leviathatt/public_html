<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activos CVN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="manifest" href="manifest.json">
    <style>:root { --primary-color: #0056b3; }</style>
    <meta name="theme-color" content="#0056b3">
</head>
<body class="dashboard-body">
<div class="dashboard-container">
    <aside class="desktop-sidebar" style="background-color: #1a253c;">
        <header class="sidebar-header">
            <a href="index.php?page=dashboard">
                <img src="img/logo-cvn.png" alt="Logo CVN" class="sidebar-logo">
            </a>
        </header>
        <nav class="sidebar-nav">
            <a href="index.php?page=dashboard" class="<?php echo ($_GET['page'] ?? 'dashboard') == 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt fa-fw"></i><span>Dashboard</span>
            </a>
            <a href="index.php?page=activos" class="<?php echo ($_GET['page'] ?? '') == 'activos' ? 'active' : ''; ?>">
                <i class="fas fa-box fa-fw"></i><span>Activos</span>
            </a>
            <a href="index.php?page=logout" style="margin-top: auto;">
                <i class="fas fa-sign-out-alt fa-fw"></i><span>Cerrar Sesión</span>
            </a>
        </nav>
    </aside>
    <main class="main-content">