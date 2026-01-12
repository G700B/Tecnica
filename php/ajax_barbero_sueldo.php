<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'superadmin') {
    http_response_code(403);
    echo 'Acceso denegado';
    exit();
}

if(isset($_POST['id'], $_POST['sueldo'])){
    $id = (int)$_POST['id'];
    $sueldo = floatval(str_replace(',', '.', $_POST['sueldo']));

    $con->query("UPDATE barberos SET sueldo=$sueldo WHERE id=$id");
    echo 'ok';
}
?>
