<?php
$pagina_actual = 'matriculas'; 
$path_prefix = '../'; 


$ciclo_seleccionado = $_GET['ciclo_id'] ?? '2025-II'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matrículas - PreUniversitario</title>
    
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="app-container">
        
        <?php 
        include $path_prefix . 'includes/sidebar.php'; 
        ?>

        <main class="main-content">
            
            <div class="header-matriculas">
                <h1>Gestión de Matrículas</h1>
                <a href="nueva_matricula.php" class="btn-primary">
                    <i class="bi bi-plus-circle-fill"></i>
                    Registrar Nueva Matrícula
                </a>
            </div>

            <div class="filtro-bar">
                <form action="index.php" method="GET" class="filtro-form">
                    <div class="filtro-item">
                        <label for="ciclo">Seleccionar Ciclo:</label>
                        <select id="ciclo" name="ciclo_id">
                            <option value="2025-II" <?php if ($ciclo_seleccionado == '2025-II') echo 'selected'; ?>>
                                Ciclo 2025-II (Actual)
                            </option>
                            <option value="2025-I" <?php if ($ciclo_seleccionado == '2025-I') echo 'selected'; ?>>
                                Ciclo 2025-I
                            </option>
                            <option value="2024-II" <?php if ($ciclo_seleccionado == '2024-II') echo 'selected'; ?>>
                                Ciclo 2024-II
                            </option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary btn-filtro">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                </form>
            </div>
            <hr>

            <h2>Listado de Matrículas (Ciclo: <?php echo $ciclo_seleccionado; ?>)</h2>

            <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Matrícula</th>
                            <th>Estudiante</th>
                            <th>DNI</th>
                            <th>Ciclo</th>
                            <th>Fecha</th>
                            <th>Estado Pago</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        </tbody>
                </table>
            </div>
            
        </main>

    </div>

</body>
</html>