<?php
// configuracion/gestionar_docentes.php

$pagina_actual = 'configuracion';
$path_prefix = '../';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Docentes - Configuración</title>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="app-container">
        <?php include $path_prefix . 'includes/sidebar.php'; ?>
        <main class="main-content">
            <a href="index.php" class="btn-back"><i class="bi bi-arrow-left-circle-fill"></i> Volver a Configuración</a>
            <div class="header-matriculas">
                <h1>Gestión de Docentes</h1>
                <a href="nuevo_docente.php" class="btn-primary"><i class="bi bi-person-plus-fill"></i> Registrar Nuevo Docente</a>
            </div>
            <p class="subtitle">Lista de docentes registrados en el sistema.</p>
            <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th>DNI</th>
                            <th>Nombres y Apellidos</th>
                            <th>Especialidad</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>