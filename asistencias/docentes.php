<?php
?>
<div class="tab-section-content">
    <h2>Asistencia de Docentes</h2>

    <div class="stats-cards">
        </div>

    <div class="filtro-bar">
        <form action="index.php" method="GET" class="filtro-form-asistencia-docentes">
            <input type="hidden" name="tab" value="docentes">
            <div class="filtro-grupo">
                <div class="filtro-item">
                    <label for="ciclo_d">Ciclo:</label>
                    <select id="ciclo_d" name="ciclo_id">
                        <option value="2025-II" <?php if ($ciclo_seleccionado == '2025-II') echo 'selected'; ?>>Ciclo 2025-II</option>
                        <option value="2025-I" <?php if ($ciclo_seleccionado == '2025-I') echo 'selected'; ?>>Ciclo 2025-I</option>
                    </select>
                </div>
                <div class="filtro-item">
                    <label for="fecha_d">Fecha:</label>
                    <input type="date" id="fecha_d" name="fecha" value="<?php echo $fecha_seleccionada; ?>">
                </div>
                <div class="filtro-item">
                    <label for="curso_d">Curso:</label>
                    <select id="curso_d" name="curso_id">
                        <option value="mat1" <?php if ($curso_seleccionado == 'mat1') echo 'selected'; ?>>Matemática I</option>
                        <option value="fis1" <?php if ($curso_seleccionado == 'fis1') echo 'selected'; ?>>Física I</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary btn-filtro">
                    <i class="bi bi-search"></i> Cargar Horario
                </button>
            </div>
            <div class="registro-carnet">
                <label for="dni_carnet_d">Registrar por DNI/Carnet</label>
                <input type="text" id="dni_carnet_d" placeholder="Pase carnet o ingrese DNI...">
            </div>
        </form>
    </div>

    <div class="tabla-container">
        <table>
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Docente</th>
                    <th>Curso</th>
                    <th>Horario</th>
                    <th>Salón Asignado</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
    </div>
</div>