<?php
session_start();
include 'conexion.php';
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Consulta para traer el turno activo
$sql = "SELECT t.*, 
                s.nombre AS servicio_nombre, s.precio AS servicio_precio, 
                s2.nombre AS servicio_2_nombre, 
                b.nombre AS barbero_nombre 
        FROM turnos t 
        INNER JOIN servicios s ON s.id = t.servicio 
        LEFT JOIN servicios s2 ON s2.id = t.servicio_2
        LEFT JOIN barberos b ON b.id = t.barbero
        WHERE t.usuario_id = ? AND t.estado = 'activo'
        ORDER BY t.id DESC
        LIMIT 1";

$stmt = $con->prepare($sql);
if ($stmt === false) {
    die("Error en la preparación de la consulta: " . $con->error);
}

$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
$turno = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ver mi turno - Barbería Estilo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="icon" type="image/png" href="../img/T.O.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #1c1c1c;
            color: #e0e0e0;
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

        main {
            padding-top: 10rem;
            min-height: calc(100vh - 10rem - 2rem);
        }

        /* Nuevo estilo para la tarjeta del turno */
        .turno-section {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            padding: 80px;
            max-width: 600px;
            width: 100%;
            color: #e0e0e0;
            font-family: 'Segoe UI', sans-serif;
            margin: auto;
            text-align: center;
        }
        
        .turno-section h2, .turno-section h4 {
            color: #c7a86d;
            font-weight: bold;
        }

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

        .card-turno {
            background-color: #1c1c1c;
            color: #e0e0e0;
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .btn-warning, .btn-danger, .btn-success {
            font-size: 1.1rem;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            transition: transform 0.2s;
        }
        
        .btn-warning:hover, .btn-danger:hover, .btn-success:hover {
            transform: scale(1.05);
        }
        
        .alert-info {
            background-color: #1a1a1a;
            color: #c7a86d;
            border-color: #c7a86d;
            font-size: 1.2rem;
            padding: 1.5rem;
        }

        footer {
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
  #menuNav, #menuNavUsuario {
    background: rgba(0,0,0,0.9);
    padding: 2rem;
    border-radius: 10px;
  }

  #menuNav .nav-link, #menuNavUsuario .nav-link {
    font-size: 1.5rem;
    padding: 1rem 0;
    color: #fff !important;
  }

  #menuNav .nav-item, #menuNavUsuario .nav-item {
    text-align: center;
  }}

    </style>
</head>
<body>

<!-- Modal de éxito -->
<div class="modal fade" id="modalExito" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background-color:#1c1c1c; color:#c7a86d; border-radius:15px;">
      <div class="modal-header border-0">
        <h5 class="modal-title">Turno cancelado</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body text-center">
        Tu turno fue cancelado correctamente.
      </div>
      <div class="modal-footer border-0 justify-content-center">
        <button type="button" class="btn btn-book-now" data-bs-dismiss="modal">Aceptar</button>
      </div>
    </div>
  </div>
</div>


<header class="p-3 transparent navbar navbar-expand-lg fixed-top">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="index2.php" class="navbar-brand blend-logo text-white text-decoration-none ms-3">
      BLEND
    </a>

    <!-- Botón hamburguesa para móvil -->
    <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNavUsuario">
      <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Menú colapsable -->
    <div class="collapse navbar-collapse justify-content-end" id="menuNavUsuario">
      <ul class="navbar-nav mx-auto text-center">
        <li class="nav-item"><a href="index2.php" class="nav-link text-white">INICIO</a></li>
        <li class="nav-item"><a href="ver_turno.php" class="nav-link text-white">VER TURNO</a></li>
        <li class="nav-item"><a href="historial.php" class="nav-link text-white">HISTORIAL</a></li>
        <li class="nav-item"><a href="historial_compras.php" class="nav-link text-white">HISTORIAL COMPRAS</a></li>
        <li class="nav-item"><a href="tienda2.php" class="nav-link text-white">TIENDA</a></li>
      </ul>

      <ul class="navbar-nav text-center mt-2 mt-lg-0">
        <li class="nav-item mt-2 mt-lg-0">
          <div class="dropdown">
            <button class="btn btn-book-now dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
              <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="cerrar_sesion.php">Cerrar sesión</a></li>
            </ul>
          </div>
        </li>
      </ul>
    </div>
  </div>
</header>

<section id="inicio"><br><br><br><br><br><br><br><br>
<main class="container py-5 fade-in">
    <div class="turno-section">
        <h2 class="mb-4">Mi Turno Reservado</h2>
        <?php if ($turno): ?>
            <div class="card p-4 mx-auto mb-4 fade-in visible" style="background-color: #e9e6d8ff; color: #000;">
                <div class="card-body text-start">
                    <p><strong>Fecha:</strong> <?= htmlspecialchars($turno['fecha']) ?></p>
                    <p><strong>Hora:</strong> <?= htmlspecialchars($turno['hora']) ?></p>
                    <p><strong>Servicio:</strong> <?= htmlspecialchars($turno['servicio_nombre']) ?></p>
                    <p><strong>Precio:</strong> $<?= number_format($turno['servicio_precio'], 2) ?></p>
                    <p><strong>Descripción:</strong> <?= htmlspecialchars($turno['descripcion']) ?></p>
                    <p><strong>Barbero:</strong> <?= htmlspecialchars($turno['barbero_nombre'] ?? 'Cualquiera') ?></p>
                    <p><strong>Confirmación WhatsApp:</strong> <?= $turno['whatsapp'] ? 'Sí' : 'No' ?></p>

                    <?php if (!empty($turno['fecha_turno_2'])): ?>
                        <hr class="text-secondary">
                        <p><strong>Segundo Turno - Fecha:</strong> <?= htmlspecialchars($turno['fecha_turno_2']) ?></p>
                        <p><strong>Segundo Turno - Hora:</strong> <?= htmlspecialchars($turno['hora_turno_2']) ?></p>
                        <p><strong>Segundo Turno - Servicio:</strong> <?= htmlspecialchars($turno['servicio_2_nombre'] ?? 'No asignado') ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="d-flex justify-content-center gap-3 mt-4 fade-in visible">
                <a href="cambiar_t.php?id=<?= $turno['id'] ?>" class="btn btn-warning">
                    <i class="fa-solid fa-pen me-2"></i> Cambiar
                </a>
                <form id="formCancelar" action="cancelar.php" method="POST" style="display:inline;">
                    <input type="hidden" name="motivo" id="motivoInput" />
                    <input type="hidden" name="id" value="<?= $turno['id'] ?>" />
                    <button type="button" class="btn btn-danger" onclick="cancelarTurno()">
                        <i class="fa-solid fa-xmark me-2"></i> Cancelar
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center fade-in visible">
                No tienes ningún turno reservado.
            </div>
            <div class="text-center mt-4 fade-in visible">
                <a href="index2.php" class="btn btn-success">
                    <i class="fa-solid fa-calendar-plus me-2"></i> Reservar ahora
                </a>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'cancelado'): ?>
    <script>
        const modal = new bootstrap.Modal(document.getElementById('modalExito'));
        modal.show();
    </script>
<?php endif; ?>

    </div>
</main>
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
            <a href="#" class="btn btn-outline-light btn-sm">Back to top</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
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
    
    const header = document.querySelector('header');
    window.addEventListener('scroll', () => {
       if(window.scrollY > window.innerHeight - 50){
   header.classList.remove('transparent');
   header.classList.add('solid');
} else {
   header.classList.remove('solid');
   header.classList.add('transparent');
}

    });

    function cancelarTurno() {
        const motivo = prompt("Por favor, ingrese el motivo de la cancelación:");
        if (motivo && motivo.trim() !== "") {
            document.getElementById('motivoInput').value = motivo.trim();
            if(confirm("¿Estás seguro que deseas cancelar el turno?")) {
                document.getElementById('formCancelar').submit();
            }
        } else if (motivo !== null) {
            alert("Debes ingresar un motivo para cancelar.");
        }
    }
</script>

</body>
</html>