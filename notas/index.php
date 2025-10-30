<?php

$pagina_actual = 'notas'; 
$path_prefix = '../'; 


$ciclo_seleccionado = $_GET['ciclo_id'] ?? '2025-II'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notas - PreUniversitario</title>
    
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="app-container">
        
        <?php 
        include $path_prefix . 'includes/sidebar.php'; 
        ?>

        <main class="main-content">
            
            <h1>Gestión de Notas</h1>
            <p class="subtitle">Resultados de Ciclos Sumativos y Formativos.</p>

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


            <div class="header-matriculas">
                <h2>Ciclo Sumativo (Resultados: <?php echo $ciclo_seleccionado; ?>)</h2>
                <a href="subir_resultados.php" class="btn-primary">
                    <i class="bi bi-upload"></i>
                    Subir Resultados
                </a>
            </div>

            <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th rowspan="2">#</th>
                            <th rowspan="2">Código</th>
                            <th rowspan="2">Apellidos y Nombres</th>
                            <th colspan="3">Aptitud Académica</th>
                            <th colspan="3">Conocimientos</th>
                            <th rowspan="2">Examen (E)</th>
                            <th rowspan="2">Puntaje</th>
                            <th rowspan="2">Especialidad</th>
                            <th rowspan="2">Observación</th>
                            <th rowspan="2">Acciones</th>
                        </tr>
                        <tr>
                            <th>Bu</th>
                            <th>Ma</th>
                            <th>Puntaje</th>
                            <th>Bu</th>
                            <th>Ma</th>
                            <th>Puntaje</th>
                        </tr>
                    </thead>
                    <tbody>
                        </tbody>
                </table>
            </div>

            <hr> 

            <div class="header-matriculas">
                <h2>Ciclo Formativo (Resultados: <?php echo $ciclo_seleccionado; ?>)</h2>
                 <a href="registrar_nota_formativa.php" class="btn-primary">
                    <i class="bi bi-upload"></i>
                    Registrar Notas
                </a>
            </div>
        
             <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th rowspan="2">#</th>
                            <th rowspan="2">Código</th>
                            <th rowspan="2">Apellidos y Nombres</th>
                            <th colspan="3">Aptitud Académica</th>
                            <th colspan="3">Conocimientos</th>
                            <th rowspan="2">Examen (E)</th>
                            <th rowspan="2">Puntaje</th>
                            <th rowspan="2">Especialidad</th>
                            <th rowspan="2">Observación</th>
                            <th rowspan="2">Acciones</th>
                        </tr>
                        <tr>
                            <th>Bu</th>
                            <th>Ma</th>
                            <th>Puntaje</th>
                            <th>Bu</th>
                            <th>Ma</th>
                            <th>Puntaje</th>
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