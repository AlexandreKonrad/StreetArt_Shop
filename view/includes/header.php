<?php
$pageTitle       = $pageTitle       ?? 'StreetArt Shop | Arte Urbana, Sprays & Gravuras';
$pageDescription = $pageDescription ?? 'E-commerce especializado em materiais de graffiti, sprays de baixa pressão, marcadores e prints exclusivos de artistas urbanos.';
$pageImage       = $pageImage       ?? BASE_URL . '/uploads/products/default.png';
$currentUrl      = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">

    <meta name="author" content="StreetArt Shop - Projeto Acadêmico Web II">
    <meta name="copyright" content="© 2026 StreetArt Shop. Todos os direitos reservados.">
    <meta name="robots" content="index, follow, noarchive">
    <meta name="plagiarism-policy" content="<?= BASE_URL ?>/index.php?module=domain&action=terms">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="StreetArt Shop">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($currentUrl) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($pageImage) ?>">
    <meta property="og:locale" content="pt_BR">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="<?= BASE_URL ?>/index.php?module=product&action=list">
            🎨 STREET<span class="text-white">ART</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/index.php?module=product&action=list">Catálogo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/index.php?module=brand&action=list">Artistas & Marcas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/index.php?module=domain&action=contact">Fale Conosco</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/index.php?module=domain&action=terms">Termos & LGPD</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-center">
                <?php if (isset($_SESSION['userId'])): ?>
                    <?php if (UserRole::fromString($_SESSION['userRole'] ?? null) === UserRole::ADMIN): ?>
                        <li class="nav-item dropdown me-2">
                            <a class="nav-link dropdown-toggle text-info" href="#" data-bs-toggle="dropdown">Gestão</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/index.php?module=category&action=manage">Categorias</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/index.php?module=brand&action=manage">Artistas / Marcas</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/index.php?module=product&action=manage">Produtos</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/index.php?module=tag&action=manage">Tags</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item me-3">
                        <a class="btn btn-outline-warning btn-sm" href="<?= BASE_URL ?>/index.php?module=app&action=workspace">
                            🛒 Carrinho & Consultor IA
                        </a>
                    </li>
                    <li class="nav-item d-flex align-items-center me-3">
                        <img src="<?= BASE_URL . '/' . htmlspecialchars($_SESSION['userAvatar'] ?? 'uploads/avatars/default.png') ?>" 
                             alt="Avatar" class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                        <span class="text-white small"><?= htmlspecialchars($_SESSION['userName']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-danger" href="<?= BASE_URL ?>/index.php?module=user&action=logout">Sair</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item me-2">
                        <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/index.php?module=user&action=loginForm">Entrar</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm fw-bold" href="<?= BASE_URL ?>/index.php?module=user&action=registerForm">Criar Conta</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['flash_success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['flash_error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>