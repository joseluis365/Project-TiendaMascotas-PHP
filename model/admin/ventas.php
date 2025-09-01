<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
    $sql = $con ->query("SELECT venta.id_venta, 
                                producto.nombre AS producto, 
                                mascotas.nombre AS mascota, 
                                venta.cantidad, 
                                producto.precio, 
                                venta.total, 
                                venta.fecha from venta INNER JOIN mascotas ON venta.id_mascota = mascotas.id_mascota 
                                INNER JOIN producto ON venta.id_producto = producto.id_producto ORDER BY id_venta ASC") ;
    $sql -> execute();
    $resultado = $sql -> fetchAll(PDO::FETCH_ASSOC); 
?>

<?php  
if(isset($_POST['eliminar']))
{
    $id = $_POST['id'];
    $insertsql = $con->prepare("DELETE FROM venta WHERE id_venta = '$id'");
    $insertsql ->execute();
    echo "<script>alert('Venta Eliminada');</script>";
    echo '<script>window.location="ventas.php"</script>';
}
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
    <title>Ventas</title>
</head>
<body style="padding-bottom: 30px;">
    <header class="header">
        <div class="d-flex justify-content-between">
            <a href="index.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
            <h1 class="titulo-admin">Ventas Realizadas</h1>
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
                        <th class="col-1">ID Venta</th>
                        <th class="col-3">Producto</th>
                        <th class="col-1">Mascota</th>
                        <th>Cantidad</th>
                        <th class="col-2">Precio Unitario</th>
                        <th>Total</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($resultado AS $fila){
                    ?>
                    <tr >
                        <td align="center"><?php echo $fila['id_venta']; ?></td>
                        <td align="center"><?php echo $fila['producto']; ?></td>
                        <td align="center"><?php echo $fila['mascota']; ?></td>
                        <td align="center"><?php echo $fila['cantidad']; ?></td>
                        <td align="center">$<?php echo number_format($fila['precio'], 0, ',', '.'); ?> COP</td>
                        <td align="center">$<?php echo number_format($fila['total'], 0, ',', '.'); ?> COP</td>
                        <td align="center"><?php echo $fila['fecha']; ?></td>
                        <td><form action="" method="POST">
                        <input type="hidden" name="id" id="id" value="<?php echo $fila['id_venta']   ?>">
                        <input class="btn btn-danger" name="eliminar" id="eliminar" type="submit" value="Eliminar">
                        </form></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            </form>
        </div>
    </div>
    <div class="mx-5">
        <a href="registrar_venta.php" class="nuevo-usu mx-3"><button class="btn btn-danger" name="nuevo">Registrar Venta</button></a>
    </div>
</body>
</html>