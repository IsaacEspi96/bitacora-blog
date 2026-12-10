<?php
require_once __DIR__ . '/../../clases/usuario.php';
require_once __DIR__ . '/../../includes/avatar.php';

$nombreCabecera = htmlspecialchars($_SESSION['nombreUsuario'] ?? '', ENT_QUOTES, 'UTF-8');
$rolCabecera = htmlspecialchars(nombreRol(rolActual()), ENT_QUOTES, 'UTF-8');
$filaCabecera = (new Usuario(idUsuarioActual()))->buscar();
$avatarCabecera = htmlspecialchars(urlAvatar($filaCabecera['avatar'] ?? null), ENT_QUOTES, 'UTF-8');
?>

<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Mostrar u ocultar el menú">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Pantalla completa">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link" href="#" id="bd-theme" aria-label="Cambiar el tema de color" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                    <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                    <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme" style="--bs-dropdown-min-width: 8rem">
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
                            <i class="bi bi-sun-fill me-2"></i>
                            Claro
                            <i class="bi bi-check-lg ms-auto d-none"></i>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
                            <i class="bi bi-moon-fill me-2"></i>
                            Oscuro
                            <i class="bi bi-check-lg ms-auto d-none"></i>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
                            <i class="bi bi-circle-half me-2"></i>
                            Automático
                            <i class="bi bi-check-lg ms-auto d-none"></i>
                        </button>
                    </li>
                </ul>
            </li>

            <li class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="<?= $avatarCabecera ?>" alt="" width="28" height="28" class="avatar-cabecera rounded-circle me-2" style="object-fit: cover;">
                    <span class="d-none d-md-inline"><?= $nombreCabecera ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <span class="dropdown-item-text">
                            <strong><?= $nombreCabecera ?></strong><br>
                            <small class="text-secondary"><?= $rolCabecera ?></small>
                        </span>
                    </li>
                    <li>
                        <a class="dropdown-item" href="index.php?seccion=perfil">
                            <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                            Mi perfil
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <button type="button" id="botDesconectar" class="dropdown-item">
                            <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>
                            Cerrar sesión
                        </button>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>