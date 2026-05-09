<?php 
$lang = $GLOBALS['lang'] ?? []; 
$idiomaActual = $_SESSION['lang'] ?? 'es';

// Función para mantener la página actual al cambiar de idioma
function urlIdioma($codigoIdioma) {
    $parametros = $_GET; 
    $parametros['lang'] = $codigoIdioma; 
    return 'index.php?' . http_build_query($parametros);
}
?>
<!DOCTYPE html>
<html lang="<?php echo $idiomaActual; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomeFinder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="index.php">
            HOME<span class="text-primary">FINDER</span>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link px-3 text-white-50" href="index.php?action=index">
                        <?php echo $lang['catalogo'] ?? 'Propiedades'; ?>
                    </a>
                </li>

                <li class="nav-item dropdown px-2">
                    <a class="nav-link dropdown-toggle btn btn-outline-secondary btn-sm text-white border-0" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-globe me-2"></i> <?php echo strtoupper($idiomaActual); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('es'); ?>">Español</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('en'); ?>">English</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('de'); ?>">Deutsch</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('pt'); ?>">Português</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('fr'); ?>">Français</a></li>
                        <li><a class="dropdown-item" href="<?php echo urlIdioma('it'); ?>">Italiano</a></li>
                    </ul>
                </li>

                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li class="nav-item ms-lg-3">
                        <div class="d-flex align-items-center bg-secondary bg-opacity-25 rounded-pill p-1 ps-3">
                            <span class="text-white small me-3"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
                            <a href="index.php?action=logout" class="btn btn-danger btn-sm rounded-pill px-3">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3 d-flex gap-2">
                        <a href="index.php?action=login" class="btn btn-outline-light btn-sm px-4 rounded-pill">
                            <?php echo $lang['entrar'] ?? 'Entrar'; ?>
                        </a>
                        <a href="index.php?action=registrar" class="btn btn-primary btn-sm px-4 rounded-pill fw-bold">
                            <?php echo $lang['registro'] ?? 'Registro'; ?>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">