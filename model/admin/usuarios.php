<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db-> conectar();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="busqueda.js"></script>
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
    <title>Usuarios</title>
</head>
<body>
    <header class="header">
        <div class="d-flex justify-content-between">
            <a href="index.php"><img class="logo" src="../../controller/image/patitas_felices_logo.png" alt="Logo Empresa"></a>
            <h1 class="titulo-admin">Usuarios Registrados en el Sistema</h1>
            <form class="cerrar-sesion" method="POST">
            <button class="btn btn-light boton-cerrar" type="submit" name="cerrar_sesion">Cerrar Sesion</button>
            </form>
        </div>
    </header>
    <section>
        <div class="mx-5 d-block mt-5">
                <label class="ml-3 search" for="caja-busqueda">Buscar: </label>
                <input class="input-search" type="text" name="caja-busqueda" id="caja-busqueda" placeholder="Nombre o Documento">
        </div>
        <div class="col-11 m-auto tabla ">
        <div id="datos"> </div>
        </div>
    </section>
    <div class="mx-5">
        <a href="crear_usu.php" class="nuevo-usu mx-3"><button class="btn btn-danger" name="nuevo">Nuevo Usuario</button></a>
    </div>
</body>

<?php
if (isset($_POST['cerrar_sesion'])) {
    session_destroy();
    header("location:../../index.html");
} 
?>

