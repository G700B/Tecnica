<?php
session_start();
include 'conexion.php';
require '../vendor/autoload.php';

use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\Feature\Type;
use Google\Cloud\Vision\V1\Image;

// Establecer la ruta a las credenciales.
// Si el archivo está en la misma carpeta que el script, solo necesitas el nombre.
putenv('GOOGLE_APPLICATION_CREDENTIALS=credenciales1.json');

if (isset($_FILES['fotoCliente']) && $_FILES['fotoCliente']['error'] === 0) {
    $rutaTmp = $_FILES['fotoCliente']['tmp_name'];
    $imageData = file_get_contents($rutaTmp);

    try {
        // Instancia el cliente de Vision.
        $imageAnnotator = new ImageAnnotatorClient();

        // 1. Crea un objeto Image con los datos de la foto.
        $image = new Image();
        $image->setContent($imageData);

        // 2. Define la característica que deseas detectar (rostro).
        $feature = new Feature();
        $feature->setType(Type::FACE_DETECTION);

        // 3. Crea una solicitud de anotación de imagen.
        $request = new AnnotateImageRequest();
        $request->setImage($image);
        $request->setFeatures([$feature]);

        // 4. Crea una solicitud por lotes (batch request) y añade tu solicitud individual.
        $batchRequest = new BatchAnnotateImagesRequest();
        $batchRequest->setRequests([$request]);

        // 5. Llama al método batchAnnotateImages() con el objeto de solicitud por lotes.
        $response = $imageAnnotator->batchAnnotateImages($batchRequest);

        // Cierra el cliente para liberar recursos.
        $imageAnnotator->close();

        // 6. Obtiene la respuesta de la primera (y única) imagen en el lote.
        $responses = $response->getResponses();
        if (empty($responses) || count($responses[0]->getFaceAnnotations()) === 0) {
            echo "No se detectó ningún rostro en la foto.";
        } else {
            // Si se detectó un rostro, obtén la primera anotación.
            $face = $responses[0]->getFaceAnnotations()[0];
            echo "<strong>¡Rostro detectado!</strong><br>";
            echo "Emoción estimada (alegría): " . $face->getJoyLikelihood() . "<br>";
            echo "Coordenadas de la cara: " . json_encode($face->getBoundingPoly()->getVertices()) . "<br>";
        }

    } catch (Exception $e) {
        // Captura cualquier error relacionado con la API o la lectura del archivo.
        echo "Error en el procesamiento de la imagen: " . $e->getMessage();
    }
} else {
    echo "Error al subir la foto. Asegúrate de que el archivo no sea demasiado grande y esté en formato de imagen (PNG, JPG, etc.).";
}
?>