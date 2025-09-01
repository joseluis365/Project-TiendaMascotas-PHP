<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
    $rol = $_SESSION['rol'];
    $id = $_GET['id'];
    $sql = $con ->prepare("SELECT * from rol WHERE id_rol = '$id'") ;
    $sql -> execute();
    $resultado = $sql -> fetch(); 
?>

<?php
if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $rol = $_POST['rol'];
    $insertsql = $con->prepare("UPDATE rol SET rol = '$rol' WHERE
    id_rol = '".$_GET['id']."'");
    $insertsql ->execute();
    echo "<script>alert('Rol Actualizado');</script>";
    echo '<script>window.close()</script>';
}
elseif(isset($_POST['eliminar']))
{
    $insertsql = $con->prepare("DELETE FROM rol WHERE id_rol = '".$_GET['id']."'");
    $insertsql ->execute();
    echo "<script>alert('Rol eliminado');</script>";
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
    <title>Editar ROL</title>
    <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    
</head>

<body onload="centrar();">
    <h1 class="mx-3">Rol</h1>
    <div class="mx-3">
        <table>
        <form method="POST" name="form" id="form" autocomplete="off">
            <tr>
                <td>ID</td>
                <td><input class="form-control" type="number" name="id" id="id" value="<?php echo $resultado['id_rol'];  ?>" readonly></td>
            </tr>
            <tr>
                <td>Nombre Rol</td>
                <td><input class="form-control" type="text" name="rol" id="rol" value="<?php echo $resultado['rol'];  ?>"></td>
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