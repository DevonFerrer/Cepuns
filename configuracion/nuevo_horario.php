<?php
// configuracion/nuevo_horario.php

$pagina_actual = 'configuracion';
$path_prefix = '../';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Horario - Configuración</title>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="app-container">
        <?php include $path_prefix . 'includes/sidebar.php'; ?>
        <main class="main-content">
            <a href="gestionar_horarios.php" class="btn-back"><i class="bi bi-arrow-left-circle-fill"></i> Volver a Gestión de Horarios</a>
            <h1>Agregar Nuevo Horario</h1>
            <p class="subtitle">Asigne un docente, curso, salón y horario.</p>
            <div class="form-container">
                <form action="procesar_nuevo_horario.php" method="POST" class="form-grid cols-3">
                    <div class="form-group">
                        <label for="ciclo">Ciclo</label>
                        <select id="ciclo" name="ciclo_id" required>
                             <option value="">-- Seleccione Ciclo --</option>
                             <option value="2025-II">Ciclo 2025-II</option>
                        </select>
                    </div>
                     <div class="form-group">
                        <label for="curso">Curso</label>
                        <select id="curso" name="curso_id" required>
                             <option value="">-- Seleccione Curso --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="docente">Docente</label>
                        <select id="docente" name="docente_id" required>
                             <option value="">-- Seleccione Docente --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="dia">Día de la Semana</label>
                        <select id="dia" name="dia" required>
                             <option value="">-- Seleccione Día --</option>
                             <option value="Lunes">Lunes</option>
                             <option value="Martes">Martes</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="hora_inicio">Hora Inicio</label>
                        <input type="time" id="hora_inicio" name="hora_inicio" required>
                    </div>
                    <div class="form-group">
                        <label for="hora_fin">Hora Fin</label>
                        <input type="time" id="hora_fin" name="hora_fin" required>
                    </div>
                     <div class="form-group span-3">
                        <label for="salon">Salón</label>
                        <select id="salon" name="salon_id" required>
                             <option value="">-- Seleccione Salón --</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><i class="bi bi-floppy-fill"></i> Guardar Horario</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>