<?php

$pagina_actual = 'notas'; 
$path_prefix = '../'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Nota Formativa - PreUniversitario</title>
    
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

            <h1>Registrar Nota (Ciclo Formativo)</h1>
            <p class="subtitle">Seleccione el estudiante y registre su nota.</p>

            <div class="form-container">
                <form action="procesar_nota_formativa.php" method="POST" class="form-grid">
                    
                    <div class="form-group">
                        <label for="estudiante">Estudiante</label>
                        <select id="estudiante" name="estudiante_id" required>
                            <option value="">-- Seleccione un estudiante --</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="examen">Examen</label>
                        <select id="examen" name="examen_tipo" required>
                            <option value="">-- Seleccione el examen --</option>
                            <option value="Examen 1">Examen 1</option>
                            <option value="Examen 2">Examen 2</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nota">Nota (sobre 20)</label>
                        <input type="number" id="nota" name="nota" placeholder="Ej. 16.50" step="0.01" min="0" max="20" required>
                    </div>

                    <div class="form-group">
                        <label for="fecha_examen">Fecha del Examen</label>
                        <input type="date" id="fecha_examen" name="fecha_examen" required>
                    </div>

                    <div class="form-actions">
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