<?php
  session_start();
  require_once("../../database/connection.php");
  $db = new database;
  $con = $db-> conectar();
  $doc = $_SESSION['doc'];
  $sql = $con ->prepare("SELECT mascotas.id_mascota, mascotas.nombre, especie.especie, raza.nombre_raza, mascotas.edad from mascotas
                                INNER JOIN especie ON mascotas.id_especie = especie.id_especie 
                                INNER JOIN raza ON mascotas.id_raza = raza.id_raza WHERE doc = '$doc'") ;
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
<body style="display: flex; flex-direction:column; min-height:100vh; overflow-x:hidden;">
    <header>
    <div class="barra-navegacion">
        <nav class="navbar navbar-expand-md navbar-ligh">
          <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-toggler" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbar-toggler">
              <div class="titulo-bienvenida d-flex">
                <img src="../../controller/image/patitas_felices_icono.png" width="150" alt="Logo de la tienda">
                <div class="mx-2">
                  <h1 class="fw-bold titulo">Patitas Felices</h1>
                  <h2 class="fw-light">Todo Para Tu Mejor Amigo, En un Solo Lugar</h2>
                </div>
              </div>
              <ul class="navbar-nav d-flex justify-content-center align-items-center">
                <li class="nav-item">
                  <a class="nav-link" aria-current="page" href="index.php">Tienda</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link active" href="mascotas.php">Mascotas</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="compras.php">Compras</a>
                </li>
              </ul>
            </div>
            <form class="cerrar-sesion" method="POST">
                  <button class="btn btn-light boton-cerrar m-0" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
                  </form>
          </div>
        </nav>
      </div>
    </header>
  <main style="flex: 1; display:block;">
  <div class="titulo-bienvenida mx-5">
    <h3 class="my-5"><span><img src="../../controller/image/huella.png" width="70" alt="imagen huella perro"></span> Tus Mascotas</h3>
  </div>

  <div class="row">
        <div class="col-11 m-auto my-5 tabla ">
            <table class="table table-bordered ">
                <thead>
                    <tr class="#">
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
                        <td align="center"><?php echo $fila['nombre']; ?></td>
                        <td align="center"><?php echo $fila['especie']; ?></td>
                        <td align="center"><?php echo $fila['nombre_raza']; ?></td>
                        <td align="center"><?php echo $fila['edad']; ?></td>
                        <td><form action="" method="POST">
                          <input type="hidden" name="id" id="id" value="<?php echo $fila['id_mascota']   ?>">
                          <input class="btn btn-danger" name="eliminar" id="eliminar" type="submit" value="Eliminar">
                        </form></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
  </div>
  <div class="mx-3">
    <a class="btn btn-warning mx-5" href="registro_mascota.php">Registrar Nueva Mascota</a>
  </div>
  </main>
  <footer class="footer d-flex justify-content-center text-align-center">
    <div>
      <p class="">©Patitas Felices - Todos los derechos Reservados</p>
      <div class="d-flex justify-content-evenly">
        <a href="https://www.facebook.com" target="_blank"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com"><i class="bi bi-whatsapp"></i></a>
        <a href="https://www.whatsapp.com/?lang=es_LA"><i class="bi bi-instagram"></i></a>
        </div>
    </div>
  </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

</body>
</html>