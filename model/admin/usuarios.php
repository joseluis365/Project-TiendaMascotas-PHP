<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
    $sql = $con ->query("SELECT * from usuario INNER JOIN rol ON usuario.id_rol = rol.id_rol ORDER BY doc ASC") ;
    $sql -> execute();
    $resultado = $sql -> fetchAll(PDO::FETCH_ASSOC); 
?>
<?php
if (isset($_POST['cerrar_sesion'])) {
    session_destroy();
    header("location:../../index.html");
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
    <title>Usuarios</title>
</head>
<body>
    <header class="header">
        <div class="d-flex justify-content-between">
            <a href="index.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
            <h1 class="titulo-admin">Usuarios Registrados en el Sistema</h1>
            <form class="cerrar-sesion" method="POST">
            <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
            </form>
        </div>
    </header>
    <div class="row">
        <div class="col-11 m-auto my-5 tabla ">
            <form action="" method="GET">
            <table class="table table-bordered ">
                <thead>
                    <tr class="#">
                        <th>Documento</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Usuario</th>
                        <th>Correo</th>
                        <th>Fecha de Nacimiento</th>
                        <th>ROL</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($resultado AS $fila){
                    ?>
                    <tr >
                        <td align="center"><?php echo $fila['doc']; ?></td>
                        <td align="center"><?php echo $fila['nombre']; ?></td>
                        <td align="center"><?php echo $fila['apellido']; ?></td>
                        <td align="center"><?php echo $fila['usuario']; ?></td>
                        <td align="center"><?php echo $fila['correo']; ?></td>
                        <td align="center"><?php echo $fila['fech_naci']; ?></td>
                        <td align="center"><?php echo $fila['rol']; ?></td>
                        <td><a href="" onclick="window.open('update_usuario.php?doc=<?php echo $fila['doc'];?>','','width= 700,height=500, toolbar=NO'); 
                        void(null);"><button class="btn btn-warning mx-3">Editar/Eliminar</button></a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            </form>
        </div>
    </div>
    <div class="mx-5">
        <a href="crear_usu.php" class="nuevo-usu mx-3"><button class="btn btn-danger" name="nuevo">Nuevo Usuario</button></a>
    </div>
</body>
</html>
