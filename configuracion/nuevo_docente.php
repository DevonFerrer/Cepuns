<?php


$pagina_actual = 'configuracion';
$path_prefix = '../';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Docente - Configuración</title>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="app-container">
        <?php include $path_prefix . 'includes/sidebar.php'; ?>
        <main class="main-content">
            <a href="gestionar_docentes.php" class="btn-back"><i class="bi bi-arrow-left-circle-fill"></i> Volver a Gestión de Docentes</a>
            <h1>Registrar Nuevo Docente</h1>
            <p class="subtitle">Complete los datos del docente.</p>
            <div class="form-container">
                <form action="procesar_nuevo_docente.php" method="POST" class="form-grid cols-2">
                    <div class="form-group">
                        <label for="nombres">Nombres</label>
                        <input type="text" id="nombres" name="nombres" required>
                    </div>
                    <div class="form-group">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" id="apellidos" name="apellidos" required>
                    </div>
                    <div class="form-group">
                        <label for="dni">DNI</label>
                        <input type="text" id="dni" name="dni" required maxlength="8">
                    </div>
                    <div class="form-group">
                        <label for="especialidad">Especialidad</label>
                        <input type="text" id="especialidad" name="especialidad" placeholder="Ej. Matemáticas, Física, etc.">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email">
                    </div>
                     <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono">
                    </div>
                    <div class="form-group span-2">
                        <label for="horario">Horario / Disponibilidad</label>
                        <textarea id="horario" name="horario" rows="5" placeholder="Ej. Lunes (8am - 12pm), Martes (2pm - 6pm)"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><i class="bi bi-floppy-fill"></i> Guardar Docente</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>