<?php
require_once("../../database/connection.php");
$db = new database;
$con = $db-> conectar();

if (isset($_POST['doc'])) {
    $doc = $_POST['doc'];

    $sql = $con->prepare("SELECT m.id_mascota, m.nombre, e.especie, r.nombre_raza FROM mascotas AS m 
                                INNER JOIN especie AS e ON e.id_especie = m.id_especie
                                INNER JOIN raza AS r ON r.id_raza = m.id_raza WHERE doc = $doc");
    $sql->execute();
    $mascotas = $sql->fetchAll(PDO::FETCH_ASSOC);
    foreach ($mascotas as $m) {
        echo "<option value=' ".$m['id_mascota']." '>".$m['nombre']. " (" . $m['especie'] . " - " . $m['nombre_raza'] .")" ."</option>";
    }
}
?>