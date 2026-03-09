<?php 
include 'db.php'; 
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion']) && $_POST['accion'] == 'asignar') {
    $id_asignatura = (int)$_POST['id_asignatura'];
    $id_profesor = (int)$_POST['id_profesor'];
    $dia = $conn->real_escape_string($_POST['dia']);
    $hora = (int)$_POST['hora'];

    $check_profesor = $conn->query("SELECT id FROM clases WHERE id_profesor = $id_profesor AND dia = '$dia' AND hora = $hora AND borrado = 0");
    
    if ($check_profesor->num_rows > 0) {
        $mensaje = "<div class='alert error'>❌ Error: El profesor ya tiene una clase asignada ese día a esa hora.</div>";
    } else {
        $check_horas = $conn->query("SELECT COUNT(*) as total FROM clases WHERE id_profesor = $id_profesor AND dia = '$dia' AND borrado = 0");
        $row_horas = $check_horas->fetch_assoc();
        
        if ($row_horas['total'] >= 5) {
            $mensaje = "<div class='alert error'>❌ Error: El profesor ya ha alcanzado el límite de 5 horas este día.</div>";
        } else {
            $sql_aula = "SELECT id, numero FROM aulas WHERE id NOT IN (
                            SELECT id_aula FROM clases WHERE dia = '$dia' AND hora = $hora AND borrado = 0
                         ) AND borrado = 0 LIMIT 1";
            $result_aula = $conn->query($sql_aula);
            
            if ($result_aula->num_rows > 0) {
                $row_aula = $result_aula->fetch_assoc();
                $id_aula = $row_aula['id'];
                $numero_aula = $row_aula['numero'];
                
                $insert = "INSERT INTO clases (id_asignatura, id_profesor, id_aula, dia, hora) VALUES ($id_asignatura, $id_profesor, $id_aula, '$dia', $hora)";
                if ($conn->query($insert)) {
                    $mensaje = "<div class='alert success'>✅ ¡Clase asignada! Se ha reservado automáticamente el aula: $numero_aula.</div>";
                } else {
                    $mensaje = "<div class='alert error'>❌ Error al guardar: " . $conn->error . "</div>";
                }
            } else {
                $mensaje = "<div class='alert error'>❌ Error: No hay ninguna aula disponible para ese día y hora.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Colegio - Horarios</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #eef2f5; color: #333; line-height: 1.6; padding: 30px 15px; }
        .main-wrapper { max-width: 1100px; margin: 0 auto; }
        .bloque { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin-bottom: 30px; border: 1px solid #e1e8ed; }
        h1 { color: #2c3e50; text-align: center; margin-bottom: 25px; font-size: 32px; }
        h2 { color: #34495e; margin-bottom: 20px; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; font-size: 22px; }
        nav { display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; }
        nav a { text-decoration: none; color: #fff; background-color: #3498db; padding: 10px 22px; border-radius: 6px; font-weight: bold; transition: background 0.3s, transform 0.1s; }
        nav a:hover { background-color: #2980b9; transform: translateY(-2px); }
        nav a.active { background-color: #2c3e50; pointer-events: none; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; text-align: center; }
        .alert.success { background: #55efc4; color: #2d3436; }
        .alert.error { background: #ff7675; color: white; }
        .horario-form { background: #f8f9fa; padding: 25px; border-radius: 8px; border: 1px solid #dcdde1; display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full-width { grid-column: span 2; }
        label { font-weight: bold; margin-bottom: 5px; color: #2f3640; font-size: 14px; }
        select { padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; font-size: 15px; background: white; }
        .btn-submit { background-color: #8e44ad; color: white; border: none; padding: 14px 20px; font-size: 16px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-submit:hover { background-color: #732d91; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 15px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #f1f2f6; }
        th { background-color: #f8f9fa; color: #2f3640; text-transform: uppercase; font-size: 13px; border-bottom: 2px solid #dcdde1; }
        tr:hover { background-color: #fcfcfc; }
        .tag-dia { background: #3498db; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .tag-hora { background: #e67e22; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <div class="bloque">
            <h1>Gestión de Colegio</h1>
            <nav>
                <a href="index.php">Alumnos</a>
                <a href="profesores.php">Profesores</a>
                <a href="aulas.php">Aulas</a>
                <a href="asignaturas.php">Asignaturas</a>
                <a href="horarios.php" class="active" style="background-color: #8e44ad;">Horarios</a>
            </nav>
            <?php if(!empty($mensaje)) echo "<div style='margin-top:20px;'>$mensaje</div>"; ?>
        </div>

        <div class="bloque">
            <h2>Asignar Horarios de Clases</h2>
            <form class="horario-form" method="POST" action="horarios.php">
                <input type="hidden" name="accion" value="asignar">
                <div class="form-group">
                    <label>Asignatura:</label>
                    <select name="id_asignatura" required>
                        <option value="">-- Selecciona Asignatura --</option>
                        <?php
                        $res_asig = $conn->query("SELECT id, nombre FROM asignaturas WHERE borrado = 0");
                        while($row = $res_asig->fetch_assoc()) { echo "<option value='{$row['id']}'>{$row['nombre']}</option>"; }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Profesor:</label>
                    <select name="id_profesor" required>
                        <option value="">-- Selecciona Profesor --</option>
                        <?php
                        $res_prof = $conn->query("SELECT id, nombre FROM profesores WHERE borrado = 0");
                        while($row = $res_prof->fetch_assoc()) { echo "<option value='{$row['id']}'>{$row['nombre']}</option>"; }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Día de la semana:</label>
                    <select name="dia" required>
                        <option value="Lunes">Lunes</option>
                        <option value="Martes">Martes</option>
                        <option value="Miercoles">Miércoles</option>
                        <option value="Jueves">Jueves</option>
                        <option value="Viernes">Viernes</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Hora de inicio (1 hora):</label>
                    <select name="hora" required>
                        <option value="8">08:00 - 09:00</option>
                        <option value="9">09:00 - 10:00</option>
                        <option value="10">10:00 - 11:00</option>
                        <option value="11">11:00 - 12:00</option>
                        <option value="12">12:00 - 13:00</option>
                        <option value="13">13:00 - 14:00</option>
                    </select>
                </div>
                <div class="form-group full-width">
                    <button type="submit" class="btn-submit">Programar Clase y Buscar Aula Libre</button>
                </div>
            </form>

            <h2 style="margin-top: 40px;">Clases Programadas</h2>
            <table>
                <thead>
                    <tr>
                        <th>Día</th>
                        <th>Hora</th>
                        <th>Asignatura</th>
                        <th>Profesor</th>
                        <th>Aula Asignada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_listado = "
                        SELECT c.id, a.nombre as asignatura, p.nombre as profesor, au.numero as aula, c.dia, c.hora
                        FROM clases c
                        LEFT JOIN asignaturas a ON c.id_asignatura = a.id
                        LEFT JOIN profesores p ON c.id_profesor = p.id
                        LEFT JOIN aulas au ON c.id_aula = au.id
                        WHERE c.borrado = 0
                        ORDER BY FIELD(c.dia, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes'), c.hora ASC
                    ";
                    $result_listado = $conn->query($sql_listado);

                    if ($result_listado && $result_listado->num_rows > 0) {
                        while($row = $result_listado->fetch_assoc()) {
                            $hora_fin = $row['hora'] + 1;
                            $hora_texto = str_pad($row['hora'], 2, '0', STR_PAD_LEFT) . ":00 - " . str_pad($hora_fin, 2, '0', STR_PAD_LEFT) . ":00";
                            echo "<tr>
                                    <td><span class='tag-dia'>{$row['dia']}</span></td>
                                    <td><span class='tag-hora'>{$hora_texto}</span></td>
                                    <td><strong>{$row['asignatura']}</strong></td>
                                    <td>{$row['profesor']}</td>
                                    <td>Aula <strong>{$row['aula']}</strong></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding:20px;'>No hay clases programadas aún. Rellena el formulario de arriba para asignar la primera.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
