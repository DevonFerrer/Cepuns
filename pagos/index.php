<?php

$pagina_actual = 'pagos'; 
$path_prefix = '../'; 


$ciclo_seleccionado = $_GET['ciclo_id'] ?? '2025-II'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagos - PreUniversitario</title>
    
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="app-container">
        
        <?php 
        include $path_prefix . 'includes/sidebar.php'; 
        ?>

        <main class="main-content">
            
            <h1>Gestión de Pagos</h1>
            <p class="subtitle">Administración de pagos a docentes y personal administrativo.</p>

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
                <h2>Pagos a Docentes (Ciclo: <?php echo $ciclo_seleccionado; ?>)</h2>
                <a href="nuevo_pago_docente.php" class="btn-primary">
                    <i class="bi bi-plus-circle-fill"></i>
                    Registrar Pago a Docente
                </a>
            </div>

            <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Pago</th>
                            <th>Docente</th>
                            <th>DNI</th>
                            <th>Monto</th>
                            <th>Mes</th>
                            <th>Fecha de Pago</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        </tbody>
                </table>
            </div>

            <hr> 

            <div class="header-matriculas">
                <h2>Pagos Administrativos (Ciclo: <?php echo $ciclo_seleccionado; ?>)</h2>
                <a href="nuevo_pago_admin.php" class="btn-primary">
                    <i class="bi bi-plus-circle-fill"></i>
                    Registrar Pago Administrativo
                </a>
            </div>

             <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID Pago</th>
                            <th>Personal</th>
                            <th>DNI</th>
                            <th>Área</th>
                            <th>Monto</th>
                            <th>Mes</th>
                            <th>Estado</th>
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