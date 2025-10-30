<?php
?>
<div class="tab-section-content">
    <h2>Asistencia de Alumnos</h2>

    <div class="stats-cards">
        <div class="card">
            <div class="card-icon icon-presente"><i class="bi bi-check-circle-fill"></i></div>
            <div class="card-info"><span>Presentes</span><strong>1</strong></div>
        </div>
        <div class="card">
            <div class="card-icon icon-ausente"><i class="bi bi-x-circle-fill"></i></div>
            <div class="card-info"><span>Ausentes</span><strong>0</strong></div>
        </div>
        <div class="card">
            <div class="card-icon icon-tardanza"><i class="bi bi-clock-fill"></i></div>
            <div class="card-info"><span>Tardanzas</span><strong>0</strong></div>
        </div>
        <div class="card">
            <div class="card-icon icon-tasa"><i class="bi bi-percent"></i></div>
            <div class="card-info"><span>Tasa Asistencia</span><strong>20%</strong></div>
        </div>
    </div>

    <div class="filtro-bar">
        <form action="index.php" method="GET" class="filtro-form-asistencia-alumnos">
            <input type="hidden" name="tab" value="alumnos">
            <div class="filtro-grupo">
                <div class="filtro-item">
                    <label for="ciclo_a">Ciclo:</label>
                    <select id="ciclo_a" name="ciclo_id">
                        <option value="2025-II" <?php if ($ciclo_seleccionado == '2025-II') echo 'selected'; ?>>Ciclo 2025-II</option>
                        <option value="2025-I" <?php if ($ciclo_seleccionado == '2025-I') echo 'selected'; ?>>Ciclo 2025-I</option>
                    </select>
                </div>
                <div class="filtro-item">
                    <label for="fecha_a">Fecha:</label>
                    <input type="date" id="fecha_a" name="fecha" value="<?php echo $fecha_seleccionada; ?>">
                </div>
                <div class="filtro-item">
                    <label for="salon_a">Salón:</label>
                    <select id="salon_a" name="salon_id">
                        <option value="s101" <?php if ($salon_seleccionado == 's101') echo 'selected'; ?>>Salón 101</option>
                        <option value="s102" <?php if ($salon_seleccionado == 's102') echo 'selected'; ?>>Salón 102</option>
                    </select>
                </div>
                <div class="filtro-item">
                    <label for="canal_a">Canal/Carrera:</label>
                    <select id="canal_a" name="canal_id">
                        <option value="todos" <?php if ($canal_seleccionado == 'todos') echo 'selected'; ?>>Todos</option>
                        <option value="ing" <?php if ($canal_seleccionado == 'ing') echo 'selected'; ?>>Ingenierías</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary btn-filtro">
                    <i class="bi bi-search"></i> Cargar Lista
                </button>
            </div>
            <div class="registro-carnet">
                <label for="dni_carnet_a">Registrar por DNI/Carnet</label>
                <input type="text" id="dni_carnet_a" placeholder="Pase carnet o ingrese DNI...">
            </div>
        </form>
    </div>

    <div class="tabla-container">
        <table>
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Estudiante</th>
                    <th>C</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
    </div>
</div>