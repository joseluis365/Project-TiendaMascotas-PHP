<?php
session_start();
require_once("../database/connection.php");

$db = new database;
$con = $db-> conectar();

if (isset($_POST["cambiopass"])) {


    $contra = $_POST["contra"];
    $contra2 = $_POST["confirmcontra"];
    

    if (empty($contra) || empty($contra2)) {
        echo '<script>alert ("Existen campos vacios por favor completarlos");</script>';
    } else {
        $pass_encrip=password_hash($contra, PASSWORD_DEFAULT, array("pass"=>12));

        if(password_verify($contra2, $pass_encrip)) {
            $sql = $con -> prepare ("UPDATE usuario SET contrasena = :password WHERE doc = :doc");
            $sql -> bindParam(':password', $pass_encrip, PDO::FETCH_ASSOC);
            $sql -> bindParam(':doc', $_SESSION['user']);
            $sql -> execute();
            echo '<script>alert ("Cambio de contraseña exitoso :D");</script>';
            header("location: destruir_contra.php");
        } else {
            echo '<script>alert ("Los campos no coinciden");</script>';
        }
    }
    

}


?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../controller/image/patitas_felices_icono.png">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- CSS -->
    <link rel="stylesheet" href="../controller/css/styles.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">
    <title>Cambio Contraseña</title>
</head>

<body>
    <div class="">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="form-container">
            <img src="../controller/image/usuario.png" class="avatar" alt="Avatar Image">
            <h1>Cambiar Contraseña</h1>
            <form method="POST" name="form-contra" id="form-contra" autocomplete="off">
                <label class="form-label" for="contra">Nueva Contraseña</label>
                <input class="form-control input" type="text" name="contra" id="contra" placeholder="Ingrese la Nueva Contraseña" required>
                <label class="form-label" for="confirmcontra">Comfirmar Contraseña</label>
                <input class="form-control input" type="text" name="confirmcontra" id="confirmcontra" placeholder="Verifique la Contraseña" required>
                <input class="btn btn-validar my-3" type="submit" name="cambiopass" id="cambiopass" value="Cambiar">
                <br>
            </form>
        </div>
    </div>
    </div>
</body>

</html>