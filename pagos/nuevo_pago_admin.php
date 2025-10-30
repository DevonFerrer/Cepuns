<?php
// pagos/nuevo_pago_admin.php

// 1. DEFINIR LAS VARIABLES DE RUTA
$pagina_actual = 'pagos'; 
$path_prefix = '../'; // <-- Significa "subir un nivel"
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Pago Administrativo - PreUniversitario</title>
    
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <div class="app-container">
        
        <?php 
        // 3. USAR EL PREFIJO
        include $path_prefix . 'includes/sidebar.php'; 
        ?>

        <main class="main-content">
            
            <a href="index.php" class="btn-back">
                <i class="bi bi-arrow-left-circle-fill"></i>
                Volver a Pagos
            </a>

            <h1>Registrar Pago Administrativo</h1>
            <p class="subtitle">Complete los campos para registrar un nuevo pago.</p>

            <div class="form-container">
                <form action="procesar_pago_admin.php" method="POST" class="form-grid">
                    
                    <div class="form-group">
                        <label for="personal">Personal Administrativo</label>
                        <select id="personal" name="personal_id" required>
                            <option value="">-- Seleccione un personal --</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="area">Área</label>
                        <input type="text" id="area" name="area" placeholder="Ej. Secretaría" required>
                    </div>

                    <div class="form-group">
                        <label for="monto">Monto (S/)</label>
                        <input type="number" id="monto" name="monto" placeholder="Ej. 1500.00" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="mes">Mes de Pago</label>
                        <select id="mes" name="mes" required>
                            <option value="">-- Seleccione un mes --</option>
                            <option value="Octubre">Octubre</option>
                            <option value="Noviembre">Noviembre</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="fecha_pago">Fecha de Pago</label>
                        <input type="date" id="fecha_pago" name="fecha_pago" required>
                    </div>

                    <div class="form-group">
                        <label for="estado">Estado del Pago</label>
                        <select id="estado" name="estado" required>
                            <option value="Pagado">Pagado</option>
                            <option value="Pendiente">Pendiente</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="bi bi-floppy-fill"></i>
                            Guardar Pago
                        </button>
                    </div>

                </form>
            </div>
            
        </main>
    </div>
</body>
</html>