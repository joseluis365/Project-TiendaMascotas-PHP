<?php
    session_start();
    require_once("database/connection.php");
    $db = new database;
    $con = $db->conectar();


if(isset($_POST['validar'])){
    $codigo = $_POST['codigo'];



    if(empty($codigo)){
        echo "<script>alert('Existen Campos Vacios')</script>";
        exit();
    }


    if($codigo == $_SESSION['code']){
        header('location: model/cambiocontra.php');
    } else {
        echo "<script>alert('Codigo incorrecto')</script>";
    }
}




?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="controller/image/patitas_felices_icono.png">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- CSS -->
    <link rel="stylesheet" href="controller/css/styles.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">
    <title>Verificación de Email</title>
</head>
<body>
    <div class="">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="form-container">
            <img src="controller/image/usuario.png" class="avatar" alt="Avatar Image">
            <h1>Codigo de Verificación</h1>
            <form method="POST" name="form-email" id="form-email" autocomplete="off">
                <label class="form-label" for="email"><i class="bi bi-envelope-at"></i> Codigo</label>
                <input class="form-control input" type="number" name="codigo" id="codigo" placeholder="Ingrese el codigo de Verificación" required>
                <input class="btn btn-validar my-3" type="submit" name="validar" id="validar" value="Validar">
                <br>
            </form>
        </div>
    </div>
    </div>
</body>
</html>