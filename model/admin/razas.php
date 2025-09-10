<?php
require_once("../../database/connection.php");
$db = new database;
$con = $db-> conectar();

if (isset($_POST['id_especie'])) {
    $id_especie = $_POST['id_especie'];

    $sql = $con->prepare("SELECT id_raza, nombre_raza FROM raza WHERE id_especie = $id_especie");
    $sql->execute();
    $razas = $sql->fetchAll(PDO::FETCH_ASSOC);
    echo "<option value='' disabled>Seleccione una raza</option>";
    foreach ($razas as $r) {
        echo "<option value='".$r['id_raza']."'>".$r['nombre_raza']."</option>";
    }
}
?>
