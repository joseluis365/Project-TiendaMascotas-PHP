<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
    $id = $_GET['id'];    
    $sql = $con ->prepare("SELECT 
        mascotas.nombre AS nombre_mascota, 
        usuario.nombre AS nombre_dueno,
        usuario.apellido,
        mascotas.especie, 
        mascotas.raza, 
        mascotas.edad,
        mascotas.id_mascota
        FROM mascotas 
        INNER JOIN usuario ON mascotas.doc = usuario.doc
        WHERE mascotas.id_mascota = '$id'
") ;
    $sql -> execute();
    $resultado = $sql -> fetch(); 
?>

<?php
if(isset($_POST['update']))
{
    $id = $_GET['id'];
    $nombre = $_POST['nombre'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $edad = $_POST['edad'];

    $insertsql = $con->prepare("UPDATE mascotas 
        SET nombre = '$nombre', especie = '$especie', raza = '$raza', edad = '$edad' 
        WHERE id_mascota = '$id'");
    $insertsql ->execute();

    echo "<script>alert('Mascota actualizada');</script>";
    echo '<script>window.close()</script>';
}
elseif(isset($_POST['eliminar']))
{
    $id = $_GET['id'];
    $insertsql = $con->prepare("DELETE FROM mascotas WHERE id_mascota = '$id'");
    $insertsql ->execute();

    echo "<script>alert('Mascota eliminada');</script>";
    echo '<script>window.close()</script>';
}
?>

<!DOCTYPE html>
<html lang="en">
    <script>
        function centrar() {
            iz=(screen.width-document.body.clientWidth) / 2;
            de=(screen.height-document.body.clientHeight) / 2;
            moveTo(iz,de);
        }
    </script>
<head>
    <meta charset="utf-8">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../controller/image/patitas_felices_icono.png">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- CSS -->
    <link rel="stylesheet" href="../../controller/css/style.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">
    <title>Actualizar Datos Mascota</title>
</head>
<body onload="centrar();">
    <div class="d-flex justify-content-center mt-2">
    <h1 class="subtitulo">Datos de la Mascota</h1>
    </div>
    <div class="container my-3">
    <form method="POST" name="form-mascota" id="form-mascota" autocomplete="off">
        <label class="form-label" for="nombre"> Nombre</label>
        <input class="form-control input2" type="text" name="nombre" id="nombre" value="<?php echo $resultado['nombre_mascota']  ?>" placeholder="Nombre de tu Mascota" required>
        <label class="form-label" for="especie"> Especie</label>
        <input class="form-control input2" type="text" name="especie" id="especie" value="<?php echo $resultado['especie']  ?>" placeholder="Perro/Gato" required>
        <label class="form-label" for="raza"> Raza</label>
        <input class="form-control input2" type="text" name="raza" id="raza" value="<?php echo $resultado['raza']  ?>" placeholder="Doberman/Pitbull" required>
        <label class="form-label" for="edad"> Edad</label>
        <input class="form-control input2" type="number" name="edad" id="edad" value="<?php echo $resultado['edad']  ?>" placeholder="Edad en años" required>
        <input class="btn btn-danger my-3" type="submit" name="update" id="update" value="Actualizar datos">
        <input class="btn btn-danger my-3" type="submit" name="eliminar" id="eliminar" value="Eliminar">
        <br>
    </form>
    </div>
</body>
</html>