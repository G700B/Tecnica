<?php
session_start();
include 'conexion.php';

// Validar que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: php/login.php");
    exit;
}

// Obtener el ID del turno a editar
if (!isset($_GET['id'])) {
    die("ID de turno no especificado.");
}
$turno_id = (int) $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

// Consultar datos del turno para ese usuario y turno
$sql = "SELECT * FROM turnos WHERE id = ? AND usuario_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("ii", $turno_id, $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$turno = $result->fetch_assoc();

if (!$turno) {
    die("Turno no encontrado o no autorizado.");
}

// Consultar servicios
$servicios = $con->query("SELECT id, nombre, precio FROM servicios");

// Consultar barberos activos
$barberos = $con->query("SELECT id, nombre FROM barberos WHERE estado = 1");

// Consultar métodos de pago
$metodos_pago = $con->query("SELECT id, nombre FROM metodos_pago");
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Editar Turno - Barbería Estilo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #1c1c1c;
        color: #e0e0e0;
        min-height: 100vh;
        scroll-behavior: smooth;
         zoom: 0.6;
    }

    header {
        background: transparent !important;
        position: fixed;
        width: 100%;
        z-index: 1000;
        transition: background-color 0.3s ease;
    }

    header.transparent {
        background-color: transparent !important;
    }

    header.solid {
        background-color: #1c1c1c !important;
    }

    /* Estilos del menú replicados */
    header .container-fluid {
        padding-top: 2.5rem;
        padding-bottom: 2.5rem;
    }
    
    .navbar-brand.blend-logo {
        font-weight: 600;
        letter-spacing: 3px;
        font-size: 4rem;
    }
    
    .nav-link {
        font-size: 1.5rem;
        font-weight: 600;
        letter-spacing: 1.5px;
        color: #E0E0E0 !important;
        transition: color 0.3s ease;
        padding: 2rem 3rem !important;
    }

    .btn-book-now {
        background-color: #A38C6C;
        color: #fff;
        border: none;
        font-weight: 600;
        padding: 25px 50px;
        transition: all 0.3s ease;
        font-size: 1.4rem;
    }
    
    .nav-link:hover {
        color: #C7A86D !important;
    }
    
    .btn-book-now:hover {
        background-color: #8C7B5D;
        transform: scale(1.05);
    }
    .accent {
        color: #c7a86d;
    }
    
    h1, h2, h3, h4 {
        font-family: inherit;
    }

    /* ESTILO DEL FORMULARIO */
    #inicio {
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.85)), url('../img/one.jpg') center/cover no-repeat;
        color: white;
        text-align: center;
        min-height: 200vh;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    .form-section {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        border-radius: 25px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        padding: 50px;
        max-width: 420px;
        width: 100%;
        color: #e0e0e0;
        font-family: 'Segoe UI', sans-serif;
        margin-top: 5rem;
    }
    
    .form-section h4, .form-section label, .form-section h5 {
        color: #e0e0e0;
        text-align: left;
    }
    
    /* Estilos para inputs, select y checkbox */
    .form-control, 
    .form-check-input {
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #fff;
    }
    
    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }
    
    .form-control:focus {
        background-color: rgba(255, 255, 255, 0.2);
        border-color: #c7a86d;
        color: #fff;
    }
    
    /* Estilos específicos para el select */
    .form-select {
        background-color: #f8f8f8; /* Color de fondo muy claro, casi blanco */
        color: #1c1c1c; /* Letras negras para mayor contraste */
        border: 1px solid #ccc;
    }

    /* Estilos para las opciones cuando abres el select */
    .form-select option {
        background-color: #fff; /* Fondo blanco */
        color: #1c1c1c; /* Letras negras */
    }
    
    .form-select:focus {
        background-color: #e0e0e0;
        border-color: #c7a86d;
        color: #1c1c1c;
    }

    /* Estilos específicos para los inputs de tipo "time" */
    #hora_turno, #hora_turno2 {
        background-color: #f0f8ff; /* Un color pastel azul muy claro */
        color: #333; /* Letra negra */
        border: 1px solid #ccc;
    }
    
    #hora_turno:focus, #hora_turno2:focus {
        background-color: #e0ffff; /* Tono más claro al enfocar */
        border-color: #c7a86d;
        color: #333;
    }
    
    .form-check-label {
        color: #e0e0e0;
    }

    .btn-primary {
        background-color: #c7a86d;
        border-color: #c7a86d;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #b08f56;
        border-color: #b08f56;
        transform: scale(1.02);
    }

    footer {
        background-color: #1c1c1c;
        color: #e0e0e0;
        border-top: 1px solid rgba(255,255,255,0.1);
        padding: 2rem 0;
        text-align: center;
    }

    footer a {
        color: #c7a86d;
        text-decoration: none;
    }
    
    footer a:hover {
        text-decoration: underline;
    }

    .fade-in {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.8s ease, transform 0.8s ease;
    }
    
    .fade-in.visible {
        opacity: 1;
        transform: translateY(0);
    }
    @media (max-width: 991px) {
  #menuNav {
    background: rgba(0,0,0,0.9);
    padding: 2rem;
    border-radius: 10px;
  }

  #menuNav .nav-link {
    font-size: 1.5rem;
    padding: 1rem 0;
    color: #fff !important;
  }

  #menuNav .nav-item {
    text-align: center;
  }}

</style>
</head>
<body>
   <header class="p-3 transparent navbar navbar-expand-lg fixed-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="#" class="navbar-brand blend-logo text-white text-decoration-none ms-3">
      BLEND
    </a>

    <!-- Botón colapsable para móvil -->
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Menú colapsable -->
    <div class="collapse navbar-collapse justify-content-end" id="menuNav">
      <ul class="navbar-nav mx-auto text-center">
        <li class="nav-item"><a href="index2.php" class="nav-link text-white">INICIO</a></li>
        <li class="nav-item"><a href="#servicios" class="nav-link text-white">SERVICES</a></li>
        <li class="nav-item"><a href="ver_turno.php" class="nav-link text-white">VER TURNO</a></li>
        <li class="nav-item"><a href="tienda.php" class="nav-link text-white">TIENDA</a></li>
        <li class="nav-item"><a href="historial.php" class="nav-link text-white">HISTORIAL</a></li>
        <li class="nav-item"><a href="#" class="nav-link text-white">CONTACT</a></li>
      </ul>

      <!-- Dropdown o Login -->
      <?php if (isset($_SESSION['usuario_nombre'])): ?>
        <li class="nav-item mt-2 mt-lg-0">
          <div class="dropdown">
            <button class="btn btn-book-now w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="cerrar_sesion.php">Cerrar sesión</a></li>
            </ul>
          </div>
        </li>
      <?php else: ?>
        <li class="nav-item mt-2 mt-lg-0">
          <a href="login.php" class="btn btn-book-now w-100">
            LOGIN <i class="fa-solid fa-chevron-down ms-2" style="font-size: 0.8em;"></i>
          </a>
        </li>
      <?php endif; ?>
    </div>
  </div>
</header>


    <section id="inicio" class="d-flex flex-column justify-content-center align-items-center text-center">
        <div class="form-section mx-auto fade-in">
            <h2 class="mb-4 text-center accent">Editar Turno</h2>
            <form action="actualizar.php" method="POST">
                <input type="hidden" name="turno_id" value="<?= $turno['id'] ?>" />

                <div class="mb-3">
                    <label for="fecha_turno" class="form-label">Fecha del turno</label>
                    <input type="text" class="form-control" id="fecha_turno" name="fecha_turno" required value="<?= htmlspecialchars($turno['fecha']) ?>" />
                </div>

                <div class="mb-3">
                    <label for="hora_turno" class="form-label">Hora</label>
                    <input type="time" class="form-control" id="hora_turno" name="hora_turno" required value="<?= htmlspecialchars($turno['hora']) ?>" />
                </div>

                <div class="mb-3">
                    <label for="servicio" class="form-label">Servicio</label>
                    <select class="form-select" id="servicio" name="servicio" required>
                        <option value="">Seleccione un servicio</option>
                        <?php while ($serv = $servicios->fetch_assoc()): ?>
                            <option value="<?= $serv['id'] ?>" <?= $serv['id'] == $turno['servicio'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($serv['nombre']) ?> - $<?= number_format($serv['precio'], 2) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <hr>
                <h5 class="text-white text-center">Segundo Turno</h5>

                <div class="mb-3">
                    <label for="fecha_turno_2" class="form-label">Fecha del segundo turno</label>
                    <input type="text" class="form-control" id="fecha_turno_2" name="fecha_turno_2"
                        value="<?= isset($turno['fecha_turno_2']) ? htmlspecialchars($turno['fecha_turno_2']) : '' ?>" />
                </div>

                <div class="mb-3">
                    <label for="hora_turno_2" class="form-label">Hora del segundo turno</label>
                    <input type="time" class="form-control" id="hora_turno2" name="hora_turno_2"
                        value="<?= isset($turno['hora_turno_2']) ? htmlspecialchars($turno['hora_turno_2']) : '' ?>" />
                </div>

                <div class="mb-3">
                    <label for="servicio_2" class="form-label">Servicio segundo turno</label>
                    <select class="form-select" id="servicio_2" name="servicio_2">
                        <option value="">Seleccione un servicio</option>
                        <?php 
                        $servicios2 = $con->query("SELECT id, nombre, precio FROM servicios_extra");
                        while ($serv2 = $servicios2->fetch_assoc()): ?>
                            <option value="<?= $serv2['id'] ?>" <?= (isset($turno['servicio_2']) && $serv2['id'] == $turno['servicio_2']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($serv2['nombre']) ?> - $<?= number_format($serv2['precio'], 2) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">¿Cómo querés tu corte?</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?= htmlspecialchars($turno['descripcion']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="barbero" class="form-label">Barbero preferido</label>
                    <select class="form-select" id="barbero" name="barbero">
                        <option value="">Cualquiera</option>
                        <?php while ($barb = $barberos->fetch_assoc()): ?>
                            <option value="<?= $barb['id'] ?>" <?= $barb['id'] == $turno['barbero'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($barb['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="metodo_pago" class="form-label">Método de pago</label>
                    <select class="form-select" id="metodo_pago" name="metodo_pago" required>
                        <option value="">Seleccione un método</option>
                        <?php while ($metodo = $metodos_pago->fetch_assoc()): ?>
                            <option value="<?= $metodo['id'] ?>" <?= $metodo['id'] == $turno['metodo_pago'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($metodo['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="whatsapp_confirm" name="whatsapp_confirm" value="1" <?= $turno['whatsapp'] ? 'checked' : '' ?> />
                    <label class="form-check-label" for="whatsapp_confirm">Deseo recibir confirmación por WhatsApp</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">Guardar Cambios</button>
            </form>
        </div>
    </section>

    <footer class="py-5" style="background-color: #1c1c1c; color: #e0e0e0;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <p class="mb-1">&copy; 2025 Barbería Estilo</p>
                    <a href="#" class="text-decoration-none text-secondary me-2">Privacy Policy</a>|
                    <a href="#" class="text-decoration-none text-secondary mx-2">Terms of Service</a>|
                    <a href="#" class="text-decoration-none text-secondary ms-2">Website Design by YourName</a>
                </div>
                <div class="col-md-4 mb-3 text-center">
                    <p class="mb-2">Follow us:</p>
                    <a href="https://www.instagram.com/kevin477_/" target="_blank" class="text-white me-3">
                        <i class="fa-brands fa-instagram fa-lg accent"></i>
                    </a>
                    <a href="#" class="text-white me-3">
                        <i class="fa-brands fa-facebook fa-lg accent"></i>
                    </a>
                    <a href="#" class="text-white">
                        <i class="fa-brands fa-whatsapp fa-lg accent"></i>
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="mb-1"><strong>Contact:</strong></p>
                    <p class="mb-1">Tel: 443-643-8903</p>
                    <p class="mb-1">Email: info@barberiaestilo.com</p>
                    <p class="mb-0"><strong>Hours:</strong></p>
                    <p class="mb-0">Mon - Thurs: 9am - 8pm</p>
                    <p class="mb-0">Fri: 9am - 8pm</p>
                    <p class="mb-0">Sat: 9am - 4pm</p>
                    <p class="mb-0">Sun: Closed</p>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="#inicio" class="btn btn-outline-light btn-sm">Back to top</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/horario.js"></script>
    <script src="../js/horario2.js"></script>
    <script src="../js/bloquear_hora.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            flatpickr("#fecha_turno", {
                dateFormat: "Y-m-d",
                minDate: "today",
                disable: [function (date) { return date.getDay() === 0; }],
                locale: { firstDayOfWeek: 1 },
            });

            flatpickr("#fecha_turno_2", {
                dateFormat: "Y-m-d",
                minDate: "today",
                disable: [function (date) { return date.getDay() === 0; }],
                locale: { firstDayOfWeek: 1 },
            });
        });

        const faders = document.querySelectorAll('.fade-in');
        const appearOptions = { threshold: 0.2, rootMargin: "0px 0px -50px 0px" };
        const appearOnScroll = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, appearOptions);
        faders.forEach(fader => appearOnScroll.observe(fader));
    </script>
</body>
</html>