<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db->conectar();
    $doc = $_SESSION['doc'];

    if (isset($_POST["registrar"]))
    {
        $dueño = $_POST['dueño'];
        $nombre = $_POST['nombre'];
        $especie = $_POST['especie'];
        $raza = $_POST['raza'];
        $edad = $_POST['edad'];

        $sql = $con -> prepare ( "SELECT * FROM mascotas WHERE nombre ='$nombre' AND id_especie ='$especie' AND doc = '$dueño'");
        $sql -> execute();
        $fila = $sql -> fetchALL( PDO::FETCH_ASSOC);
        if ($fila) {
            echo '<script>alert ("Mascota ya existe por favor ingresar datos diferentes");</script>';
            echo '<script>window.location="crear_mascota.php"</script>';
        }
        elseif ($dueño=="" || $nombre=="" || $especie=="" || $raza=="" || $edad=="")
        {
            echo '<script>alert ("Existen datos vacios");</script>';
            echo '<script>window.location="crear_mascota.php"</script>';
        }
        else 
        {

            $insertsql = $con->prepare(query: "INSERT INTO mascotas (doc, nombre, id_especie, id_raza, edad) 
            VALUES ('$dueño', '$nombre', '$especie', '$raza', '$edad')");
            $insertsql->execute();
            echo "<script>alert('Mascota registrada exitosamente');</script>";
            echo '<script>window.location="mascotas.php"</script>';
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
    <title>Registro Mascota</title>
</head>

<body>
    <header class="header">
        <div class="d-flex justify-content-between">
            <a href="inventario.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
            <h1 class="titulo-admin">Registrar Nueva Mascota</h1>
            <form class="cerrar-sesion" method="POST">
            <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
            </form>
        </div>
    </header>
            <div class="form-usuario m-auto my-3">
            <form method="POST" name="form-mascota" id="form-mascota" autocomplete="off">

                <label class="form-label" for="dueño"> Dueño</label>
                <select class="form-select" name="dueño" id="dueño" required>
                <option value="">Seleccione el dueño de la Mascota</option>
                    <?php
                    $control = $con -> prepare (query: " SELECT * FROM usuario ");
                    $control -> execute();

                        while ($u = $control->fetch(PDO::FETCH_ASSOC)) {
                            echo "<option value='" . $u['doc'] . "'>" . $u['nombre'] . " " . $u['apellido'] . "</option>";
                        }
                    ?>
                </select>

                <label class="form-label" for="nombre"> Nombre</label>
                <input class="form-control" type="text" name="nombre" id="nombre" placeholder="Nombre de la Mascota" required>

                <label class="form-label" for="especie"> Especie</label>
                <select class="idusu form-select" name="especie" id="especie" required>
                <option value="">Seleccione La Especie de la Mascota</option>
                    <?php
                        $control = $con -> prepare (query: "SELECT * FROM especie");
                        $control -> execute();

                        while ($r = $control->fetch(mode: PDO::FETCH_ASSOC))
                        {
                            echo "<option value=" . $r['id_especie'] . ">" . $r['especie'] . "</option>";
                        }
                    ?>
            </select>

                <label class="form-label" for="raza"> Raza</label>
                <select class="idusu form-select" name="raza" id="raza">
                </select>

                <label class="form-label" for="edad"> Edad</label>
                <input class="form-control" type="number" name="edad" id="edad" placeholder="Edad en años" required>


                <input class="btn btn-validar my-3" type="submit" name="registrar" id="registrar" value="Registrar">
                <br>
            </form>
    </div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        recargarLista();

        $('#especie').change(function(){
            recargarLista();
        });
    });

    function recargarLista(){
        $.ajax({
            type: "POST",
            url: "razas.php",
            data: "id_especie=" + $('#especie').val(),
            success: function(r){
                $('#raza').html(r)
            }
        });
    }
</script>
</body>

</html>