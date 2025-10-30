<?php


$pagina_actual = 'notas'; 
$path_prefix = '../'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Nota Sumativa - PreUniversitario</title>
    
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="app-container">
        
        <?php 
        include $path_prefix . 'includes/sidebar.php'; 
        ?>

        <main class="main-content">
            
            <a href="index.php" class="btn-back">
                <i class="bi bi-arrow-left-circle-fill"></i>
                Volver a Notas
            </a>

            <h1>Registrar Nota (Ciclo Sumativo)</h1>
            <p class="subtitle">Ingrese los puntajes del estudiante.</p>

            <div class="form-container">
                <form action="procesar_nota_sumativa.php" method="POST" class="form-grid-sumativo">
                    
                    <div class="form-group span-2">
                        <label for="estudiante">Estudiante</label>
                        <select id="estudiante" name="estudiante_id" required>
                            <option value="">-- Seleccione un estudiante (del ciclo actual) --</option>
                            <option value="1">ZAVALETA OLORTEGUI CAROLINE</option>
                            <option value="2">GARCIA PEREZ ANA</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="ciclo">Ciclo</label>
                        <select id="ciclo" name="ciclo_id" required>
                            <option value="2025-II">Ciclo 2025-II</option>
                            <option value="2025-I">Ciclo 2025-I</option>
                        </select>
                    </div>

                    <div class="form-group span-3">
                        <label class="group-label">Aptitud Académica</label>
                    </div>
                    <div class="form-group">
                        <label for="apt_bu">Buenas (Bu)</label>
                        <input type="number" id="apt_bu" name="apt_bu" value="0">
                    </div>
                     <div class="form-group">
                        <label for="apt_ma">Malas (Ma)</label>
                        <input type="number" id="apt_ma" name="apt_ma" value="0">
                    </div>

                    <div class="form-group span-3">
                         <label class="group-label">Conocimientos</label>
                    </div>
                    <div class="form-group">
                        <label for="con_bu">Buenas (Bu)</label>
                        <input type="number" id="con_bu" name="con_bu" value="0">
                    </div>
                     <div class="form-group">
                        <label for="con_ma">Malas (Ma)</label>
                        <input type="number" id="con_ma" name="con_ma" value="0">
                    </div>

                    <div class="form-group">
                        <label for="examen_e">Examen (E)</label>
                        <input type="number" id="examen_e" name="examen_e" value="0">
                    </div>
                    <div class="form-group">
                        <label for="observacion">Observación</label>
                        <select id="observacion" name="observacion">
                            <option value="Ingresó">Ingresó</option>
                            <option value="En Espera">En Espera</option>
                            <option value="No Ingresó">No Ingresó</option>
                        </select>
                    </div>
                    

                    <div class="form-actions span-3">
                        <button type="submit" class="btn-primary">
                            <i class="bi bi-floppy-fill"></i>
                            Guardar Nota
                        </button>
                    </div>

                </form>
            </div>
            
        </main>
    </div>
</body>
</html>