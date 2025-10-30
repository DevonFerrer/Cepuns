<?php


$pagina_actual = 'configuracion';
$path_prefix = '../';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Cursos - Configuración</title>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="app-container">
        <?php include $path_prefix . 'includes/sidebar.php'; ?>
        <main class="main-content">
            <a href="index.php" class="btn-back"><i class="bi bi-arrow-left-circle-fill"></i> Volver a Configuración</a>
            <div class="header-matriculas">
                <h1>Gestión de Cursos</h1>
                <a href="nuevo_curso.php" class="btn-primary"><i class="bi bi-plus-circle-fill"></i> Agregar Nuevo Curso</a>
            </div>
            <p class="subtitle">Lista de cursos ofrecidos por el preuniversitario.</p>
            <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre del Curso</th>
                            <th>Área</th>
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