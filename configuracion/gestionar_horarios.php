<?php

$pagina_actual = 'configuracion';
$path_prefix = '../';
$ciclo_seleccionado = $_GET['ciclo_id'] ?? '2025-II'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Horarios - Configuración</title>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="app-container">
        <?php include $path_prefix . 'includes/sidebar.php'; ?>
        <main class="main-content">
            <a href="index.php" class="btn-back"><i class="bi bi-arrow-left-circle-fill"></i> Volver a Configuración</a>
            <div class="header-matriculas">
                <h1>Gestión de Horarios</h1>
                <a href="nuevo_horario.php" class="btn-primary"><i class="bi bi-calendar-plus-fill"></i> Agregar Horario</a>
            </div>
             <div class="filtro-bar">
                <form action="gestionar_horarios.php" method="GET" class="filtro-form">
                    <div class="filtro-item">
                        <label for="ciclo">Seleccionar Ciclo:</label>
                        <select id="ciclo" name="ciclo_id" onchange="this.form.submit()">
                            <option value="2025-II" <?php if ($ciclo_seleccionado == '2025-II') echo 'selected'; ?>>Ciclo 2025-II (Actual)</option>
                            <option value="2025-I" <?php if ($ciclo_seleccionado == '2025-I') echo 'selected'; ?>>Ciclo 2025-I</option>
                        </select>
                    </div>
                </form>
            </div>
            <p class="subtitle">Horarios asignados para el ciclo: <?php echo htmlspecialchars($ciclo_seleccionado); ?></p>
            <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th>Curso</th>
                            <th>Docente</th>
                            <th>Día</th>
                            <th>Hora Inicio</th>
                            <th>Hora Fin</th>
                            <th>Salón</th>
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