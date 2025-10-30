<?php
// includes/sidebar.php

// Ensure variables exist, default if not set by parent page
if (!isset($pagina_actual)) { $pagina_actual = ''; }
if (!isset($path_prefix)) { $path_prefix = ''; } // Default for root files
?>

<nav class="sidebar">
    <div class="sidebar-header">
        <span class="app-logo"><i class="bi bi-mortarboard-fill"></i> PreUniversitario</span>
        <span class="admin-panel">Panel Admin</span>
    </div>

    <ul class="nav-menu">
        <li class="nav-item">
            <a href="<?php echo $path_prefix; ?>dashboard.php" class="nav-link <?php if ($pagina_actual == 'dashboard') echo 'active'; ?>">
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $path_prefix; ?>matriculas/" class="nav-link <?php if ($pagina_actual == 'matriculas') echo 'active'; ?>">
                <i class="bi bi-card-checklist"></i>
                <span>Matricula</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $path_prefix; ?>asistencias/" class="nav-link <?php if ($pagina_actual == 'asistencias') echo 'active'; ?>">
                <i class="bi bi-calendar-check-fill"></i>
                <span>Asistencias</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $path_prefix; ?>pagos/" class="nav-link <?php if ($pagina_actual == 'pagos') echo 'active'; ?>">
                <i class="bi bi-currency-dollar"></i>
                <span>Pagos</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $path_prefix; ?>notas/" class="nav-link <?php if ($pagina_actual == 'notas') echo 'active'; ?>">
                <i class="bi bi-file-earmark-text-fill"></i>
                <span>Notas</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $path_prefix; ?>configuracion/" class="nav-link <?php if ($pagina_actual == 'configuracion') echo 'active'; ?>">
                <i class="bi bi-gear-fill"></i>
                <span>Configuración</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <div class="admin-info">
            <strong>Admin</strong>
            <span>admin@centropreu.edu</span>
        </div>
        <a href="<?php echo $path_prefix; ?>logout.php" class="logout-link">
            <i class="bi bi-box-arrow-left"></i>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</nav>