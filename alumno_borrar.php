<?php
include 'db.php';

if (isset($_GET['tabla']) && isset($_GET['id'])) {
    $tabla = $_GET['tabla'];
    $id = (int)$_GET['id'];
    
    // Tablas permitidas por seguridad
    $tablas_validas = ['alumnos', 'profesores', 'aulas', 'asignaturas'];
    
    if (in_array($tabla, $tablas_validas)) {
        // En lugar de borrar, marcamos como borrado (borrado = 1)
        $sql = "UPDATE $tabla SET borrado = 1 WHERE id = $id";
        if ($conn->query($sql) === TRUE) {
            header("Location: " . $_SERVER['HTTP_REFERER']); // Vuelve a la página anterior
            exit();
        } else {
            echo "Error al borrar: " . $conn->error;
        }
    }
}
?>
