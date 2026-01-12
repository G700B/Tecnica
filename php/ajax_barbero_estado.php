<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'superadmin') {
    http_response_code(403);
    echo "Acceso denegado";
    exit();
}

if (isset($_POST['id'], $_POST['estado'], $_POST['motivo'])) {
    $id = intval($_POST['id']);
    $estado = ($_POST['estado'] == 1) ? 1 : 0; // Guardar 1 o 0
    $motivo = $con->real_escape_string($_POST['motivo']);

    $sql = "UPDATE barberos SET estado=$estado, motivo_estado='$motivo' WHERE id=$id";
    if ($con->query($sql)) {
        echo "ok";
    } else {
        http_response_code(500);
        echo "Error: " . $con->error;
    }
} else {
    http_response_code(400);
    echo "Faltan datos";
}
