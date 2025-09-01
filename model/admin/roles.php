<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
    $id = $_SESSION['rol'];
    $sql = $con ->query("SELECT * from rol ORDER BY id_rol ASC") ;
    $sql -> execute();
    $resultado = $sql -> fetchAll(PDO::FETCH_ASSOC); 
?>
<?php
if (isset($_POST['cerrar_sesion'])) {
    session_destroy();
    header("location:../../index.html");
} 
?>

<?php
if (isset($_POST['guardar'])) {
    $id = $_POST['id'];
    $rol = $_POST['rol'];
    if ($rol) {
        $sql = $con->prepare("SELECT * FROM rol WHERE id_rol = '$id' OR rol = '$rol' ");
        $sql->execute();
        $fila = $sql->fetch();
        if ($fila) {
            echo "<script>alert('El Rol o el ID ya existe, Por favor Intente uno Distinto');</script>";
        } 
        else {
            $sql = $con->prepare("INSERT INTO rol (id_rol, rol) VALUES ('$id', '$rol')");
            $sql->execute();
            echo "<script>alert('Rol registrado exitosamente');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../../controller/image/patitas_felices_icono.png">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- CSS -->
    <link rel="stylesheet" href="../../controller/css/style.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">
    <title>Roles</title>

        <link rel="stylesheet" href="../../controller/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <header class="header">
    <div class="d-flex justify-content-between ">
    <a href="index.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
    <h1 class="titulo-admin">Modulo de Roles</h1>
    <form class="cerrar-sesion" method="POST">
    <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
    </form>
    </div>
    </header>
    <div class="row">
        <div class="col-9 m-auto my-5 tabla ">
            <form action="#" method="GET">
            <table class="table table-bordered ">
                <thead>
                    <tr class="#">
                        <th class="col-3">ID ROL</th>
                        <th>ROL</th>
                        <th class="col-3">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($resultado AS $row){
                    ?>
                    <tr >
                        <td><?php echo $row['id_rol']; ?></td>
                        <td><?php echo $row['rol']; ?></td>
                        <td><a href="" onclick="window.open('update_rol.php?id=<?php echo $row['id_rol'];?>','','width= 700,height=500, toolbar=NO'); 
                        void(null);"><button class="btn btn-warning mx-3">Editar/Eliminar</button></a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            </form>
        </div>
    </div>
    <div class="mx-5">
        <form class="mx-5" action="#" method="post" autocomplete="off">
            <h2 class="subtitulo">Crear Rol</h2>
            <div class="input">
            <input class="form-control" type="text" name="id" id="id" placeholder="Ingrese el ID">
            </div>
            <div class="input">
            <input class="form-control" type="text" name="rol" id="rol" placeholder="Ingrese el nuevo Rol" required>
            </div>
            <button class="btn btn-danger" type="submit" name="guardar">Guardar</button>
        </form>
    </div>
</body>
</html>