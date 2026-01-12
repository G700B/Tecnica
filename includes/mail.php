<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Cargar autoload de Composer
require __DIR__ . '/../vendor/autoload.php';

/**
 * Función para enviar correo de bienvenida
 * @param string $destinatario Email del usuario que se registró
 * @param string $nombre Nombre completo del usuario
 * @return bool Devuelve true si se envió correctamente, false si hubo error
 */
function enviarMailBienvenida($destinatario, $nombre) {
    $mail = new PHPMailer(true);

    try {
        // Configuración SMTP de Gmail (tu cuenta)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'turnosonlinetec@gmail.com'; // tu correo de envío
        $mail->Password   = 'pevgjgpzkfsuoboi';           // código de aplicación Gmail
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remitente (quien envía)
        $mail->setFrom('turnosonlinetec@gmail.com', 'Turnos Online');

        // Destinatario (usuario que se registró)
        $mail->addAddress($destinatario, $nombre);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = '¡Bienvenido a Turnos Online!';
        
        $mail->Body    = "
        <div style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;'>
            <div style='max-width: 600px; margin: auto; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>
                <div style='background-color: #34495e; color: #fff; padding: 20px; text-align: center;'>
                    <h1 style='margin: 0;'>¡Bienvenido, $nombre!</h1>
                </div>
                <div style='padding: 20px; text-align: center;'>
                    <p style='font-size: 16px; color: #555;'>Gracias por registrarte en nuestra plataforma.</p>
                    <p style='font-size: 16px; color: #555;'>Con Turnos Online, vas a poder organizar tu tiempo de la mejor manera. Podrás agendar tus citas de forma rápida y sencilla, recibir recordatorios y mantenerte al tanto de todos nuestros servicios.</p>
                    <p style='font-size: 16px; color: #555;'>¡Estamos listos para ayudarte a simplificar tu vida!</p>
                    <div style='margin: 20px 0;'>
                       <img src='https://images.unsplash.com/photo-1549491741-6101c51952a5' alt='Organiza tu tiempo' style='max-width: 100%; height: auto; border-radius: 5px;'> </div>
                </div>
                <div style='background-color: #ecf0f1; padding: 20px; text-align: center; color: #7f8c8d; font-size: 14px;'>
                    <p style='margin: 0;'><strong>Contacto:</strong></p>
                    <p style='margin: 5px 0;'>Email: turnosonlinetec@gmail.com</p>
                    <p style='margin: 5px 0;'>Teléfono: +54 9 11 1234-5678</p>
                    <p style='margin: 5px 0;'>Dirección: Calle Falsa 123, Buenos Aires, Argentina</p>
                </div>
            </div>
        </div>";

        $mail->AltBody = "Hola $nombre\n\nGracias por registrarte en nuestra plataforma. Con Turnos Online, podrás organizar tu tiempo de la mejor manera. ¡Estamos listos para ayudarte a simplificar tu vida!\n\nContacto:\nEmail: turnosonlinetec@gmail.com\nTeléfono: +54 9 11 1234-5678\nDirección: Calle Falsa 123, Buenos Aires, Argentina";

        // Enviar correo
        $mail->send();
        return true;

    } catch (Exception $e) {
        // Guardar error en log para revisión
        error_log("Error enviando correo a $destinatario: {$mail->ErrorInfo}");
        return false;
    }
}
?>