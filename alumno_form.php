<?php 
include('db.php'); 
$nombre = ""; $email = ""; $id = "";

if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM alumnos WHERE id=$id");
    $data = $res->fetch_assoc();
    $nombre = $data['nombre'];
    $email = $data['email'];
}

if(isset($_POST['guardar'])){
    $nom = $_POST['nombre'];
    $ema = $_POST['email'];
    $idx = $_POST['id'];

    if($idx == ""){
        $conn->query("INSERT INTO alumnos (nombre, email) VALUES ('$nom', '$ema')");
    } else {
        $conn->query("UPDATE alumnos SET nombre='$nom', email='$ema' WHERE id=$idx");
    }
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Formulario Alumno</title></head>
<body>
    <h2><?php echo ($id == "") ? "Nuevo Alumno" : "Editar Alumno"; ?></h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        Nombre: <input type="text" name="nombre" value="<?php echo $nombre; ?>" required><br><br>
        Email: <input type="email" name="email" value="<?php echo $email; ?>" required><br><br>
        <button type="submit" name="guardar">Guardar Datos</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>
