<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
    $id = $_GET['id'];
    $sql = $con ->prepare("SELECT * from producto WHERE id_producto = '$id'") ;
    $sql -> execute();
    $resultado = $sql -> fetch(); 
?>

<?php
if(isset($_POST['update']))
{
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $img = $_POST['img'];
    $stock = $_POST['stock'];
    $insertsql = $con->prepare("UPDATE producto SET nombre = '$nombre', descripcion = '$descripcion', precio = '$precio', img = '$img', stock = '$stock' WHERE id_producto = '".$_GET['id']."'");
    $insertsql ->execute();
    echo "<script>alert('Producto Actualizado');</script>";
    echo '<script>window.close()</script>';
}
elseif(isset($_POST['eliminar']))
{
    $insertsql = $con->prepare("DELETE FROM producto WHERE id_producto = '".$_GET['id']."'");
    $insertsql ->execute();
    echo "<script>alert('Producto eliminado');</script>";
    echo '<script>window.close()</script>';
}
?>

<!DOCTYPE html>
<html>
    <script>
        function centrar() {
            iz=(screen.width-document.body.clientWidth) / 2;
            de=(screen.height-document.body.clientHeight) / 2;
            moveTo(iz,de);
        }
    </script>
<head>
    <meta charset="utf-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    
</head>

<body onload="centrar();">
    <h1 class=" mx-3">Datos del Producto</h1>
    <div class="mx-3">
        <table>
        <form method="POST" name="form-producto" id="form-producto" autocomplete="off">
            <tr>
                <td>ID</td>
                <td class="col-10"><input class="form-control input" type="number" name="id" id="id" value="<?php echo $resultado['id_producto'];  ?>" readonly></td>
            </tr>
            <tr>
                <td>Nombre</td>
                <td><input class="form-control" type="text" name="nombre" id="nombre" placeholder="Nombre del producto" value="<?php echo $resultado['nombre'];  ?>" required></td>
            </tr>
            <tr>
                <td>Descripción</td>
                <td><textarea class="form-control input" rows="5" name="descripcion" id="descripcion" placeholder="Descripción breve del producto"  required><?php echo $resultado['descripcion'];  ?></textarea></td>
            </tr>
            <tr>
                <td>Precio</td>
                <td><input class="form-control " type="number" name="precio" id="precio" placeholder="1000.00" value="<?php echo $resultado['precio'];  ?>" required></td>
            </tr>
            <tr>
                <td>Nombre de la Imagen</td>
                <td><input class="form-control " type="text" name="img" id="img" placeholder="imagen.png" value="<?php echo $resultado['img'];  ?>" required></td>
            </tr>
            <tr>
                <td>Nombre Rol</td>
                <td><input class="form-control " type="number" name="stock" id="stock" placeholder="cantidad de existencias del producto" value="<?php echo $resultado['stock'];  ?>" required></td>
            </tr>
            <tr>
                <td><input class="btn btn-danger my-3 mx-1" type="submit" name="update" id="update" value="Actualizar Datos"></td>
                <td><input class="btn btn-danger my-3" type="submit" name="eliminar" id="eliminar" value="Eliminar"></td>
            </tr>
        </form>
        </table>
    </div>
</body>

</html>