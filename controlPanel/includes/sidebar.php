<?php
$seccionActual = $_GET['seccion'] ?? 'articulos';
$esAdmin = rolActual() === 1;

$opciones = [
    ['perfil', 'bi-person-circle', 'Mi perfil', true],
    ['articulos', 'bi-newspaper', 'Artículos', true],
    ['categorias', 'bi-boxes', 'Categorías', $esAdmin],
    ['archivos', 'bi-file-earmark-zip-fill', 'Archivos', true],
    ['usuarios', 'bi-people-fill', 'Usuarios', $esAdmin]
];
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="index.php" class="brand-link">
            <i class="bi bi-journal-richtext brand-image opacity-75 fs-4" aria-hidden="true"></i>
            <span class="brand-text fw-light">Panel de Control</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menú principal">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="menuIzquierdo">
                <?php foreach ($opciones as [$clave, $icono, $texto, $visible]): ?>
                    <?php if ($visible): ?>
                        <li class="nav-item">
                            <a href="index.php?seccion=<?= $clave ?>" class="nav-link<?= $seccionActual === $clave ? ' active' : '' ?>">
                                <i class="bi <?= $icono ?>"></i>
                                <p><?= $texto ?></p>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>

            <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
                <a href="../index.php" class="btn btn-sm btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-book" aria-hidden="true"></i>
                    Ir a Bitácora
                </a>
            </div>
        </nav>
    </div>
</aside>