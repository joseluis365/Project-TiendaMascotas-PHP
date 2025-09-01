<?php
  session_start();
  require_once ("../../database/connection.php");
  $db = new database;
  $con = $db-> conectar();
  $doc = $_SESSION['doc'];
  $sql = $con ->prepare("SELECT * from producto WHERE stock > 0") ;
  $sql -> execute();
  $fila = $sql -> fetchAll(PDO::FETCH_ASSOC); 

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
    <title>Tienda</title>
</head>
<body>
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
                  <a class="nav-link active" aria-current="page" href="#">Tienda</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="mascotas.php">Mascotas</a>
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
    <div class="titulo-bienvenida mx-5">
      <h3 class="my-5"><span><i class="bi bi-stars"></i></span> Productos Destacados</h3>
    </div>

    <section class="seccion d-flex justify-content-evenly">
    <?php foreach($fila as $row){ ?>
      <div class="producto-container mx-3 d-flex justify-content-center align-items-center">
        <div class="producto my-3">
          <img class="img-producto" src="../../controller/image/productos/<?php echo $row['img']?>" alt="<?php echo $row['nombre']; ?>">
        </div>
        <div class="info ">
          <h2 class="nombre-producto fw-light"><?php echo $row['nombre']; ?></h2>
          <h2 class="precio fw-semibold">$<?php echo number_format($row['precio'], 0, ',', '.'); ?> COP</h2>
          <h3 class="descripcion"><?php echo $row['descripcion']; ?></h3>
          <form method="GET">
            <input type="hidden" name="id_producto" value="<?php echo $row['id_producto']; ?>">
            <input type="hidden" name="nombre" value="<?php echo $row['nombre']; ?>">
            <input type="hidden" name="precio" value="<?php echo $row['precio']; ?>">
            <input type="hidden" name="img" value="<?php echo $row['img']; ?>">
            <a href="" onclick="window.open('compra_producto.php?id=<?php echo $row['id_producto'];?>','','width= 700,height=500, toolbar=NO'); 
            void(null);"><button type="submit" name="agregar" class="btn btn-danger w-50 mt-2">
            <i class="bi bi-cart-plus"></i> Comprar
            </button></a>
            
        </form>
        </div>
      </div>
    <?php  }    ?>
    </section>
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