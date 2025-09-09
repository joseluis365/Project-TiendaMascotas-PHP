<?php
    session_start();
    require_once("../../database/connection.php");
    $db = new database;
    $con = $db->conectar();

$mysqli = new mysqli("localhost", "root", "", "tienda-mascotas","33065");

$por_pagina = 17;

if(isset($_GET['pagina'])){
    $pagina = $_GET['pagina'];
} else {
    $pagina = 1;
}

$empieza = ($pagina - 1) * $por_pagina;

$salida = "";

$query = "SELECT * FROM usuario INNER JOIN rol ON usuario.id_rol = rol.id_rol ORDER BY usuario.doc LIMIT $empieza, $por_pagina";

if(isset($_POST['consulta'])){
    $q = $mysqli -> real_escape_string($_POST['consulta']);
    $query = "SELECT * FROM usuario INNER JOIN rol ON usuario.id_rol = rol.id_rol WHERE usuario.nombre LIKE '%".$q."%' 
                OR usuario.apellido LIKE '%".$q."%' OR usuario.doc LIKE '%".$q."%' ORDER BY usuario.doc 
                LIMIT $empieza, $por_pagina";
}
$resul = $mysqli ->query($query);
if($resul ->num_rows > 0){
    $salida.="<br><br> <form  method='GET'>
            <table class='table table-bordered '>
                <thead>
                    <tr class='#'>
                        <th>Documento</th>
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th class='col-2'>Correo</th>
                        <th class='col-2'>Fecha de Nacimiento</th>
                        <th>ROL</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>";

    while($fila = $resul->fetch_assoc()){
        $salida.="<tr >
    <td align='center'>" . $fila['doc'] . "</td>
    <td align='center'>" . $fila['nombre'] . " " . $fila['apellido'] . "</td>
    <td align='center'>" . $fila['usuario']. "</td>
    <td align='center'>" . $fila['correo']. "</td>
    <td align='center'>" . $fila['fech_naci']. "</td>
    <td align='center'>" . $fila['rol']. "</td>
    <td><a href='' onclick=" . "window.open('update_usuario.php?doc=" . $fila['doc'] . " ','','width= 700,height=500, toolbar=NO'); 
                        void(null);" . "><button class='btn btn-warning mx-3'>Editar/Eliminar</button></a></td>
</tr>";
    }
    $salida.="</tbody></table>";
} else {
    $salida.="No hay datos";
}

echo $salida;
$mysqli->close();
?>


<?php     

$sql = $con -> prepare("SELECT COUNT(*) FROM usuario INNER JOIN rol ON usuario.id_rol = rol.id_rol");
$sql -> execute();
$resul = $sql -> fetchColumn();
$total_paginas = ceil($resul / $por_pagina);
if($total_paginas == 0){
    echo "<center>".'Lista Vacia'."</center>";
} else{
    echo "<center><a href='usuarios.php?pagina = 1'>" . "<i class='fa fa-arrow-left'><</i>" . "</a>";
    for ($i = 1; $i <= $total_paginas; $i++){
        echo "<a href='usuarios.php?pagina=" . $i . "'> " . $i . "</a>";
    }
    echo "<a href='usuarios.php?pagina=$total_paginas'>" . "<i class='fa fa-arrow-right'>></i>" . "</a></center>";
}

?>