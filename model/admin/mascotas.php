<?php
  session_start();
  require_once("../../database/connection.php");
  $db = new database;
  $con = $db-> conectar();
  $sql = $con ->prepare("SELECT 
        mascotas.nombre AS nombre_mascota, 
        usuario.nombre AS nombre_dueno,
        usuario.apellido,
        especie.especie, 
        raza.nombre_raza, 
        mascotas.edad,
        mascotas.id_mascota
        FROM mascotas 
        INNER JOIN usuario ON mascotas.doc = usuario.doc 
        INNER JOIN especie ON mascotas.id_especie = especie.id_especie 
        INNER JOIN raza ON mascotas.id_raza = raza.id_raza
") ;
  $sql -> execute();
  $resultado = $sql -> fetchAll(PDO::FETCH_ASSOC);

?>

<?php  
if(isset($_POST['eliminar']))
{
    $id = $_POST['id'];
    $insertsql = $con->prepare("DELETE FROM mascotas WHERE id_mascota = '$id'");
    $insertsql ->execute();
    echo "<script>alert('Mascota Eliminada');</script>";
    echo '<script>window.location="mascotas.php"</script>';
}
?>



<?php
  if (isset($_POST['cerrar_sesion'])) {
    session_destroy();
    header("location:../../index.html");
    exit;
  } 
?>

<!DOCTYPE html>
<html lang="en">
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
    <title>Mascotas</title>
</head>
<body>
    <header class="header">
        <div class="d-flex justify-content-between">
            <a href="index.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
            <h1 class="titulo-admin">Mascotas Registradas en el Sistema</h1>
            <form class="cerrar-sesion" method="POST">
            <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
            </form>
        </div>
    </header>

  <div class="row">
        <div class="col-11 m-auto my-5 tabla ">
            <table class="table table-bordered ">
                <thead>
                    <tr class="#">
                        <th>Dueño</th>
                        <th>Nombre</th>
                        <th>Especie</th>
                        <th>Raza</th>
                        <th class="col-2">Edad (Años)</th>
                        <th colspan="2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($resultado AS $fila){
                    ?>
                    <tr >
                        <td align="center"><?php echo $fila['nombre_dueno'] .' ' . $fila['apellido']; ?></td>
                        <td align="center"><?php echo $fila['nombre_mascota']; ?></td>
                        <td align="center"><?php echo $fila['especie']; ?></td>
                        <td align="center"><?php echo $fila['nombre_raza']; ?></td>
                        <td align="center"><?php echo $fila['edad']; ?></td>
                        <td><a href="" onclick="window.open('update_mascota.php?id=<?php echo $fila['id_mascota'];?>','','width= 700,height=500, toolbar=NO'); 
                        void(null);"><button class="btn btn-warning mx-3">Editar/Eliminar</button></a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
  </div>
<div class="mx-3">
  <a class="btn btn-warning mx-5" href="crear_mascota.php">Registrar Nueva Mascota</a>
</div>
  
</body>
</html>