<?php 
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Colegio - Alumnos</title>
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
        .toolbar { display: flex; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .search-form { display: flex; gap: 10px; flex: 1; max-width: 500px; }
        .search-form input[type="text"] { flex: 1; padding: 10px 15px; border: 1px solid #dcdde1; border-radius: 6px; font-size: 15px; outline: none; }
        .btn { border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-weight: bold; color: white; text-decoration: none; }
        .btn-search { background-color: #2ecc71; }
        .btn-clear { background-color: #95a5a6; }
        .btn-add { background-color: #8e44ad; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 15px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #f1f2f6; }
        th { background-color: #f8f9fa; color: #2f3640; text-transform: uppercase; font-size: 13px; border-bottom: 2px solid #dcdde1; }
        tr:hover { background-color: #fcfcfc; }
        .action-btn { text-decoration: none; padding: 6px 10px; border-radius: 4px; color: white; font-size: 12px; font-weight: bold; margin-right: 5px; }
        .btn-edit { background-color: #f39c12; }
        .btn-delete { background-color: #e74c3c; }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <div class="bloque">
            <h1>Gestión de Colegio</h1>
            <nav>
                <a href="index.php" class="active">Alumnos</a>
                <a href="profesores.php">Profesores</a>
                <a href="aulas.php">Aulas</a>
                <a href="asignaturas.php">Asignaturas</a>
                <a href="horarios.php" style="background-color: #8e44ad;">Horarios</a> </nav>
        </div>

        <div class="bloque">
            <h2>Lista de Alumnos</h2>
            <div class="toolbar">
                <form class="search-form" method="GET" action="index.php">
                    <input type="text" name="buscar" placeholder="Buscar alumno..." value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>">
                    <button type="submit" class="btn btn-search">Buscar</button>
                    <a href="index.php" class="btn btn-clear" style="text-decoration:none;">Limpiar</a>
                </form>
                <a href="alumno_form.php" class="btn btn-add">+ Nuevo Alumno</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_alumnos = "SELECT * FROM alumnos WHERE borrado = 0";
                    if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
                        $busqueda = $conn->real_escape_string($_GET['buscar']);
                        $sql_alumnos .= " AND nombre LIKE '%$busqueda%'";
                    }
                    $result_alumnos = $conn->query($sql_alumnos);
                    if ($result_alumnos && $result_alumnos->num_rows > 0) {
                        while($row = $result_alumnos->fetch_assoc()) {
                            echo "<tr>
                                    <td><span style='color:#7f8fa6; font-weight:bold;'>#{$row['id']}</span></td>
                                    <td><strong>{$row['nombre']}</strong></td>
                                    <td>{$row['email']}</td>
                                    <td>
                                        <a href='alumno_form.php?id={$row['id']}' class='action-btn btn-edit'>Editar</a>
                                        <a href='alumno_borrar.php?id={$row['id']}' class='action-btn btn-delete' onclick=\"return confirm('¿Seguro que quieres borrar a {$row['nombre']}?');\">Borrar</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center; padding:20px;'>No hay alumnos.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
