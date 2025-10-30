<?php
$pagina_actual = 'asistencias'; 
$path_prefix = '../'; 


$tab_activa = $_GET['tab'] ?? 'alumnos'; 
$ciclo_seleccionado = $_GET['ciclo_id'] ?? '2025-II'; 
$fecha_seleccionada = $_GET['fecha'] ?? date('Y-m-d'); 
$salon_seleccionado = $_GET['salon_id'] ?? 's101'; 
$canal_seleccionado = $_GET['canal_id'] ?? 'todos'; 
$curso_seleccionado = $_GET['curso_id'] ?? 'mat1'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistencias - PreUniversitario</title>
    
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="app-container">
        
        <?php 
        include $path_prefix . 'includes/sidebar.php'; 
        ?>

        <main class="main-content">
            
            <h1>Asistencias</h1>
            <p class="subtitle">Registro y control de asistencia.</p>

            <div class="tabs-container">
                <a href="index.php?tab=alumnos" class="tab-link <?php if($tab_activa == 'alumnos') echo 'active'; ?>">
                    <i class="bi bi-people-fill"></i> Alumnos
                </a>
                <a href="index.php?tab=docentes" class="tab-link <?php if($tab_activa == 'docentes') echo 'active'; ?>">
                    <i class="bi bi-person-workspace"></i> Docentes
                </a>
            </div>

            <div class="tab-content">

                <?php 
                
                if ($tab_activa == 'alumnos') {
                    include 'alumnos.php'; 
                } elseif ($tab_activa == 'docentes') {
                    include 'docentes.php';
                }
                ?>

            </div> </main>
    </div>
</body>
</html>