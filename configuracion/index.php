<?php
$pagina_actual = 'configuracion';
$path_prefix = '../';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - PreUniversitario</title>

    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="app-container">

        <?php
        include $path_prefix . 'includes/sidebar.php';
        ?>

        <main class="main-content">

            <h1>Configuración del Sistema</h1>
            <p class="subtitle">Administra los datos maestros del preuniversitario.</p>

            <div class="config-panel">

                <a href="gestionar_docentes.php" class="config-card">
                    <div class="card-icon icon-docente">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div class="card-info">
                        <strong>Gestionar Docentes</strong>
                        <span>Agregar, editar datos y disponibilidad</span>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </a>

                <a href="gestionar_cursos.php" class="config-card">
                    <div class="card-icon icon-curso">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <div class="card-info">
                        <strong>Gestionar Cursos</strong>
                        <span>Crear y editar cursos ofrecidos</span>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </a>

                <a href="gestionar_horarios.php" class="config-card">
                    <div class="card-icon icon-horario">
                        <i class="bi bi-table"></i>
                    </div>
                    <div class="card-info">
                        <strong>Gestionar Horarios</strong>
                        <span>Asignar docentes, cursos y salones</span>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </a>

                </div>

        </main>

    </div>

</body>
</html>