<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db->conectar();
?>

<?php
    if (isset($_POST["validar"]))
    {
        $cedula= $_POST['documento'];
        $nombre= $_POST['nombre'];
        $apellido= $_POST['apellido'];
        $usu= $_POST['usuario'];
        $email= $_POST['correo'];
        $fecha= $_POST['fecha'];
        $clave= $_POST['contra'];
        $idusu= $_POST['id_usu'];


        $sql = $con -> prepare ( "SELECT * FROM usuario WHERE doc ='$cedula' or usuario ='$usuario'");
        $sql -> execute();
        $fila = $sql -> fetchALL( PDO::FETCH_ASSOC);
        if ($fila) {
            echo '<script>alert ("DOCUMENTO O USUARIO YA EXISTEN //INTENTE UNO DISTINTO//");</script>';
            echo '<script>window.location="crear_usu.php"</script>';
        }
        elseif ($cedula=="" || $nombre=="" || $apellido=="" || $usu=="" || $email=="" || $fecha=="" || $clave=="" || $idusu=="")
        {
            echo '<script>alert ("Existen datos vacios");</script>';
            echo '<script>window.location="crear_usu.php"</script>';
        }
        else 
        {
            $PASS_ENCRIP=password_hash($clave,PASSWORD_DEFAULT,array("pass"=>12));

            $insertsql = $con->prepare(query: "INSERT INTO usuario (doc, nombre, apellido, usuario, correo, fech_naci, contrasena, id_rol) 
            VALUES ('$cedula', '$nombre', '$apellido', '$usu', '$email', '$fecha', '$PASS_ENCRIP', '$idusu')");
            $insertsql->execute();
            echo "<script>alert('usuario registrado exitosamente');</script>";
            echo '<script>window.location="usuarios.php"</script>';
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
    <title>Registro Usuario</title>
</head>

<body>
    <header class="header">
        <div class="d-flex justify-content-between">
            <a href="usuarios.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
            <h1 class="titulo-admin">Registro de Usuario</h1>
            <form class="cerrar-sesion" method="POST">
            <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
            </form>
        </div>
    </header>
            <div class="form-usuario m-auto my-3">
            <form method="POST" name="form1" id="form1" autocomplete="off">
                <label class="form-label" for="documento"><i class="bi bi-person-vcard"></i> Documento</label>
                <input class="form-control" type="number" name="documento" id="documento" placeholder="No. Documento" required>
                <label class="form-label" for="nombre"><i class="bi bi-person-fill"></i> Nombre</label>
                <input class="form-control" type="text" name="nombre" id="nombre" placeholder="Nombre" required>
                <label class="form-label" for="apellido"><i class="bi bi-person-fill"></i> Apellido</label>
                <input class="form-control" type="text" name="apellido" id="apellido" placeholder="Apellido" required>
                <label class="form-label" for="usuario"><i class="bi bi-person-lines-fill"></i> Usuario</label>
                <input class="form-control " type="text" name="usuario" id="usuario" placeholder="Usuario" required>
                <label class="form-label" for="correo"><i class="bi bi-envelope-at"></i> Correo</label>
                <input class="form-control " type="email" name="correo" id="correo" placeholder="Correo Electronico" required>
                <label class="form-label" for="fecha"><i class="bi bi-calendar-event"></i> Fecha de Nacimiento</label>
                <input class="form-control " type="text" pattern="\d{4}/\d{2}/\d{2}" placeholder="YYYY/MM/DD" name="fecha" id="fecha" required>
                <label class="form-label" for="contra"><i class="bi bi-key-fill"></i> Contraseña</label>
                <input class="form-control " type="password" name="contra" id="contra" placeholder="Digite una Contraseña" required>
                <label class="form-label" for="id_usu"><i class="bi bi-people-fill"></i> Rol</label>
                <select class="form-select idusu" name="id_usu" id="id_usu">
                <option value="">Seleccione un Rol</option>
                    <?php
                        $control = $con -> prepare (query: "SELECT * FROM rol");
                        $control -> execute();

                        while ($tp = $control->fetch(mode: PDO::FETCH_ASSOC))
                        {
                            echo "<option value=" . $tp['id_rol'] . ">" . $tp['rol'] . "</option>";
                        }
                    ?>
            </select>
                <input class="btn btn-validar my-3" type="submit" name="validar" id="validar" value="Registrar">
                <br>
            </form>
    </div>
</body>

</html>