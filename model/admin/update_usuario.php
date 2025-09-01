<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
    $doc = $_GET['doc'];
    $sql = $con ->prepare("SELECT * from usuario INNER JOIN rol ON usuario.id_rol = rol.id_rol WHERE doc = '$doc'") ;
    $sql -> execute();
    $resultado = $sql -> fetch(); 
?>

<?php
if(isset($_POST['update']))
{
    $doc= $_POST['documento'];
    $nombre= $_POST['nombre'];
    $apellido= $_POST['apellido'];
    $usu= $_POST['usuario'];
    $email= $_POST['correo'];
    $fecha= $_POST['fecha'];
    $clave= $_POST['pass'];
    $idrol= $_POST['id_rol'];
    $pass_encrip=password_hash($clave, PASSWORD_DEFAULT, array("pass"=>12));
    $insertsql = $con->prepare("UPDATE usuario SET nombre = '$nombre', apellido = '$apellido', usuario = '$usu', correo = '$email', fech_naci = '$fecha', contrasena = '$pass_encrip', id_rol = '$idrol' WHERE doc = '".$_GET['doc']."'");
    $insertsql ->execute();
    echo "<script>alert('usuario actualizado');</script>";
    echo '<script>window.close()</script>';
}
elseif(isset($_POST['eliminar']))
{
    $insertsql = $con->prepare("DELETE FROM usuario WHERE doc = '".$_GET['doc']."'");
    $insertsql ->execute();
    echo "<script>alert('Usuario eliminado');</script>";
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
    <h1 class=" mx-3">Datos del Usuario</h1>
    <div class="mx-3">
        <table>
        <form method="POST" name="form-usuario" id="form-usuario" autocomplete="off">
            <tr>
                <td>Documento</td>
                <td><input class="form-control" type="number" name="documento" id="documento" value="<?php echo $resultado['doc'];  ?>" readonly></td>
            </tr>
            <tr>
                <td>Nombre</td>
                <td><input class="form-control" type="text" name="nombre" id="nombre" value="<?php echo $resultado['nombre'];  ?>" required></td>
            </tr>
            <tr>
                <td>Apellido</td>
                <td><input class="form-control" type="text" name="apellido" id="apellido" value="<?php echo $resultado['apellido'];  ?>" required></td>
            </tr>
            <tr>
                <td>Usuario</td>
                <td><input class="form-control" type="text" name="usuario" id="usuario" value="<?php echo $resultado['usuario'];  ?>" required></td>
            </tr>
            <tr>
                <td>Correo</td>
                <td><input class="form-control" type="email" name="correo" id="correo" value="<?php echo $resultado['correo'];  ?>" required></td>
            </tr>
            <tr>
                <td>Fecha de Nacimiento</td>
                <td><input class="form-control " type="text" pattern="\d{4}-\d{2}-\d{2}" placeholder="YYYY-MM-DD" name="fecha" id="fecha" value="<?php echo $resultado['fech_naci'];  ?>" required></td>
            </tr>
            <tr>
                <td>Contraseña</td>
                <td><input class="form-control" type="password" name="pass" id="pass" value="<?php echo $resultado['contrasena'];  ?>" required></td>
            </tr>
            <tr>
                <td>Rol</td>
                <td><select class="idusu form-select" name="id_rol" id="id_rol">
                <option value="<?php echo $resultado['id_rol'];  ?>"><?php echo $resultado['rol'];  ?></option>
                    <?php
                        $control = $con -> prepare (query: "SELECT * FROM rol");
                        $control -> execute();

                        while ($r = $control->fetch(mode: PDO::FETCH_ASSOC))
                        {
                            echo "<option value=" . $r['id_rol'] . ">" . $r['rol'] . "</option>";
                        }
                    ?>
            </select></td>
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