<?php
session_start();
require_once("../../database/connection.php");
$db = new database;
$con = $db->conectar();
$idproducto = $_GET['id'];
$doc = $_SESSION['doc'];
$sql = $con->prepare("SELECT * FROM producto WHERE id_producto = '$idproducto'");
$sql->execute();
$producto = $sql->fetch();
?>

<?php
if (isset($_POST["registrar"])) {

    $mascota = $_POST['mascota'];
    $cantidad = $_POST['cantidad'];


    $precio_unitario = $producto['precio'];
    $stock = $producto['stock'];

    if ($cantidad > $stock) {
        echo '<script>alert("No hay suficiente stock disponible");</script>';
        echo '<script>window.location="compra_producto.php"</script>';
    }

    $total = $precio_unitario * $cantidad;

    $insert = $con -> prepare("INSERT INTO venta (id_producto, id_mascota, cantidad, precio_uni, total) 
                                    VALUES ('$idproducto', '$mascota', '$cantidad', '$precio_unitario', '$total')");
    $insert -> execute();

    $nuevo_stock = $stock - $cantidad;
    $update = $con -> prepare("UPDATE producto SET stock = '$nuevo_stock' WHERE id_producto = '$idproducto'");
    $update -> execute();

    echo '<script>alert("Venta registrada con éxito");</script>';
    echo '<script>window.close()</script>';
}
?>
<!DOCTYPE html>
<html>
<head>
    <script>
        function centrar() {
            iz=(screen.width-document.body.clientWidth) / 2;
            de=(screen.height-document.body.clientHeight) / 2;
            moveTo(iz,de);
        }
    </script>
    <meta charset="utf-8">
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

<body onload="centrar();">
<h1 class="titulo-admin">Comprar Producto</h1>
            <div class="form-usuario m-auto my-3">
            <form method="POST" name="form-compra" id="form-compra" autocomplete="off">

                <label class="form-label" for="producto"> Producto</label>
                <input class="form-control " type="text" name="producto" id="producto" value="<?php echo $producto['nombre'];  ?>" readonly>
                <input type="hidden" name="idproducto" value="<?php echo $idproducto; ?>">

                <label class="form-label" for="mascota"> Mascota</label>
                <select class="form-select" name="mascota" id="mascota" required>
                <option value="">Seleccione una Mascota</option>
                    <?php
                    $control = $con -> prepare (query: "SELECT m.id_mascota, m.nombre, e.especie, r.nombre_raza FROM mascotas AS m 
                                INNER JOIN especie AS e ON e.id_especie = m.id_especie
                                INNER JOIN raza AS r ON r.id_raza = m.id_raza WHERE doc = $doc");
                    $control -> execute();

                        while ($m = $control->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value=' ".$m['id_mascota']." '>".$m['nombre']. " (" . $m['especie'] . " - " . $m['nombre_raza'] .")" ."</option>";
                        }
                    ?>
                </select>

                <label class="form-label" for="cantidad"> Cantidad</label>
                <input class="form-control " type="number" name="cantidad" id="cantidad" placeholder="Cantidad del producto" min="1" max="<?php echo $producto['stock']; ?>" required>

                <input class="btn btn-validar my-3" type="submit" name="registrar" id="registrar" value="Registrar">
                <br>
            </form>
    </div>
</body>

</html>