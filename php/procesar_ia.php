<?php
// Incluye el autoloader de Composer.
require '../vendor/autoload.php';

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

// El prompt se construye con la pregunta del usuario y un contexto inicial para la IA
$pregunta_completa = "Eres un barbero experto. Responde a la siguiente consulta sobre cortes de pelo, barbas o estilos con un tono amigable, breve y profesional. Si te preguntan algo fuera de este tema, amablemente indícales que solo puedes dar consejos de barbería. Consulta: " . $consulta;

$contents = [
    new Content(
        [ new TextPart($pregunta_completa) ],
        Role::User
    )
];

$request = new GenerateContentRequest('gemini-2.5-flash', $contents);

try {
    $response = $client->generateContent($request);
    // Elimina la etiqueta <h6> del proyecto anterior para mantener el estilo
    echo "<p>" . nl2br(htmlspecialchars($response->text())) . "</p>";
} catch (Exception $e) {
    http_response_code(500); // Envía un código de error al cliente
    echo "<p class='text-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}