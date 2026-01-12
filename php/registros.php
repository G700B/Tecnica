<?php
session_start();
include("conexion.php");

// Mostrar errores de PHP (solo para desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir mail.php con PHPMailer
require __DIR__ . '/../includes/mail.php';

if (isset($_POST['email'])) {
    $nombre     = $_POST['nombre'];
    $apellido   = $_POST['apellido'];
    $fecha_nac  = $_POST['fecha_nac'];
    $telefono   = $_POST['telefono'];
    $email      = $_POST['email'];
    $clave      = $_POST['clave'];

    // Validar formato de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Email inválido</title>
            <link rel="stylesheet" href="../css/loading.css" />
        </head>
        <body style="background: #1c1c1c;">
            <div class="loading-overlay show register">
                <div class="loading-content">
                    <div class="loading-spinner"></div>
                    <div class="loading-text">Email inválido</div>
                    <div class="loading-subtitle">Redirigiendo...</div>
                    <div class="loading-progress">
                        <div class="loading-progress-bar"></div>
                    </div>
                </div>
            </div>
            <script src="../js/loading.js"></script>
            <script>
                setTimeout(function() {
                    window.location.href = "registro.php?error=formato_email";
                }, 2000);
            </script>
        </body>
        </html>';
        exit;
    }

    // Verificar si el email ya existe
    $stmt = $con->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Error en registro</title>
            <link rel="stylesheet" href="../css/loading.css" />
        </head>
        <body style="background: #1c1c1c;">
            <div class="loading-overlay show register">
                <div class="loading-content">
                    <div class="loading-spinner"></div>
                    <div class="loading-text">Correo ya registrado</div>
                    <div class="loading-subtitle">Redirigiendo...</div>
                    <div class="loading-progress">
                        <div class="loading-progress-bar"></div>
                    </div>
                </div>
            </div>
            <script src="../js/loading.js"></script>
            <script>
                setTimeout(function() {
                    window.location.href = "registro.php?error=existe";
                }, 2000);
            </script>
        </body>
        </html>';
        exit;
    }
    $stmt->close();

    // Encriptar contraseña
    $clave_encriptada = password_hash($clave, PASSWORD_DEFAULT);

    // Insertar usuario en la base de datos
    $stmt = $con->prepare("INSERT INTO usuarios (nombre, apellido, fecha, telefono, email, pass) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nombre, $apellido, $fecha_nac, $telefono, $email, $clave_encriptada);

    if ($stmt->execute()) {
        $stmt->close();

        // Enviar correo de bienvenida
        enviarMailBienvenida($email, $nombre . ' ' . $apellido);

        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Registro exitoso</title>
            <link rel="stylesheet" href="../css/loading.css" />
        </head>
        <body style="background: #1c1c1c;">
            <div class="loading-overlay show register">
                <div class="loading-content">
                    <div class="loading-spinner"></div>
                    <div class="loading-text">¡Cuenta creada exitosamente!</div>
                    <div class="loading-subtitle">Revisa tu correo de bienvenida. Redirigiendo al login...</div>
                    <div class="loading-progress">
                        <div class="loading-progress-bar"></div>
                    </div>
                </div>
            </div>
            <script src="../js/loading.js"></script>
            <script>
                setTimeout(function() {
                    window.location.href = "login.php?registro=ok";
                }, 2000);
            </script>
        </body>
        </html>';
        exit;
    } else {
        $stmt->close();
        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Error en registro</title>
            <link rel="stylesheet" href="../css/loading.css" />
        </head>
        <body style="background: #1c1c1c;">
            <div class="loading-overlay show register">
                <div class="loading-content">
                    <div class="loading-spinner"></div>
                    <div class="loading-text">Hubo un error al registrar tu cuenta.</div>
                    <div class="loading-subtitle">Redirigiendo...</div>
                    <div class="loading-progress">
                        <div class="loading-progress-bar"></div>
                    </div>
                </div>
            </div>
            <script src="../js/loading.js"></script>
            <script>
                setTimeout(function() {
                    window.location.href = "registro.php?error=1";
                }, 2000);
            </script>
        </body>
        </html>';
        exit;
    }
} else {
    // Acceso no permitido
    echo '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Acceso no permitido</title>
        <link rel="stylesheet" href="../css/loading.css" />
    </head>
    <body style="background: #1c1c1c;">
        <div class="loading-overlay show register">
            <div class="loading-content">
                <div class="loading-spinner"></div>
                <div class="loading-text">Acceso no permitido</div>
                <div class="loading-subtitle">Redirigiendo...</div>
                <div class="loading-progress">
                    <div class="loading-progress-bar"></div>
                </div>
            </div>
        </div>
        <script src="../js/loading.js"></script>
        <script>
            setTimeout(function() {
                window.location.href = "registro.php?error=acceso";
            }, 2000);
        </script>
    </body>
    </html>';
    exit;
}
?>
