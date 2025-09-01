<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db->conectar();
?>

<?php
    if (isset($_POST["registrar"]))
    {
        $nombre= $_POST['nombre'];
        $des= $_POST['descripcion'];
        $precio= $_POST['precio'];
        $img= $_POST['img'];
        $stock= $_POST['stock'];

        $sql = $con -> prepare ( "SELECT * FROM producto WHERE nombre ='$nombre'");
        $sql -> execute();
        $fila = $sql -> fetchALL( PDO::FETCH_ASSOC);
        if ($fila) {
            echo '<script>alert ("El Producto ya se encuentra Registrado, por favor ingrese uno distinto");</script>';
            echo '<script>window.location="crear_producto.php"</script>';
        }
        elseif ($nombre=="" || $des=="" || $precio=="" || $img=="" || $stock=="")
        {
            echo '<script>alert ("Existen datos vacios");</script>';
            echo '<script>window.location="crear_producto.php"</script>';
        }
        else 
        {
            $insertsql = $con->prepare(query: "INSERT INTO producto (nombre, descripcion, precio, img, stock) 
            VALUES ('$nombre', '$des', '$precio', '$img', '$stock')");
            $insertsql->execute();
            echo "<script>alert('Producto registrado exitosamente');</script>";
            echo '<script>window.location="inventario.php"</script>';
        }
    }



?>
<!DOCTYPE html>
<html>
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
    <title>Registro Producto</title>
</head>

<body>
    <header class="header">
        <div class="d-flex justify-content-between">
            <a href="inventario.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
            <h1 class="titulo-admin">Registrar Nuevo Producto</h1>
            <form class="cerrar-sesion" method="POST">
            <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
            </form>
        </div>
    </header>
            <div class="form-usuario m-auto my-3">
            <form method="POST" name="form1" id="form1" autocomplete="off">

                <label class="form-label" for="nombre"> Nombre</label>
                <input class="form-control" type="text" name="nombre" id="nombre" placeholder="Nombre del producto" required>

                <label class="form-label" for="descripcion"> Descripción</label>
                <textarea class="form-control" name="descripcion" id="descripcion" placeholder="Descripción breve del producto" required></textarea>

                <label class="form-label" for="precio"> Precio</label>
                <input class="form-control " type="number" name="precio" id="precio" placeholder="1000.00" required>

                <label class="form-label" for="img"> Nombre de la Imagen</label>
                <input class="form-control " type="text" name="img" id="img" placeholder="imagen.png" required>

                <label class="form-label" for="stock"> Stock</label>
                <input class="form-control " type="number" name="stock" id="stock" placeholder="cantidad de existencias del producto" required>

                <input class="btn btn-validar my-3" type="submit" name="registrar" id="registrar" value="Registrar">
                <br>
            </form>
    </div>
</body>

</html>