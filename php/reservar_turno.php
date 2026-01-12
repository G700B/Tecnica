<?php
session_start();
include 'conexion.php';
require '../vendor/autoload.php'; // Incluye el autoloader de Composer

require '../includes/mail2.php'; // Incluye la función de envío de mail

// Verifica si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Habilitar la visualización de errores de PHP
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Obtener datos del formulario
$usuario_id    = $_SESSION['usuario_id'];
$fecha         = $_POST['fecha_turno'] ?? null;
$hora          = $_POST['hora_turno'] ?? null;
$servicio_id   = $_POST['servicio'] ?? null;
$descripcion   = trim($_POST['descripcion'] ?? '');
$barbero_id    = $_POST['barbero'] ?? null;
$whatsapp      = isset($_POST['whatsapp_confirm']) ? 1 : 0; // 1 si el checkbox está marcado, 0 si no
$metodo_pago_id= $_POST['metodo_pago'] ?? null;
$senia         = isset($_POST['sena']) ? floatval($_POST['sena']) : 0;

// Nuevos campos para servicio extra
$fecha_turno_2 = !empty($_POST['fecha_turno_2']) ? $_POST['fecha_turno_2'] : null;
$hora_turno_2  = !empty($_POST['hora_turno2']) ? $_POST['hora_turno2'] : null;
$servicio_2_id = !empty($_POST['servicio_2']) ? intval($_POST['servicio_2']) : null;

// Asegurar que barbero sea null si se elige la opción "Cualquiera"
$barbero_id = $barbero_id === '' ? null : $barbero_id;

// Validación de campos obligatorios
if (!$fecha || !$hora || !$servicio_id || empty($descripcion) || !$metodo_pago_id) {
    echo "Faltan datos obligatorios. Por favor, completa todos los campos del formulario.";
    exit();
}

// Si el método de pago no es efectivo (ID 1), debe ingresar seña
if ($metodo_pago_id != 1 && $senia <= 0) {
    echo "Debe ingresar una seña válida para este método de pago.";
    exit();
}

// Obtener nombre y precio del servicio principal
$consulta_servicio = $con->prepare("SELECT nombre, precio FROM servicios WHERE id = ?");
$consulta_servicio->bind_param("i", $servicio_id);
$consulta_servicio->execute();
$resultado_servicio = $consulta_servicio->get_result();

if ($resultado_servicio->num_rows === 0) {
    echo "Servicio inválido.";
    exit();
}
$datos_servicio = $resultado_servicio->fetch_assoc();
$nombre_servicio = $datos_servicio['nombre'];
$precio_servicio = $datos_servicio['precio'];
$consulta_servicio->close();

// Obtener nombre del servicio extra si existe
$nombre_servicio_2 = null;
$precio_servicio_2 = 0;
if ($servicio_2_id) {
    $consulta_servicio_2 = $con->prepare("SELECT nombre, precio FROM servicios_extra WHERE id = ?");
    $consulta_servicio_2->bind_param("i", $servicio_2_id);
    $consulta_servicio_2->execute();
    $resultado_servicio_2 = $consulta_servicio_2->get_result();
    if ($resultado_servicio_2->num_rows > 0) {
        $datos_servicio_2 = $resultado_servicio_2->fetch_assoc();
        $nombre_servicio_2 = $datos_servicio_2['nombre'];
        $precio_servicio_2 = $datos_servicio_2['precio'];
    }
    $consulta_servicio_2->close();
}

// Obtener nombre del barbero
$nombre_barbero = 'Cualquiera';
if ($barbero_id) {
    $consulta_barbero = $con->prepare("SELECT nombre FROM barberos WHERE id = ?");
    $consulta_barbero->bind_param("i", $barbero_id);
    $consulta_barbero->execute();
    $resultado_barbero = $consulta_barbero->get_result();
    if ($resultado_barbero->num_rows > 0) {
        $nombre_barbero = $resultado_barbero->fetch_assoc()['nombre'];
    }
    $consulta_barbero->close();
}

// Obtener nombre del método de pago
$consulta_metodo = $con->prepare("SELECT nombre FROM metodos_pago WHERE id = ?");
$consulta_metodo->bind_param("i", $metodo_pago_id);
$consulta_metodo->execute();
$resultado_metodo = $consulta_metodo->get_result();
$nombre_metodo = $resultado_metodo->fetch_assoc()['nombre'];
$consulta_metodo->close();

// Insertar el turno en la base de datos
$stmt = $con->prepare("INSERT INTO turnos 
    (usuario_id, fecha, hora, servicio, descripcion, barbero, whatsapp, metodo_pago, precio, senia, fecha_turno_2, hora_turno_2, servicio_2)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if ($stmt === false) {
    die("Error en la preparación de la consulta: " . $con->error);
}

$stmt->bind_param(
    "isssisidddssi",
    $usuario_id,
    $fecha,
    $hora,
    $servicio_id,
    $descripcion,
    $barbero_id,
    $whatsapp,
    $metodo_pago_id,
    $precio_servicio,
    $senia,
    $fecha_turno_2,
    $hora_turno_2,
    $servicio_2_id
);

if ($stmt->execute()) {
    // Si el usuario quiere confirmación por WhatsApp, envía el correo
    if ($whatsapp) {
        // Obtener datos del usuario
        $consulta_usuario = $con->prepare("SELECT email, nombre FROM usuarios WHERE id = ?");
        $consulta_usuario->bind_param("i", $usuario_id);
        $consulta_usuario->execute();
        $resultado_usuario = $consulta_usuario->get_result();
        $datos_usuario = $resultado_usuario->fetch_assoc();
        $email_usuario = $datos_usuario['email'];
        $nombre_usuario = $datos_usuario['nombre'];
        $consulta_usuario->close();

        // Llamar a la función para enviar el correo con los detalles
        enviarMailConfirmacion(
            $email_usuario,
            $nombre_usuario,
            $fecha,
            $hora,
            $nombre_servicio,
            $precio_servicio,
            $descripcion,
            $nombre_barbero,
            $nombre_metodo,
            $senia,
            $fecha_turno_2,
            $hora_turno_2,
            $nombre_servicio_2,
            $precio_servicio_2
        );
    }
    
    // Obtener el ID del turno recién insertado
    $turno_id = $stmt->insert_id;

    echo "<script>
       
        window.location.href = 'index2.php';
      </script>";
    exit();
} else {
    echo "Error al guardar el turno: " . $stmt->error;
}

$stmt->close();
$con->close();
?>