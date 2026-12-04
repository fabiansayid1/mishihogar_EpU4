<nav class="navbar navbar-expand-lg navbar-dark bg-mishi shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold" href="index.php?route=home">
            <img src="resources/img/logo.svg" alt="Logo MishiHogar" width="34" height="34" class="me-2">
            MishiHogar
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?route=home">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?route=catalog">Catálogo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?route=about">Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?route=adopt_info">Cómo Adoptar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?route=donate_info">Donaciones</a>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold text-warning" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Panel Admin
                        </a>
                        <ul class="dropdown-menu shadow-sm">
                            <li><a class="dropdown-item" href="index.php?route=cats">Gatos</a></li>
                            <li><a class="dropdown-item" href="index.php?route=medical">Controles Médicos</a></li>
                            <li><a class="dropdown-item" href="index.php?route=adopters">Adoptantes</a></li>
                            <li><a class="dropdown-item" href="index.php?route=adoptions">Solicitudes de Adopción</a></li>
                            <li><a class="dropdown-item" href="index.php?route=donations">Donaciones y Suministros</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="index.php?route=users">Usuarios del Sistema</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-light small me-2">Hola, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></span>
                    <a href="index.php?route=logout" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="index.php?route=login" class="btn btn-warning btn-sm fw-semibold">Iniciar Sesión</a>
                    <a href="index.php?route=register" class="btn btn-outline-light btn-sm">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['flash_success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['flash_error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>
