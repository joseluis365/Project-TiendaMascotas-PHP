<?php  

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'controller/PHPMailer/Exception.php';
require 'controller/PHPMailer/PHPMailer.php';
require 'controller/PHPMailer/SMTP.php';


session_start();
require_once("database/connection.php");
$db = new database;
$con = $db->conectar();



if (isset($_POST['enviar'])) {
    $email = $_POST["email"];

    if (empty($email)) {
        echo "<script>alert('Por favor ingrese una dirección de correo electronico')</script>";
        die();
    }

    $Cemail = $con->prepare("SELECT correo FROM usuario WHERE correo = '$email'");
    $Cemail->execute();
    $Cenviar = $Cemail->fetchColumn();

    $user = $con->prepare("SELECT * FROM usuario WHERE correo = '$email'");
    $user->execute();

    $usuario = $user->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Generamos un número aleatorio
        $numero_aleatorio = rand(100000, 999999);

        $_SESSION['user'] = $usuario['doc'];
        $_SESSION['code'] = $numero_aleatorio;

        if ($Cenviar) {
            $mail = new PHPMailer(true);

            try {
                // Configuración del servidor
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'emailsphp80@gmail.com';
                $mail->Password   = 'sfrc npks yiof rgro'; // Aquí iría la contraseña real
                $mail->Port       = 587;

                // Remitente y destinatario
                $mail->setFrom('emailsphp80@gmail.com', 'Patitas Felices');
                $mail->addAddress($Cenviar);

                // Contenido
                $mail->isHTML(true);
                $mail->Subject = "Patitas Felices - Reestablecer Clave";
                $mail->Body    = "Su código para restablecer contraseña es: " . $_SESSION['code'];
                $mail->AltBody = 'Su código para restablecer contraseña.';

                $mail->send();
                header("location: verify_code.php");
            } catch (Exception $e) {
                echo "No se pudo enviar el mensaje. Error: {$mail->ErrorInfo}";
            }
        }
    } else {
        echo "<script>alert('Correo no encontrado')</script>";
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
    <title>Validar Email</title>
</head>
<body>
    <div class="">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="form-container">
            <img src="controller/image/usuario.png" class="avatar" alt="Avatar Image">
            <h1>Validar Correo</h1>
            <form method="POST" name="form-email" id="form-email" >
                <label class="form-label" for="email"><i class="bi bi-envelope-at"></i> Correo Electronico</label>
                <input class="form-control input" type="email" name="email" id="email" placeholder="Ingrese su Correo Electronico" required>
                <input class="btn btn-validar my-3" type="submit" name="enviar" id="enviar" value="Enviar Codigo">
                <br>
            </form>
        </div>
    </div>
    </div>
</body>
</html>