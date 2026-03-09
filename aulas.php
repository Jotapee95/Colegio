<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Colegio - Aulas</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; color: #333; line-height: 1.6; padding: 30px 15px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        h1 { color: #2c3e50; text-align: center; margin-bottom: 25px; font-size: 28px; }
        nav { display: flex; justify-content: center; gap: 15px; margin-bottom: 35px; flex-wrap: wrap; }
        nav a { text-decoration: none; color: #fff; background-color: #3498db; padding: 10px 22px; border-radius: 6px; font-weight: bold; transition: background 0.3s, transform 0.1s; }
        nav a:hover { background-color: #2980b9; transform: translateY(-2px); }
        nav a.active { background-color: #2c3e50; pointer-events: none; }
        .toolbar { display: flex; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .search-form { display: flex; gap: 10px; flex: 1; max-width: 500px; }
        .search-form input[type="text"] { flex: 1; padding: 10px 15px; border: 1px solid #dcdde1; border-radius: 6px; font-size: 15px; outline: none; transition: border 0.3s; }
        .search-form input[type="text"]:focus { border-color: #3498db; }
        .btn { border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-weight: bold; color: white; transition: opacity 0.3s; font-size: 14px; text-decoration: none; }
        .btn:hover { opacity: 0.85; }
        .btn-search { background-color: #2ecc71; }
        .btn-clear { background-color: #95a5a6; }
        .btn-add { background-color: #8e44ad; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #f1f2f6; }
        th { background-color: #f8f9fa; color: #2f3640; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px; border-bottom: 2px solid #dcdde1; }
        tr:hover { background-color: #fcfcfc; }
        .action-btn { text-decoration: none; padding: 7px 12px; border-radius: 4px; color: white; font-size: 12px; font-weight: bold; display: inline-block; margin-right: 5px; transition: opacity 0.3s; }
        .action-btn:hover { opacity: 0.8; }
        .btn-edit { background-color: #f39c12; }
        .btn-delete { background-color: #e74c3c; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gestión de Aulas</h1>
        
        <nav>
            <a href="index.php">Alumnos</a>
            <a href="profesores.php">Profesores</a>
            <a href="aulas.php" class="active">Aulas</a>
            <a href="asignaturas.php">Asignaturas</a>
        </nav>

        <div class="toolbar">
            <form class="search-form" method="GET" action="aulas.php">
                <input type="text" name="buscar" placeholder="Buscar por número o edificio..." value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">
                <button type="submit" class="btn btn-search">Buscar</button>
                <a href="aulas.php"><button type="button" class="btn btn-clear">Limpiar</button></a>
            </form>
            <a href="aula_form.php" class="btn btn-add">+ Nueva Aula</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Número</th>
                    <th>Capacidad</th>
                    <th>Edificio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM aulas WHERE borrado = 0";
                if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
                    $busqueda = $conn->real_escape_string($_GET['buscar']);
                    $sql .= " AND (numero LIKE '%$busqueda%' OR edificio LIKE '%$busqueda%')";
                }
                
                $result = $conn->query($sql);

                if (!$result) {
                    echo "<tr><td colspan='5' style='color:red; text-align:center;'><b>Error SQL:</b> " . $conn->error . "</td></tr>";
                } elseif ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td><span style='color:#7f8fa6; font-weight:bold;'>#{$row['id']}</span></td>
                                <td><strong>{$row['numero']}</strong></td>
                                <td>{$row['capacidad']} pax.</td>
                                <td>{$row['edificio']}</td>
                                <td>
                                    <a href='aula_form.php?id={$row['id']}' class='action-btn btn-edit'>Editar</a>
                                    <a href='aula_borrar.php?id={$row['id']}' class='action-btn btn-delete' onclick=\"return confirm('¿Seguro que quieres borrar el aula {$row['numero']}?');\">Borrar</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding:30px; color:#7f8fa6;'>No hay aulas registradas.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
