<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
    $sql = $con ->query("SELECT * from producto ORDER BY id_producto ASC") ;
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
    <title>Inventario</title>
</head>
<body style="padding-bottom: 30px;">
    <header class="header">
        <div class="d-flex justify-content-between">
            <a href="index.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
            <h1 class="titulo-admin">Productos Registrados en el Inventario</h1>
            <form class="cerrar-sesion" method="POST">
            <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
            </form>
        </div>
    </header>
    <div class="">
        <div class="col-11 m-auto my-5 tabla ">
            <form action="" method="GET">
            <table class="table table-bordered ">
                <thead>
                    <tr class="">
                        <th class="col-1">ID_Producto</th>
                        <th class="col-3">Nombre</th>
                        <th class="col-3">Descripción</th>
                        <th>Precio</th>
                        <th class="col-2">Nombre de la imagen</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($resultado AS $fila){
                    ?>
                    <tr >
                        <td align="center"><?php echo $fila['id_producto']; ?></td>
                        <td align="center"><?php echo $fila['nombre']; ?></td>
                        <td align="center"><?php echo $fila['descripcion']; ?></td>
                        <td align="center"><?php echo $fila['precio']; ?></td>
                        <td align="center"><?php echo $fila['img']; ?></td>
                        <td align="center"><?php echo $fila['stock']; ?></td>
                        <td><a href="" onclick="window.open('update_producto.php?id=<?php echo $fila['id_producto'];?>','','width= 700,height=500, toolbar=NO'); 
                        void(null);"><button class="btn btn-warning mx-3">Editar/Eliminar</button></a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            </form>
        </div>
    </div>
    <div class="mx-5">
        <a href="crear_producto.php" class="nuevo-usu mx-3"><button class="btn btn-danger" name="nuevo">Nuevo Producto</button></a>
    </div>
</body>
</html>