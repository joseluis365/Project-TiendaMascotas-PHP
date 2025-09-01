<?php
require_once("../database/connection.php");
$db = new database;
$con = $db->conectar();
session_start();

if ($_POST["validar"]) {
    $usu = $_POST["usuario"]; 
    $contra = htmlentities(addslashes($_POST["contra"]));   
    $sql = $con ->prepare("SELECT * FROM usuario WHERE usuario = '$usu'") ;
    $sql -> execute();
    $fila = $sql -> fetch();

    if (password_verify($contra,$fila['contrasena'])){
        $_SESSION['doc'] = $fila ['doc'];
        $_SESSION['rol'] = $fila ['id_rol'];
        
        if ($_SESSION['rol']== 1) {
            header("location:../model/admin/index.php");
        }
        if ($_SESSION['rol']== 2) {
            header("location:../model/usuario/index.php");
        }
        if ($_SESSION['rol']== 3) {
        header("location:../model/funcionario/index.php");
        }

    }

    else{
        echo '<script> alert("usuario no encontrado")</script>' ;
        echo '<script>window.location="../inicio.html"</script>';
    }

}
else{

}

?>