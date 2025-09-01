<?php
    session_start();
    require_once("../database/connection.php");
    $db = new database;
    $con = $db-> conectar();

    if (isset($_POST['validar'])) {


    $doc = ($_POST['doc']);
    $email = ($_POST['email']);

    $sql = $con -> prepare ("SELECT * FROM usuario WHERE doc ='$doc' AND correo ='$email'");
        $sql -> execute();
        $fila = $sql -> fetch();
        if ($fila) {
            $_SESSION['doc'] = $fila['doc'];
            header("Location: cambiocontra.php");
        }
        else {
            echo '<script>alert ("DATOS INCORRECTOS");</script>';
            echo '<script>window.location="../confirm_email.html"</script>';
        }
}
?>