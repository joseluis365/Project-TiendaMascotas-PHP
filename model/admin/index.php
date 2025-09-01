<?php
  session_start();
  require_once("../../database/connection.php");
  $db = new database;
  $con = $db-> conectar();
  $doc = $_SESSION['doc'];
  $sql = $con ->prepare("SELECT * from usuario inner join rol on usuario.id_rol = rol.id_rol where usuario.doc = $doc") ;
  $sql -> execute();
  $fila = $sql -> fetch(); 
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../controller/image/patitas_felices_icono.png">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- CSS -->
    <link rel="stylesheet" href="../../controller/css/style.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">
    <title>Administrador</title>
</head>
<body>
  <header class="header">
  <div class="d-flex justify-content-between">
    <img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa">
    <h1 class="titulo-admin">Bienvenido señor <?php echo$fila['nombre']; ?> su rol es <?php echo$fila['rol'];?></h1>
    <form class="cerrar-sesion" method="POST">
    <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
    </form>
    </div>
  </header>
  <div class="d-flex justify-content-evenly m-5 flex-wrap">
    <div class="imagen">
    <a href="roles.php" class="texto2"><img src="../../controller/image/roles.png" alt="imgen de roles"><span><p>Roles</p></span></a>
    </div>
    <div class="imagen">
    <a href="usuarios.php" class="texto2"><img src="../../controller/image/usuarios.png" alt="imgen de usuarios"><span><p>Usuarios</p></span></a>
    </div>
    <div class="imagen">
    <a href="inventario.php" class="texto2"><img src="../../controller/image/inventario.png" alt="imgen de roles"><span><p>Inventario</p></span></a>
    </div>
    <div class="imagen">
    <a href="mascotas.php" class="texto2"><img src="../../controller/image/icono_mascotas.png" alt="imgen de mascotas"><span><p>Mascotas</p></span></a>
    </div>
    <div class="imagen">
    <a href="ventas.php" class="texto2"><img src="../../controller/image/icono_ventas.png" alt="imgen de ventas"><span><p>Ventas</p></span></a>
    </div>
  </div>

    
</body>
</html>