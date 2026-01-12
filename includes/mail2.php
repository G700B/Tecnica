<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluye el autoloader de Composer si no está ya incluido en otro lugar
require_once __DIR__ . '/../vendor/autoload.php';

// Incluye la configuración de tu email (contraseña, etc.)
require_once __DIR__ . '/email_config.php';

/**
 * Función para enviar correo de confirmación de turno.
 * @param string $destinatario Email del usuario.
 * @param string $nombre Nombre del usuario.
 * @param string $fecha Fecha del turno principal.
 * @param string $hora Hora del turno principal.
 * @param string $servicio Nombre del servicio principal.
 * @param float $precio_servicio Precio del servicio principal.
 * @param string $descripcion Descripción del corte.
 * @param string $barbero Nombre del barbero.
 * @param string $metodo_pago Método de pago.
 * @param float $senia Monto de la seña.
 * @param string|null $fecha_2 Fecha del servicio extra.
 * @param string|null $hora_2 Hora del servicio extra.
 * @param string|null $servicio_2 Nombre del servicio extra.
 * @param float $precio_2 Precio del servicio extra.
 * @return bool
 */
function enviarMailConfirmacion($destinatario, $nombre, $fecha, $hora, $servicio, $precio_servicio, $descripcion, $barbero, $metodo_pago, $senia, $fecha_2, $hora_2, $servicio_2, $precio_2) {
    $mail = new PHPMailer(true);

    try {
        // Configuración SMTP
        $mail->isSMTP();
        $mail->Host       = EMAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = EMAIL_USERNAME;
        $mail->Password   = EMAIL_PASSWORD;
        $mail->SMTPSecure = EMAIL_SECURE;
        $mail->Port       = EMAIL_PORT;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(EMAIL_FROM, NOMBRE_EMPRESA);
        $mail->addAddress($destinatario, $nombre);

        $mail->isHTML(true);
        $mail->Subject = 'Confirmación de tu reserva - ' . NOMBRE_EMPRESA;
        
        $cuerpo_mensaje = "
        <div style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;'>
            <div style='max-width: 600px; margin: auto; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>
                <div style='background-color: #34495e; color: #fff; padding: 20px; text-align: center;'>
                    <h1 style='margin: 0;'>¡Tu reserva ha sido confirmada!</h1>
                </div>
                <div style='padding: 20px; text-align: center;'>
                    <p style='font-size: 16px; color: #555;'>Hola <strong>{$nombre}</strong>,</p>
                    <p style='font-size: 16px; color: #555;'>¡Tu turno en **" . NOMBRE_EMPRESA . "** se ha agendado con éxito! Aquí están los detalles de tu reserva:</p>

                    <div style='background-color: #ecf0f1; border-radius: 8px; padding: 15px; text-align: left; margin: 20px 0;'>
                        <h4 style='color: #34495e; margin-top: 0;'>Detalles del Turno Principal</h4>
                        <p style='margin: 5px 0;'><strong>Fecha:</strong> {$fecha}</p>
                        <p style='margin: 5px 0;'><strong>Hora:</strong> {$hora}</p>
                        <p style='margin: 5px 0;'><strong>Servicio:</strong> {$servicio}</p>
                        <p style='margin: 5px 0;'><strong>Precio:</strong> $" . number_format($precio_servicio, 2) . "</p>
                        <p style='margin: 5px 0;'><strong>Descripción:</strong> {$descripcion}</p>
                        <p style='margin: 5px 0;'><strong>Barbero:</strong> {$barbero}</p>
                    </div>";

        // Incluir detalles del servicio extra si existe
        if ($servicio_2) {
            $cuerpo_mensaje .= "
                    <div style='background-color: #ecf0f1; border-radius: 8px; padding: 15px; text-align: left; margin: 20px 0;'>
                        <h4 style='color: #34495e; margin-top: 0;'>Detalles del Servicio Adicional</h4>
                        <p style='margin: 5px 0;'><strong>Fecha:</strong> {$fecha_2}</p>
                        <p style='margin: 5px 0;'><strong>Hora:</strong> {$hora_2}</p>
                        <p style='margin: 5px 0;'><strong>Servicio Adicional:</strong> {$servicio_2}</p>
                        <p style='margin: 5px 0;'><strong>Precio:</strong> $" . number_format($precio_2, 2) . "</p>
                    </div>";
        }
        
        // Incluir detalles de pago
        $cuerpo_mensaje .= "
                    <div style='background-color: #ecf0f1; border-radius: 8px; padding: 15px; text-align: left; margin: 20px 0;'>
                        <h4 style='color: #34495e; margin-top: 0;'>Detalles de Pago</h4>
                        <p style='margin: 5px 0;'><strong>Método de Pago:</strong> {$metodo_pago}</p>
                        <img src='cid:../pdf/tutorial/tuto2.php' alt='Organiza tu tiempo' style='max-width: 100%; height: auto; border-radius: 5px;'>
                  ";

        if ($metodo_pago !== 'Efectivo') {
            $cuerpo_mensaje .= "
                        <p style='margin: 5px 0;'><strong>Seña abonada:</strong> $" . number_format($senia, 2) . "</p>
                        <p style='margin: 5px 0;'><strong>Monto pendiente a pagar:</strong> $" . number_format(($precio_servicio + $precio_2) - $senia, 2) . "</p>";
        }

        $cuerpo_mensaje .= "
                    </div>
                    <p style='font-size: 16px; color: #555;'>¡Te esperamos!</p>
                </div>
                <div style='background-color: #ecf0f1; padding: 20px; text-align: center; color: #7f8c8d; font-size: 14px;'>
                    <p style='margin: 0;'>Si tienes alguna pregunta, no dudes en contactarnos.</p>
                    <p style='margin: 5px 0;'><strong>Contacto:</strong> " . EMAIL_FROM . "</p>
                </div>
            </div>
        </div>";

        $mail->Body = $cuerpo_mensaje;
        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Error enviando correo de confirmación a {$destinatario}: {$mail->ErrorInfo}");
        return false;
    }
}
?>