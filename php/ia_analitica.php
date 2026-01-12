<?php
// Incluye el autoloader de Composer.
require '../vendor/autoload.php';
// Incluye tu archivo de conexión a la base de datos.
// Asegúrate de que este archivo exista y tenga la conexión $con.
include("conexion.php");

use GeminiAPI\Client;
use GeminiAPI\Requests\GenerateContentRequest;
use GeminiAPI\Resources\Content;
use GeminiAPI\Enums\Role;
use GeminiAPI\Resources\Parts\TextPart;

// Carga las variables de entorno para la clave API
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
$apiKey = $_ENV['GOOGLE_API_KEY'];

$client = new Client($apiKey);

// Recupera la pregunta del formulario
$consulta = isset($_POST['consultaIA']) ? trim($_POST['consultaIA']) : "Dame una respuesta breve.";
$consulta_lower = strtolower($consulta);

// Variable para el prompt que se enviará a la IA
$prompt_ia = "";

// Lógica para detectar la intención de la consulta y obtener los datos de la BD
if (stripos($consulta_lower, 'ingresos totales') !== false || stripos($consulta_lower, 'cuánto dinero') !== false) {
    // Caso 1: Consulta sobre ingresos totales
    
    // Consulta para ventas de productos
    $sql_ventas = "SELECT SUM(total) AS total_ventas FROM ventas";
    $result_ventas = $con->query($sql_ventas);
    $row_ventas = $result_ventas->fetch_assoc();
    $total_ventas = $row_ventas['total_ventas'] ? $row_ventas['total_ventas'] : 0;

    // Consulta para ingresos por turnos (solo los activos)
    $sql_turnos = "SELECT SUM(precio) AS total_turnos FROM turnos WHERE estado = 'activo'";
    $result_turnos = $con->query($sql_turnos);
    $row_turnos = $result_turnos->fetch_assoc();
    $total_turnos = $row_turnos['total_turnos'] ? $row_turnos['total_turnos'] : 0;

    // Suma total y formateo del número
    $total_general = number_format($total_ventas + $total_turnos, 2, ',', '.');
    $total_ventas_formatted = number_format($total_ventas, 2, ',', '.');
    $total_turnos_formatted = number_format($total_turnos, 2, ',', '.');

    // Construcción del prompt con los datos reales
    $prompt_ia = "El administrador ha preguntado por los ingresos totales. El total de ingresos por ventas es: {$total_ventas_formatted}. El total de ingresos por turnos es: {$total_turnos_formatted}. El total general es: {$total_general}. Responde a su pregunta de forma amable y clara, presentando esta información de manera desglosada y profesional.";

} elseif (stripos($consulta_lower, 'cuántos usuarios') !== false || stripos($consulta_lower, 'usuarios registrados') !== false || stripos($consulta_lower, 'dime los usuarios') !== false) {
    // Caso 2: Consulta sobre usuarios registrados
    
    // Consulta para obtener la información de todos los usuarios
    $sql_usuarios = "SELECT nombre, apellido, email, rol FROM usuarios";
    $result_usuarios = $con->query($sql_usuarios);
    
    $usuarios_info = [];
    if ($result_usuarios->num_rows > 0) {
        while ($row = $result_usuarios->fetch_assoc()) {
            $usuarios_info[] = "Nombre: " . $row['nombre'] . ", Apellido: " . $row['apellido'] . ", Email: " . $row['email'] . ", Rol: " . $row['rol'];
        }
    }
    
    // Construcción del prompt con la información de los usuarios
    $prompt_ia = "El administrador ha preguntado por los usuarios registrados. La lista de usuarios es la siguiente: " . implode(" | ", $usuarios_info) . ". Responde a la pregunta de forma amigable, presentando la información de manera fácil de leer y sin mencionar los campos de la base de datos.";

} else {
    // Caso 3: Consulta general sin datos específicos
    $prompt_ia = "Eres un soporte de ayuda para el administrador de una peluqueria, tu funcion es responder a las consultas del dueño de forma amable. No proporciones informacion acerca de la estructura, como campos y tablas, solo informacion. Responde de forma amable: " . $consulta;
}

// 4. Enviar el prompt a la IA para que genere la respuesta
$contents = [
    new Content(
        [new TextPart($prompt_ia)],
        Role::User
    )
];

$request = new GenerateContentRequest('gemini-2.5-flash', $contents);

try {
    $response = $client->generateContent($request);
    echo "<p>" . nl2br(htmlspecialchars($response->text())) . "</p>";
} catch (Exception $e) {
    http_response_code(500);
    echo "<p class='text-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}