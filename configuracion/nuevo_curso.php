<?php


$pagina_actual = 'configuracion';
$path_prefix = '../';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Curso - Configuración</title>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="app-container">
        <?php include $path_prefix . 'includes/sidebar.php'; ?>
        <main class="main-content">
            <a href="gestionar_cursos.php" class="btn-back"><i class="bi bi-arrow-left-circle-fill"></i> Volver a Gestión de Cursos</a>
            <h1>Agregar Nuevo Curso</h1>
            <p class="subtitle">Complete los datos del curso.</p>
            <div class="form-container">
                <form action="procesar_nuevo_curso.php" method="POST" class="form-grid cols-2">
                    <div class="form-group">
                        <label for="nombre_curso">Nombre del Curso</label>
                        <input type="text" id="nombre_curso" name="nombre_curso" required>
                    </div>
                    <div class="form-group">
                        <label for="codigo_curso">Código (Opcional)</label>
                        <input type="text" id="codigo_curso" name="codigo_curso" placeholder="Ej. MAT-01">
                    </div>
                    <div class="form-group span-2">
                        <label for="area_curso">Área</label>
                        <select id="area_curso" name="area_curso">
                             <option value="">-- Seleccione un área --</option>
                             <option value="Aptitud">FACULTAD DE INGENIERIA</option>
                             <option value="Ciencias">FACULTAD DE CIENCIAS</option>
                             <option value="Letras">FACULTAD DE EDUCACIÓN Y HUMANIDADES</option>
                            
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><i class="bi bi-floppy-fill"></i> Guardar Curso</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>