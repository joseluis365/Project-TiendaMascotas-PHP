<?php
session_start();
require_once("../../database/connection.php");
$db = new database;
$con = $db->conectar();
?>

<?php
if (isset($_POST["registrar"])) {

    $idproducto = $_POST['producto'];
    $mascota = $_POST['mascota'];
    $cantidad = $_POST['cantidad'];

    $sql = $con->prepare("SELECT * FROM producto WHERE id_producto = '$idproducto'");
    $sql->execute();
    $producto = $sql->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        echo '<script>alert("Producto no encontrado");</script>';
        echo '<script>window.location="registrar_venta.php"</script>';
    }

    $precio_unitario = $producto['precio'];
    $stock = $producto['stock'];

    if ($cantidad > $stock) {
        echo '<script>alert("No hay suficiente stock disponible");</script>';
        echo '<script>window.location="registrar_venta.php"</script>';
    }

    $total = $precio_unitario * $cantidad;

    $insert = $con -> prepare("INSERT INTO venta (id_producto, id_mascota, cantidad, precio_uni, total) 
                                    VALUES ('$idproducto', '$mascota', '$cantidad', '$precio_unitario', '$total')");
    $insert -> execute();

    $nuevo_stock = $stock - $cantidad;
    $update = $con -> prepare("UPDATE producto SET stock = '$nuevo_stock' WHERE id_producto = '$idproducto'");
    $update -> execute();

    echo '<script>alert("Venta registrada con éxito");</script>';
    echo '<script>window.location="ventas.php"</script>';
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
    <title>Registrar Venta</title>
</head>

<body>
    <header class="header">
        <div class="d-flex justify-content-between">
            <a href="ventas.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
            <h1 class="titulo-admin">Registrar Venta</h1>
            <form class="cerrar-sesion" method="POST">
            <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
            </form>
        </div>
    </header>
            <div class="form-usuario m-auto my-3">
            <form method="POST" name="form1" id="form1" autocomplete="off">

                <label class="form-label" for="producto"> Producto</label>
                <select class="form-select" name="producto" id="producto">
                <option value="">Seleccione un Producto</option>
                    <?php
                        $control = $con -> prepare (query: "SELECT * FROM producto WHERE stock > 0");
                        $control -> execute();

                        while ($p = $control->fetch(mode: PDO::FETCH_ASSOC))
                        {
                            echo "<option value=" . $p['id_producto'] . ">" . $p['nombre'] . "</option>";
                        }
                    ?>
                </select>

                <label class="form-label" for="mascota"> Mascota</label>
                <select class="form-select" name="mascota" id="mascota" required>
                <option value="">Seleccione una Mascota</option>
                    <?php
                    $control = $con -> prepare (query: " SELECT mascotas.id_mascota, mascotas.nombre AS mascota, mascotas.especie, usuario.nombre AS dueño
                        FROM mascotas 
                        INNER JOIN usuario ON mascotas.doc = usuario.doc");
                    $control -> execute();

                        while ($m = $control->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='" . $m['id_mascota'] . "'>" . $m['mascota'] . " (" . $m['especie'] . ") - Dueño: " . $m['dueño'] . "</option>";
                        }
                    ?>
                </select>

                <label class="form-label" for="cantidad"> Cantidad</label>
                <input class="form-control " type="number" name="cantidad" id="cantidad" placeholder="Cantidad del producto" min="1" required>

                <input class="btn btn-validar my-3" type="submit" name="registrar" id="registrar" value="Registrar">
                <br>
            </form>
    </div>
</body>

</html>